<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class RevenueChart extends ChartWidget
{
    protected static ?string $heading = 'Revenue & Sales Velocity';
    protected static ?string $description = 'Daily commercial orders and revenue in AUD';
    protected static ?int $sort = 2;
    protected static bool $isLazy = false;
    protected int | string | array $columnSpan = [
        'default' => 'full',
        'xl' => 2,
    ];
    protected static ?string $maxHeight = '300px';

    public ?string $filter = '30d';

    protected function getFilters(): ?array
    {
        return [
            '7d' => 'Past 7 Days',
            '14d' => 'Past 14 Days',
            '30d' => 'Past 30 Days',
        ];
    }

    protected function getData(): array
    {
        $days = match ($this->filter) {
            '7d' => 7,
            '14d' => 14,
            default => 30,
        };

        $startDate = now()->subDays($days - 1)->startOfDay();

        $orders = Order::where('created_at', '>=', $startDate)->get();

        $labels = [];
        $revenueData = [];
        $orderCounts = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateStr = $date->format('Y-m-d');
            $label = $days <= 14 ? $date->format('D, d M') : $date->format('d M');
            $labels[] = $label;

            $dayOrders = $orders->filter(function ($order) use ($dateStr) {
                return $order->created_at->format('Y-m-d') === $dateStr;
            });

            $revenueData[] = round((float) $dayOrders->sum('total'), 2);
            $orderCounts[] = $dayOrders->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Revenue ($ AUD)',
                    'data' => $revenueData,
                    'borderColor' => '#C8102E',
                    'backgroundColor' => 'rgba(200, 16, 46, 0.12)',
                    'fill' => 'start',
                    'tension' => 0.35,
                    'yAxisID' => 'y',
                    'borderWidth' => 2.5,
                    'pointBackgroundColor' => '#C8102E',
                    'pointRadius' => $days <= 14 ? 4 : 2,
                ],
                [
                    'label' => 'Orders Count',
                    'data' => $orderCounts,
                    'borderColor' => '#F37021',
                    'backgroundColor' => 'rgba(243, 112, 33, 0.75)',
                    'type' => 'bar',
                    'yAxisID' => 'y1',
                    'borderRadius' => 4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): ?array
    {
        return [
            'responsive' => true,
            'interaction' => [
                'mode' => 'index',
                'intersect' => false,
            ],
            'scales' => [
                'y' => [
                    'type' => 'linear',
                    'display' => true,
                    'position' => 'left',
                    'beginAtZero' => true,
                    'grid' => [
                        'color' => 'rgba(156, 163, 175, 0.12)',
                    ],
                ],
                'y1' => [
                    'type' => 'linear',
                    'display' => true,
                    'position' => 'right',
                    'beginAtZero' => true,
                    'grid' => [
                        'drawOnChartArea' => false,
                    ],
                    'ticks' => [
                        'stepSize' => 1,
                        'precision' => 0,
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'position' => 'top',
                ],
            ],
        ];
    }
}
