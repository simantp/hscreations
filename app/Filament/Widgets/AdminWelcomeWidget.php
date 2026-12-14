<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\QuoteRequest;
use App\Models\Setting;
use Filament\Widgets\Widget;

class AdminWelcomeWidget extends Widget
{
    protected static string $view = 'filament.widgets.admin-welcome-widget';
    protected static ?int $sort = 0;
    protected int | string | array $columnSpan = 'full';
    protected static bool $isLazy = false;

    public function getViewData(): array
    {
        $hour = (int) now()->timezone('Australia/Sydney')->format('H');
        $greeting = match (true) {
            $hour < 12 => 'Good morning',
            $hour < 17 => 'Good afternoon',
            default => 'Good evening',
        };

        return [
            'greeting' => $greeting,
            'userName' => auth()->user()?->name ?? 'Sydney Team',
            'pendingQuotes' => QuoteRequest::whereIn('status', ['new', 'pending'])->count(),
            'activeOrders' => Order::whereIn('status', ['pending', 'in_production', 'ready_for_pickup'])->count(),
            'sitePhone' => Setting::get('contact_phone', '0405 500 500'),
            'sydneyTime' => now()->timezone('Australia/Sydney')->format('g:i A, D d M Y'),
        ];
    }
}
