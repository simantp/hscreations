<?php

namespace App\Filament\Widgets;

use App\Models\QuoteRequest;
use Filament\Widgets\ChartWidget;

class QuotePipelineChart extends ChartWidget
{
    protected static ?string $heading = 'Quotes by Service Type';
    protected static ?string $description = 'Active commercial signage & print pipeline';
    protected static ?int $sort = 3;
    protected static bool $isLazy = false;
    protected int | string | array $columnSpan = [
        'default' => 'full',
        'xl' => 1,
    ];
    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $quotes = QuoteRequest::selectRaw('service_type, count(*) as count')
            ->groupBy('service_type')
            ->orderByDesc('count')
            ->get();

        if ($quotes->isEmpty()) {
            return [
                'datasets' => [
                    [
                        'data' => [1],
                        'backgroundColor' => ['#94a3b8'],
                    ],
                ],
                'labels' => ['No Quote Requests Yet'],
            ];
        }

        $colors = [
            '#C8102E', // Brand Red
            '#F37021', // Brand Orange
            '#0284C7', // Sky Blue
            '#10B981', // Emerald
            '#8B5CF6', // Violet
            '#F59E0B', // Amber
            '#64748B', // Slate
        ];

        return [
            'datasets' => [
                [
                    'label' => 'Quote Requests',
                    'data' => $quotes->pluck('count')->toArray(),
                    'backgroundColor' => array_slice($colors, 0, count($quotes)),
                    'borderWidth' => 2,
                    'hoverOffset' => 4,
                ],
            ],
            'labels' => $quotes->pluck('service_type')->map(function ($type) {
                return strlen($type) > 22 ? substr($type, 0, 20) . '...' : $type;
            })->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): ?array
    {
        return [
            'responsive' => true,
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                    'labels' => [
                        'boxWidth' => 12,
                        'padding' => 12,
                        'font' => [
                            'size' => 11,
                        ],
                    ],
                ],
            ],
            'cutout' => '65%',
        ];
    }
}
