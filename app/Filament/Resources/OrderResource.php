<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationGroup = 'Orders & Quotes';
    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'order_number';

    public static function getGloballySearchableAttributes(): array
    {
        return ['order_number', 'customer_name', 'customer_email', 'phone'];
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        /** @var \App\Models\Order $record */
        return [
            'Customer' => $record->customer_name,
            'Total' => '$' . number_format($record->total, 2) . ' AUD',
            'Status' => ucfirst(str_replace('_', ' ', $record->status)),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::whereIn('status', ['pending', 'in_production', 'ready_for_pickup'])->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Orders in active production or pending pickup';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        // Customer & Invoicing Info
                        Forms\Components\Section::make('Order & Customer Information')
                            ->schema([
                                Forms\Components\TextInput::make('order_number')
                                    ->disabled()
                                    ->label('Order Number'),

                                Forms\Components\TextInput::make('customer_name')
                                    ->disabled()
                                    ->label('Customer Name'),

                                Forms\Components\TextInput::make('customer_email')
                                    ->disabled()
                                    ->label('Email Address'),

                                Forms\Components\TextInput::make('customer_phone')
                                    ->disabled()
                                    ->label('Phone Number'),

                                Forms\Components\TextInput::make('delivery_method')
                                    ->disabled()
                                    ->label('Delivery / Pickup Method'),

                                Forms\Components\TextInput::make('stripe_payment_id')
                                    ->disabled()
                                    ->label('Stripe Transaction ID'),
                            ])->columns(2),

                        // Inlined Order Items Table
                        Forms\Components\Section::make('Ordered Items')
                            ->schema([
                                Forms\Components\Repeater::make('items')
                                    ->relationship('items')
                                    ->schema([
                                        Forms\Components\TextInput::make('product_name')
                                            ->disabled()
                                            ->label('Product'),
                                        Forms\Components\TextInput::make('variant_name')
                                            ->disabled()
                                            ->label('Specification / Variant'),
                                        Forms\Components\TextInput::make('quantity')
                                            ->disabled()
                                            ->label('Qty'),
                                        Forms\Components\TextInput::make('unit_price')
                                            ->disabled()
                                            ->prefix('$')
                                            ->label('Unit Price'),
                                        Forms\Components\Textarea::make('options_summary')
                                            ->disabled()
                                            ->columnSpanFull()
                                            ->label('Notes & Options'),
                                    ])
                                    ->columns(4)
                                    ->deletable(false)
                                    ->addable(false),
                            ]),
                    ])->columnSpan(['lg' => 2]),

                // Right Sidebar: Status & Financials
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Fulfillment & Status')
                            ->schema([
                                Forms\Components\Select::make('status')
                                    ->options([
                                        'pending' => 'Pending Review',
                                        'in_production' => 'In Production',
                                        'ready_for_pickup' => 'Ready for Pickup',
                                        'dispatched' => 'Dispatched / Shipped',
                                        'completed' => 'Completed',
                                        'cancelled' => 'Cancelled',
                                    ])
                                    ->required()
                                    ->label('Fulfillment Status'),

                                Forms\Components\Select::make('payment_status')
                                    ->options([
                                        'paid_stripe_test' => 'Paid (Stripe AU)',
                                        'paid_cash' => 'Paid (In Store)',
                                        'unpaid' => 'Unpaid / On Account',
                                    ])
                                    ->required()
                                    ->label('Payment Status'),

                                Forms\Components\Textarea::make('customer_notes')
                                    ->rows(3)
                                    ->label('Internal Production Notes')
                                    ->placeholder('e.g. Artwork verified, printed at Rockdale press #2'),
                            ]),

                        Forms\Components\Section::make('Financials Breakdown')
                            ->schema([
                                Forms\Components\TextInput::make('subtotal')
                                    ->disabled()
                                    ->prefix('$')
                                    ->label('Subtotal (Excl. GST)'),

                                Forms\Components\TextInput::make('gst')
                                    ->disabled()
                                    ->prefix('$')
                                    ->label('Australian GST (10%)'),

                                Forms\Components\TextInput::make('shipping_amount')
                                    ->disabled()
                                    ->prefix('$')
                                    ->label('Shipping Fee'),

                                Forms\Components\TextInput::make('total')
                                    ->disabled()
                                    ->prefix('$')
                                    ->label('Total Paid (AUD)'),
                            ]),
                    ])->columnSpan(['lg' => 1]),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->fontFamily('mono'),

                Tables\Columns\TextColumn::make('customer_name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('total')
                    ->money('AUD')
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('payment_status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid_stripe_test', 'paid_cash' => 'success',
                        default => 'danger',
                    }),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success',
                        'in_production', 'ready_for_pickup' => 'info',
                        'cancelled' => 'danger',
                        default => 'warning',
                    }),

                Tables\Columns\TextColumn::make('delivery_method')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Placed At')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'in_production' => 'In Production',
                        'ready_for_pickup' => 'Ready for Pickup',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListOrders::route('/'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
