<?php

namespace App\Filament\Widgets;

use App\Models\QuoteRequest;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestQuoteRequests extends BaseWidget
{
    protected static ?int $sort = 5;
    protected static bool $isLazy = false;
    protected int | string | array $columnSpan = [
        'default' => 'full',
        '2xl' => 1,
    ];

    public function table(Table $table): Table
    {
        return $table
            ->query(
                QuoteRequest::query()->latest()->limit(5)
            )
            ->heading('Recent Custom Signage Quotes')
            ->description('Commercial estimates requiring workshop pricing')
            ->columns([
                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Client')
                    ->description(fn (QuoteRequest $record) => $record->business_name ?: $record->phone)
                    ->weight('bold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('service_type')
                    ->label('Service')
                    ->badge()
                    ->color('info')
                    ->limit(24),
                Tables\Columns\TextColumn::make('preferred_location')
                    ->label('Workshop')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn (?string $state) => str_contains($state ?? '', 'Riverwood') ? 'Riverwood' : (str_contains($state ?? '', 'Rockdale') ? 'Rockdale' : 'Sydney On-site')),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'new', 'pending' => 'warning',
                        'quoted' => 'info',
                        'won' => 'success',
                        'lost' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Submitted')
                    ->since(),
            ])
            ->actions([
                Tables\Actions\Action::make('edit')
                    ->url(fn (QuoteRequest $record): string => "/admin/quote-requests/{$record->id}/edit")
                    ->icon('heroicon-m-pencil-square')
                    ->tooltip('Edit Quote & Send Estimate'),
            ]);
    }
}
