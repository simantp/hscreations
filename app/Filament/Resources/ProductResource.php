<?php

namespace App\Filament\Resources;

use App\Filament\Forms\Components\SeoSection;
use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-printer';
    protected static ?string $navigationGroup = 'Products & Catalog';
    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'slug', 'sku', 'summary'];
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        /** @var \App\Models\Product $record */
        return [
            'Category' => $record->category?->name ?? 'Uncategorized',
            'Base Price' => '$' . number_format((float) $record->base_price, 2) . ' AUD',
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        // Primary Card
                        Forms\Components\Section::make('Product Details')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

                                Forms\Components\TextInput::make('slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(Product::class, 'slug', ignoreRecord: true),

                                Forms\Components\Select::make('category_id')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),

                                Forms\Components\TextInput::make('sku')
                                    ->label('SKU')
                                    ->placeholder('e.g. BC-MATTE-350'),

                                Forms\Components\Textarea::make('short_description')
                                    ->rows(3)
                                    ->columnSpanFull()
                                    ->placeholder('Brief summary displayed in catalog cards and search snippets'),

                                Forms\Components\RichEditor::make('description')
                                    ->columnSpanFull()
                                    ->label('Long Description & Technical Specifications')
                                    ->toolbarButtons([
                                        'bold', 'italic', 'underline', 'strike',
                                        'bulletList', 'orderedList', 'link', 'h2', 'h3',
                                    ]),
                            ])->columns(2),

                        // Inline Product Variants Repeater
                        Forms\Components\Section::make('Product Variants & Pack Quantities')
                            ->description('Manage pack sizes, material finishes, and pricing tiers')
                            ->schema([
                                Forms\Components\Repeater::make('variants')
                                    ->relationship('variants')
                                    ->schema([
                                        Forms\Components\TextInput::make('name')
                                            ->required()
                                            ->placeholder('e.g. 500 Cards - Double Sided')
                                            ->columnSpan(2),
                                        Forms\Components\TextInput::make('sku')
                                            ->label('Variant SKU')
                                            ->placeholder('BC-350-500'),
                                        Forms\Components\TextInput::make('price')
                                            ->numeric()
                                            ->prefix('$')
                                            ->required()
                                            ->label('Price (Inc GST)'),
                                        Forms\Components\TextInput::make('stock_quantity')
                                            ->numeric()
                                            ->label('Stock Qty (leave blank for made-to-order)'),
                                        Forms\Components\KeyValue::make('attributes')
                                            ->label('Custom Attributes (Size, Material, Finish)')
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(5)
                                    ->defaultItems(1)
                                    ->reorderable()
                                    ->collapsible(),
                            ]),

                        // Inline Product Images Repeater with FileUpload into managed uploads folder
                        Forms\Components\Section::make('Product Gallery & Image SEO')
                            ->description('Upload product photography stored in public/uploads/products with SEO alt tags')
                            ->schema([
                                Forms\Components\Repeater::make('images')
                                    ->relationship('images')
                                    ->schema([
                                        Forms\Components\FileUpload::make('path')
                                            ->label('Product Image')
                                            ->disk('uploads')
                                            ->directory('products')
                                            ->image()
                                            ->imageEditor()
                                            ->maxSize(10240)
                                            ->required()
                                            ->columnSpan(2)
                                            ->helperText('High-resolution PNG, JPG, or WebP up to 10MB. Stored in managed uploads/products folder.'),
                                        Forms\Components\TextInput::make('alt_text')
                                            ->label('Image Alt Text (Crucial for Google Image SEO)')
                                            ->required()
                                            ->placeholder('e.g. Premium Matte Business Cards 350gsm printed by HS Creations Sydney')
                                            ->helperText('Include product keyword and location for local SEO ranking')
                                            ->columnSpan(2),
                                        Forms\Components\TextInput::make('sort_order')
                                            ->numeric()
                                            ->default(0)
                                            ->label('Sort Order')
                                            ->columnSpan(1),
                                    ])
                                    ->columns(5)
                                    ->defaultItems(1)
                                    ->reorderable()
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => $state['alt_text'] ?? 'Product Gallery Image'),
                            ]),
                    ])->columnSpan(['lg' => 2]),

                // Sidebar Info
                Forms\Components\Group::make()
                    ->schema([
                        // Pricing & Availability
                        Forms\Components\Section::make('Pricing & Order Routing')
                            ->schema([
                                Forms\Components\TextInput::make('base_price')
                                    ->required()
                                    ->numeric()
                                    ->prefix('$')
                                    ->default(0.00)
                                    ->label('Base Starting Price (AUD)'),

                                Forms\Components\Toggle::make('is_custom_quote_only')
                                    ->label('Custom Quote Only (Bespoke Signage)')
                                    ->helperText('Bypasses cart and directs user to custom measure & quote builder')
                                    ->default(false),

                                Forms\Components\Select::make('status')
                                    ->options([
                                        'published' => 'Published',
                                        'draft' => 'Draft',
                                    ])
                                    ->default('published')
                                    ->required(),
                            ]),

                        // Collapsible SEO Meta Section with Character Counters & Live Google SERP Preview
                        SeoSection::make('products'),
                    ])->columnSpan(['lg' => 1]),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('primary_image')
                    ->label('Thumbnail')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('category.name')
                    ->badge()
                    ->sortable(),

                Tables\Columns\TextColumn::make('base_price')
                    ->money('AUD')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_custom_quote_only')
                    ->label('Quote Only')
                    ->boolean(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'published' => 'success',
                        'draft' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->relationship('category', 'name')
                    ->label('Category'),

                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'published' => 'Published',
                        'draft' => 'Draft',
                    ]),

                Tables\Filters\TernaryFilter::make('is_custom_quote_only')
                    ->label('Quote Only vs Instant Buy'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
