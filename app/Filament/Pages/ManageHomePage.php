<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageHomePage extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
    use \Filament\Pages\Concerns\InteractsWithFormActions;

    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationGroup = 'Website Pages';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Home Page';
    protected static ?string $title = 'Home Page Content Editor';
    protected static string $view = 'filament.pages.manage-site-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $keys = [
            'hero_heading',
            'hero_subheading',
            'hero_cta_primary_label',
            'hero_cta_primary_url',
            'hero_cta_secondary_label',
            'hero_cta_secondary_url',
            'hero_slides',
            'industry_section_enabled',
            'industry_section_title',
            'industry_section_subtitle',
            'popular_section_badge',
            'popular_section_title',
            'home_capabilities_badge',
            'home_capabilities_title',
            'home_capabilities_subtitle',
            'home_promo_title',
            'home_promo_subtitle',
            'home_promo_cta_label',
            'home_promo_cta_url',
            'home_quote_card_title',
            'home_quote_card_subtitle',
            'home_quote_card_cta_label',
            'seo_home_title',
            'seo_home_description',
        ];

        $state = [];
        foreach ($keys as $k) {
            $state[$k] = setting($k);
        }

        // Set rich default fallbacks if empty
        if (empty($state['hero_heading'])) {
            $state['hero_heading'] = 'Quality Printing & Custom Signage, Crafted Locally in Sydney.';
        }
        if (empty($state['hero_subheading'])) {
            $state['hero_subheading'] = 'From 24-hour business cards and UV corflute site signs to 3D illuminated shopfront fascias and commercial vehicle wraps. Order online or visit our St George workshops.';
        }
        if (empty($state['hero_cta_primary_label'])) {
            $state['hero_cta_primary_label'] = 'Explore Products & Pricing →';
        }
        if (empty($state['hero_cta_primary_url'])) {
            $state['hero_cta_primary_url'] = '/products';
        }
        if (empty($state['hero_cta_secondary_label'])) {
            $state['hero_cta_secondary_label'] = 'Request Custom Sign Quote';
        }
        if (empty($state['hero_cta_secondary_url'])) {
            $state['hero_cta_secondary_url'] = '/quote';
        }
        if (!isset($state['industry_section_enabled'])) {
            $state['industry_section_enabled'] = true;
        }
        if (empty($state['industry_section_title'])) {
            $state['industry_section_title'] = 'Products By Category';
        }
        if (empty($state['industry_section_subtitle'])) {
            $state['industry_section_subtitle'] = 'Browse our comprehensive commercial print and custom signage catalog';
        }
        if (empty($state['popular_section_badge'])) {
            $state['popular_section_badge'] = 'Fast Online Ordering';
        }
        if (empty($state['popular_section_title'])) {
            $state['popular_section_title'] = 'Popular Print Products';
        }
        if (empty($state['home_capabilities_badge'])) {
            $state['home_capabilities_badge'] = 'Comprehensive Visual Solutions';
        }
        if (empty($state['home_capabilities_title'])) {
            $state['home_capabilities_title'] = 'Five Core Capabilities Built for Sydney Businesses';
        }
        if (empty($state['home_capabilities_subtitle'])) {
            $state['home_capabilities_subtitle'] = 'Operating our own flatbed UV, wide-format roll, and digital presses across Rockdale and Riverwood.';
        }
        if (empty($state['home_promo_title'])) {
            $state['home_promo_title'] = 'Need Custom Architectural Signage or High-Volume Print?';
        }
        if (empty($state['home_promo_subtitle'])) {
            $state['home_promo_subtitle'] = 'Our estimators provide fast site surveys, council-compliant drawings, and same-day turnaround quotes across Sydney.';
        }
        if (empty($state['home_promo_cta_label'])) {
            $state['home_promo_cta_label'] = 'Request a Free Custom Quote →';
        }
        if (empty($state['home_promo_cta_url'])) {
            $state['home_promo_cta_url'] = '/quote';
        }
        if (empty($state['home_quote_card_title'])) {
            $state['home_quote_card_title'] = 'Need a Custom Signage Solution?';
        }
        if (empty($state['home_quote_card_subtitle'])) {
            $state['home_quote_card_subtitle'] = 'Upload your site plans or artwork vector files for instant expert evaluation and fast trade pricing.';
        }
        if (empty($state['home_quote_card_cta_label'])) {
            $state['home_quote_card_cta_label'] = 'Request Custom Sign Quote';
        }

        $this->form->fill($state);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Home Page Sections')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Hero Presentation')
                            ->icon('heroicon-o-sparkles')
                            ->schema([
                                Forms\Components\Section::make('Hero Main Headlines & Action Buttons')
                                    ->description('Configure the main headline, description and call-to-action buttons')
                                    ->schema([
                                        Forms\Components\TextInput::make('hero_heading')
                                            ->label('Main Hero Headline')
                                            ->required()
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('hero_subheading')
                                            ->label('Subheading / Value Proposition')
                                            ->rows(3)
                                            ->required()
                                            ->columnSpanFull(),
                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('hero_cta_primary_label')
                                                    ->label('Primary CTA Button Text')
                                                    ->required(),
                                                Forms\Components\TextInput::make('hero_cta_primary_url')
                                                    ->label('Primary CTA Target URL')
                                                    ->required(),
                                                Forms\Components\TextInput::make('hero_cta_secondary_label')
                                                    ->label('Secondary CTA Button Text')
                                                    ->required(),
                                                Forms\Components\TextInput::make('hero_cta_secondary_url')
                                                    ->label('Secondary CTA Target URL')
                                                    ->required(),
                                            ]),
                                    ]),

                                Forms\Components\Section::make('Hero Interactive Showcase Slider')
                                    ->description('Featured showcase cards displayed inside the interactive hero slider')
                                    ->schema([
                                        Forms\Components\Repeater::make('hero_slides')
                                            ->label('Slider Slides')
                                            ->schema([
                                                Forms\Components\TextInput::make('title')
                                                    ->label('Slide Title')
                                                    ->required(),
                                                Forms\Components\TextInput::make('badge')
                                                    ->label('Badge / Category'),
                                                Forms\Components\Textarea::make('description')
                                                    ->label('Brief Description')
                                                    ->rows(2),
                                                Forms\Components\TextInput::make('image')
                                                    ->label('Image URL')
                                                    ->placeholder('https://... or /images/...'),
                                            ])
                                            ->columns(2)
                                            ->collapsible()
                                            ->defaultItems(2),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Products By Category')
                            ->icon('heroicon-o-squares-2x2')
                            ->schema([
                                Forms\Components\Section::make('Category Showcase Grid Settings')
                                    ->description('Configure the visual industry & product category showcase directly below hero')
                                    ->schema([
                                        Forms\Components\Toggle::make('industry_section_enabled')
                                            ->label('Enable "Products By Category" Section on Homepage')
                                            ->default(true),
                                        Forms\Components\TextInput::make('industry_section_title')
                                            ->label('Section Title')
                                            ->required()
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('industry_section_subtitle')
                                            ->label('Section Subtitle')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Popular Print Products')
                            ->icon('heroicon-o-fire')
                            ->schema([
                                Forms\Components\Section::make('Instant-Buy Products Section')
                                    ->description('Configure the instant-order products section displayed on the homepage')
                                    ->schema([
                                        Forms\Components\TextInput::make('popular_section_badge')
                                            ->label('Top Eyebrow Badge')
                                            ->placeholder('Fast Online Ordering'),
                                        Forms\Components\TextInput::make('popular_section_title')
                                            ->label('Section Heading')
                                            ->placeholder('Popular Print Products')
                                            ->required(),
                                    ])->columns(2),
                            ]),

                        Forms\Components\Tabs\Tab::make('Core Capabilities & Pillars')
                            ->icon('heroicon-o-cpu-chip')
                            ->schema([
                                Forms\Components\Section::make('Five Core Capabilities Intro')
                                    ->description('Introductory text preceding the 5 service capabilities grid')
                                    ->schema([
                                        Forms\Components\TextInput::make('home_capabilities_badge')
                                            ->label('Section Badge'),
                                        Forms\Components\TextInput::make('home_capabilities_title')
                                            ->label('Section Heading')
                                            ->required(),
                                        Forms\Components\Textarea::make('home_capabilities_subtitle')
                                            ->label('Section Subtitle / Description')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Promotional CTA Banners')
                            ->icon('heroicon-o-megaphone')
                            ->schema([
                                Forms\Components\Section::make('Full-Width Commercial Promotional Banner')
                                    ->schema([
                                        Forms\Components\TextInput::make('home_promo_title')
                                            ->label('Banner Heading')
                                            ->required(),
                                        Forms\Components\Textarea::make('home_promo_subtitle')
                                            ->label('Banner Subtitle')
                                            ->rows(2),
                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('home_promo_cta_label')
                                                    ->label('Button Text'),
                                                Forms\Components\TextInput::make('home_promo_cta_url')
                                                    ->label('Button URL'),
                                            ]),
                                    ]),

                                Forms\Components\Section::make('Bespoke Custom Signage Quote Card')
                                    ->schema([
                                        Forms\Components\TextInput::make('home_quote_card_title')
                                            ->label('Card Heading'),
                                        Forms\Components\Textarea::make('home_quote_card_subtitle')
                                            ->label('Card Subtitle')
                                            ->rows(2),
                                        Forms\Components\TextInput::make('home_quote_card_cta_label')
                                            ->label('Button Text'),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('SEO Meta')
                            ->icon('heroicon-o-magnifying-glass')
                            ->schema([
                                Forms\Components\Section::make('Homepage Search Engine Optimization')
                                    ->schema([
                                        Forms\Components\TextInput::make('seo_home_title')
                                            ->label('Homepage Meta Title')
                                            ->placeholder('HS Creations | Printing & Signage Rockdale, Riverwood & Sydney')
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('seo_home_description')
                                            ->label('Homepage Meta Description')
                                            ->placeholder('Business cards, banners, stickers, shop signage and vehicle branding...')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Home Page Changes')
                ->submit('save')
                ->color('primary')
                ->icon('heroicon-o-check-circle'),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            Setting::set($key, $value, 'home');
        }

        Notification::make()
            ->title('Home Page updated successfully')
            ->body('All changes are now live on the storefront homepage.')
            ->success()
            ->send();
    }
}
