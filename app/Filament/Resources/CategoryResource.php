<?php

namespace App\Filament\Resources;

use App\Filament\Forms\Components\SeoSection;
use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $navigationGroup = 'Products & Catalog';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Category Details')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(Category::class, 'slug', ignoreRecord: true),

                        Forms\Components\Select::make('parent_id')
                            ->relationship('parent', 'name')
                            ->label('Parent Category')
                            ->searchable()
                            ->placeholder('None (Top-Level Category)'),

                        Forms\Components\TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->label('Sort Order Priority'),

                        Forms\Components\Select::make('icon')
                            ->label('Industry / Category Vector Icon')
                            ->options([
                                'real-estate' => 'Real Estate / House',
                                'shop' => 'Storefront / Retail Awning',
                                'construction' => 'Construction Shovel / Tools',
                                'election' => 'Election Checkbox / Ballot',
                                'exhibition' => 'Exhibition Stand / Easel Board',
                                'office' => 'Corporate Office Building',
                                'school' => 'School / Education Book',
                                'sports' => 'Sports Ball / Rugby',
                                'trades' => 'Tradesperson Safety Vest',
                                'warehouse' => 'Warehouse Roller Door',
                                'hospitality' => 'Hospitality Dining Dish',
                                'vehicle' => 'Commercial Van / Fleet',
                                'tag' => 'Generic Tag',
                            ])
                            ->searchable()
                            ->placeholder('Select vector icon'),

                        Forms\Components\TextInput::make('image')
                            ->label('Category Banner Image URL')
                            ->columnSpanFull()
                            ->placeholder('https://... or /images/...'),

                        Forms\Components\Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Description shown on category archive page for visitors and search engines'),
                    ])->columns(2),

                SeoSection::make('products'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('slug')
                    ->searchable()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('parent.name')
                    ->label('Parent Category')
                    ->default('—')
                    ->sortable(),

                Tables\Columns\TextColumn::make('products_count')
                    ->counts('products')
                    ->label('Products')
                    ->badge(),

                Tables\Columns\TextColumn::make('sort_order')
                    ->sortable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order')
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
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
