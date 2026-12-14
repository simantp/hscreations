<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReviewResource\Pages;
use App\Models\Review;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';
    protected static ?string $navigationGroup = 'Orders & Quotes';
    protected static ?int $navigationSort = 3;

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('is_approved', false)->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Customer reviews pending moderation';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Review Details')
                    ->schema([
                        Forms\Components\TextInput::make('customer_name')
                            ->required()
                            ->label('Customer Name'),

                        Forms\Components\TextInput::make('suburb')
                            ->label('Local Suburb / Company')
                            ->placeholder('e.g. Rockdale NSW'),

                        Forms\Components\Select::make('rating')
                            ->options([
                                5 => '5 Stars (★★★★★)',
                                4 => '4 Stars (★★★★☆)',
                                3 => '3 Stars (★★★☆☆)',
                                2 => '2 Stars (★★☆☆☆)',
                                1 => '1 Star (★☆☆☆☆)',
                            ])
                            ->default(5)
                            ->required(),

                        Forms\Components\Select::make('source')
                            ->options([
                                'google' => 'Google Business Profile',
                                'site' => 'Direct Site Feedback',
                            ])
                            ->default('google')
                            ->required(),

                        Forms\Components\Select::make('product_id')
                            ->relationship('product', 'name')
                            ->label('Associated Product (Optional)')
                            ->searchable()
                            ->placeholder('General Review / Workshop Service'),

                        Forms\Components\Toggle::make('is_approved')
                            ->label('Approved & Published')
                            ->default(true),

                        Forms\Components\Textarea::make('body')
                            ->rows(4)
                            ->required()
                            ->columnSpanFull()
                            ->label('Review Testimonial Body'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('customer_name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('suburb')
                    ->searchable(),

                Tables\Columns\TextColumn::make('rating')
                    ->badge()
                    ->color('warning')
                    ->formatStateUsing(fn (int $state): string => str_repeat('★', $state)),

                Tables\Columns\TextColumn::make('source')
                    ->badge()
                    ->color('info'),

                Tables\Columns\IconColumn::make('is_approved')
                    ->label('Approved')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_approved')
                    ->label('Approval Status'),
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
            'index' => Pages\ListReviews::route('/'),
            'create' => Pages\CreateReview::route('/create'),
            'edit' => Pages\EditReview::route('/{record}/edit'),
        ];
    }
}
