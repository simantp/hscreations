<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuoteRequestResource\Pages;
use App\Models\QuoteRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QuoteRequestResource extends Resource
{
    protected static ?string $model = QuoteRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationGroup = 'Orders & Quotes';
    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'customer_name';

    public static function getGloballySearchableAttributes(): array
    {
        return ['customer_name', 'business_name', 'email', 'phone', 'service_type'];
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        /** @var \App\Models\QuoteRequest $record */
        return [
            'Service' => $record->service_type,
            'Workshop' => $record->preferred_location ?: 'Sydney',
            'Status' => ucfirst($record->status),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::whereIn('status', ['new', 'pending'])->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Quotes awaiting workshop review';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Customer Project Request')
                            ->schema([
                                Forms\Components\TextInput::make('customer_name')
                                    ->required()
                                    ->label('Customer Name'),

                                Forms\Components\TextInput::make('email')
                                    ->email()
                                    ->required()
                                    ->label('Email'),

                                Forms\Components\TextInput::make('phone')
                                    ->tel()
                                    ->required()
                                    ->label('Phone Number'),

                                Forms\Components\TextInput::make('service_type')
                                    ->required()
                                    ->label('Requested Service / Sign Type'),

                                Forms\Components\TextInput::make('dimensions')
                                    ->placeholder('e.g. 3000mm x 800mm')
                                    ->label('Approx. Dimensions'),

                                Forms\Components\Select::make('preferred_location')
                                    ->options([
                                        'Rockdale (438 Princes Hwy)' => 'Rockdale (438 Princes Hwy)',
                                        'Riverwood (74A Belmore Rd)' => 'Riverwood (74A Belmore Rd)',
                                        'On-site St George / Sydney' => 'On-site St George / Sydney',
                                    ])
                                    ->required()
                                    ->label('Workshop / Site Preference'),

                                Forms\Components\Textarea::make('description')
                                    ->required()
                                    ->rows(4)
                                    ->columnSpanFull()
                                    ->label('Project Description & Requirements'),

                                Forms\Components\TextInput::make('file_upload_path')
                                    ->label('Uploaded Artwork / Site Photo Path')
                                    ->columnSpanFull()
                                    ->helperText('Saved in storage/app/public/artwork_quotes'),
                            ])->columns(2),
                    ])->columnSpan(['lg' => 2]),

                // Estimator Admin Controls
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Estimation & Status')
                            ->schema([
                                Forms\Components\Select::make('status')
                                    ->options([
                                        'new' => 'New — Needs Review',
                                        'quoted' => 'Quoted — Proposal Sent',
                                        'won' => 'Won — Job Confirmed',
                                        'lost' => 'Lost / Cancelled',
                                    ])
                                    ->default('new')
                                    ->required()
                                    ->label('Lead Status'),
                            ]),

                        Forms\Components\Section::make('Quick Action Info')
                            ->schema([
                                Forms\Components\Placeholder::make('created_at')
                                    ->label('Submitted At')
                                    ->content(fn (?QuoteRequest $record): string => $record ? $record->created_at->format('d M Y, h:i A') : '-'),
                            ]),
                    ])->columnSpan(['lg' => 1]),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('customer_name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('service_type')
                    ->searchable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),

                Tables\Columns\TextColumn::make('email')
                    ->searchable(),

                Tables\Columns\TextColumn::make('preferred_location')
                    ->label('Workshop'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'new' => 'warning',
                        'quoted' => 'info',
                        'won' => 'success',
                        'lost' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Received')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'new' => 'New',
                        'quoted' => 'Quoted',
                        'won' => 'Won',
                        'lost' => 'Lost',
                    ]),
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
            'index' => Pages\ListQuoteRequests::route('/'),
            'create' => Pages\CreateQuoteRequest::route('/create'),
            'edit' => Pages\EditQuoteRequest::route('/{record}/edit'),
        ];
    }
}
