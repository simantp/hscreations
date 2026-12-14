<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestOrders extends BaseWidget
{
    protected static ?int $sort = 4;
    protected static bool $isLazy = false;
    protected int | string | array $columnSpan = [
        'default' => 'full',
        '2xl' => 1,
    ];

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Order::query()->latest()->limit(5)
            )
            ->heading('Recent Online Orders')
            ->description('Latest commercial print & merchandise checkouts')
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->label('Order #')
                    ->weight('bold')
                    ->fontFamily('mono')
                    ->searchable(),
                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Customer')
                    ->description(fn (Order $record) => $record->customer_email)
                    ->searchable(),
                Tables\Columns\TextColumn::make('total')
                    ->label('Total (AUD)')
                    ->money('AUD')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success',
                        'in_production', 'ready_for_pickup' => 'info',
                        'cancelled' => 'danger',
                        default => 'warning',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst(str_replace('_', ' ', $state))),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Placed')
                    ->since(),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->url(fn (Order $record): string => "/admin/orders/{$record->id}")
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->tooltip('Open Order Details'),
            ]);
    }
}
