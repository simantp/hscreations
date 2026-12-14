<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageCatalogPage extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
    use \Filament\Pages\Concerns\InteractsWithFormActions;

    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-line';
    protected static ?string $navigationGroup = 'Products & Catalog';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = 'Catalog Page Content';
    protected static ?string $title = 'Products Catalog Page Content';
    protected static string $view = 'filament.pages.manage-site-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $keys = [
            'catalog_badge',
            'catalog_title',
            'catalog_subtitle',
            'catalog_empty_text',
            'catalog_meta_title',
            'catalog_meta_description',
        ];

        $state = [];
        foreach ($keys as $k) {
            $state[$k] = setting($k);
        }

        if (empty($state['catalog_badge'])) {
            $state['catalog_badge'] = 'Instant Online Pricing & Custom Quotes';
        }
        if (empty($state['catalog_title'])) {
            $state['catalog_title'] = 'Browse Commercial Print & Signage';
        }
        if (empty($state['catalog_subtitle'])) {
            $state['catalog_subtitle'] = 'Instant online pricing for standard digital print and custom quote builders for architectural signage.';
        }
        if (empty($state['catalog_empty_text'])) {
            $state['catalog_empty_text'] = 'No products found matching your current filter criteria.';
        }
        if (empty($state['catalog_meta_title'])) {
            $state['catalog_meta_title'] = 'Commercial Print & Signage Products Catalog Sydney | HS Creations';
        }
        if (empty($state['catalog_meta_description'])) {
            $state['catalog_meta_description'] = 'Browse business cards, banners, corflute signs, shopfront lettering, vehicle graphics and stickers available in Sydney.';
        }

        $this->form->fill($state);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Products Catalog Page Presentation')
                    ->description('Manage the hero header banner and SEO for the public catalog page (/products)')
                    ->schema([
                        Forms\Components\TextInput::make('catalog_badge')
                            ->label('Top Eyebrow Badge')
                            ->required(),
                        Forms\Components\TextInput::make('catalog_title')
                            ->label('Catalog Main Title')
                            ->required(),
                        Forms\Components\Textarea::make('catalog_subtitle')
                            ->label('Catalog Subtitle / Description')
                            ->rows(2)
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('catalog_empty_text')
                            ->label('Empty State Message')
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Catalog SEO Meta')
                    ->schema([
                        Forms\Components\TextInput::make('catalog_meta_title')
                            ->label('Meta Title')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('catalog_meta_description')
                            ->label('Meta Description')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Catalog Content')
                ->submit('save')
                ->color('primary')
                ->icon('heroicon-o-check-circle'),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            Setting::set($key, $value, 'catalog');
        }

        Notification::make()
            ->title('Catalog page content saved')
            ->body('Storefront catalog page (/products) has been updated.')
            ->success()
            ->send();
    }
}
