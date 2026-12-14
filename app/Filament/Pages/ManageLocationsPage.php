<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageLocationsPage extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
    use \Filament\Pages\Concerns\InteractsWithFormActions;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    protected static ?string $navigationGroup = 'Website Pages';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = 'Locations & Workshops';
    protected static ?string $title = 'Rockdale & Riverwood Workshops & Locations';
    protected static string $view = 'filament.pages.manage-site-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $keys = [
            'locations_badge',
            'locations_title',
            'locations_subtitle',
            'locations_meta_title',
            'locations_meta_description',
            'locations_service_areas',
            'rockdale_title',
            'rockdale_address',
            'rockdale_phone',
            'rockdale_hours',
            'rockdale_parking',
            'rockdale_map_url',
            'rockdale_rating',
            'riverwood_title',
            'riverwood_address',
            'riverwood_phone',
            'riverwood_hours',
            'riverwood_parking',
            'riverwood_map_url',
            'riverwood_rating',
            'locations_faqs',
        ];

        $state = [];
        foreach ($keys as $k) {
            $state[$k] = setting($k);
        }

        if (empty($state['locations_badge'])) {
            $state['locations_badge'] = 'Hyperlocal Sydney Print & Signage Service';
        }
        if (empty($state['locations_title'])) {
            $state['locations_title'] = 'Our Sydney Workshops & St George Service Areas';
        }
        if (empty($state['locations_subtitle'])) {
            $state['locations_subtitle'] = 'HS Creations manufactures and installs signage locally from two primary facilities in Rockdale and Riverwood. We don’t outsource to interstate factories — we measure, print, build, and install across Southern Sydney ourselves.';
        }
        if (empty($state['locations_meta_title'])) {
            $state['locations_meta_title'] = 'Printing & Signage Rockdale, Riverwood & St George Area Sydney | HS Creations';
        }
        if (empty($state['locations_meta_description'])) {
            $state['locations_meta_description'] = 'Local Sydney print & signage workshops in Rockdale (438 Princes Hwy) and Riverwood (74A Belmore Rd). Servicing Kogarah, Hurstville, Bexley, Peakhurst and Greater Sydney.';
        }
        if (empty($state['locations_service_areas'])) {
            $state['locations_service_areas'] = 'Rockdale, Riverwood, Kogarah, Hurstville, Bexley, Peakhurst, Beverly Hills, Carlton, Arncliffe, Kingsgrove, Penshurst, and Greater Sydney.';
        }
        if (empty($state['rockdale_title'])) {
            $state['rockdale_title'] = 'Rockdale Workshop Hub';
        }
        if (empty($state['rockdale_address'])) {
            $state['rockdale_address'] = '438 Princes Highway, Rockdale NSW 2216';
        }
        if (empty($state['rockdale_phone'])) {
            $state['rockdale_phone'] = '(02) 8033 7339';
        }
        if (empty($state['rockdale_hours'])) {
            $state['rockdale_hours'] = 'Mon–Fri: 8:30am – 5:30pm | Sat: 9:00am – 1:00pm';
        }
        if (empty($state['rockdale_parking'])) {
            $state['rockdale_parking'] = 'Customer parking bays at front and rear entrance.';
        }
        if (empty($state['rockdale_map_url'])) {
            $state['rockdale_map_url'] = 'https://maps.google.com/?q=438+Princes+Highway+Rockdale+NSW+2216';
        }
        if (empty($state['rockdale_rating'])) {
            $state['rockdale_rating'] = '4.9 ★ (80+ Verified Reviews)';
        }
        if (empty($state['riverwood_title'])) {
            $state['riverwood_title'] = 'Riverwood Workshop Hub';
        }
        if (empty($state['riverwood_address'])) {
            $state['riverwood_address'] = '74A Belmore Road, Riverwood NSW 2210';
        }
        if (empty($state['riverwood_phone'])) {
            $state['riverwood_phone'] = '(02) 9007 6009';
        }
        if (empty($state['riverwood_hours'])) {
            $state['riverwood_hours'] = 'Mon–Fri: 8:30am – 5:30pm | Sat: 9:00am – 1:00pm';
        }
        if (empty($state['riverwood_parking'])) {
            $state['riverwood_parking'] = 'Dedicated trade vehicle fitting bays and customer parking.';
        }
        if (empty($state['riverwood_map_url'])) {
            $state['riverwood_map_url'] = 'https://maps.google.com/?q=74A+Belmore+Road+Riverwood+NSW+2210';
        }
        if (empty($state['riverwood_rating'])) {
            $state['riverwood_rating'] = '4.9 ★ (70+ Verified Reviews)';
        }

        if (empty($state['locations_faqs']) || !is_array($state['locations_faqs'])) {
            $state['locations_faqs'] = [
                [
                    'question' => 'Where are HS Creations workshops located in Sydney?',
                    'answer' => 'HS Creations operates two full-service printing and signage manufacturing workshops in Sydney: 438 Princes Highway, Rockdale NSW 2216 (Ph: 02 8033 7339) and 74A Belmore Road, Riverwood NSW 2210 (Ph: 02 9007 6009).',
                ],
                [
                    'question' => 'Do you provide on-site sign installation across the St George area?',
                    'answer' => 'Yes. HS Creations has its own licensed sign installation crews servicing Rockdale, Riverwood, Kogarah, Hurstville, Bexley, Peakhurst, Beverly Hills, and all St George suburbs with cherry pickers, scissor lifts, and council-compliant installation.',
                ],
                [
                    'question' => 'Can I pick up my business cards or banners for free?',
                    'answer' => 'Yes, customers can collect finished orders free of charge from either our Rockdale workshop counter on Princes Highway or our Riverwood facility on Belmore Road during business hours.',
                ],
            ];
        }

        $this->form->fill($state);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Locations & Workshop Facilities')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Header & SEO')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Forms\Components\Section::make('Page Header Banner')
                                    ->schema([
                                        Forms\Components\TextInput::make('locations_badge')
                                            ->label('Top Eyebrow Badge')
                                            ->required(),
                                        Forms\Components\TextInput::make('locations_title')
                                            ->label('Main Page Title')
                                            ->required(),
                                        Forms\Components\Textarea::make('locations_subtitle')
                                            ->label('Page Subtitle')
                                            ->rows(3)
                                            ->required()
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('locations_service_areas')
                                            ->label('Suburbs & Regional Service Areas')
                                            ->columnSpanFull(),
                                    ])->columns(2),

                                Forms\Components\Section::make('Locations SEO Meta')
                                    ->schema([
                                        Forms\Components\TextInput::make('locations_meta_title')
                                            ->label('Meta Title')
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('locations_meta_description')
                                            ->label('Meta Description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Rockdale Workshop')
                            ->icon('heroicon-o-building-storefront')
                            ->schema([
                                Forms\Components\Section::make('Workshop 01: Rockdale Facility')
                                    ->schema([
                                        Forms\Components\TextInput::make('rockdale_title')
                                            ->label('Hub Title')
                                            ->required(),
                                        Forms\Components\TextInput::make('rockdale_address')
                                            ->label('Street Address')
                                            ->required(),
                                        Forms\Components\TextInput::make('rockdale_phone')
                                            ->label('Phone Number')
                                            ->required(),
                                        Forms\Components\TextInput::make('rockdale_hours')
                                            ->label('Trading Hours')
                                            ->required(),
                                        Forms\Components\TextInput::make('rockdale_parking')
                                            ->label('Customer Parking Details')
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('rockdale_map_url')
                                            ->label('Google Maps Navigation Link')
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('rockdale_rating')
                                            ->label('Review Badge / Rating'),
                                    ])->columns(2),
                            ]),

                        Forms\Components\Tabs\Tab::make('Riverwood Workshop')
                            ->icon('heroicon-o-wrench')
                            ->schema([
                                Forms\Components\Section::make('Workshop 02: Riverwood Facility')
                                    ->schema([
                                        Forms\Components\TextInput::make('riverwood_title')
                                            ->label('Hub Title')
                                            ->required(),
                                        Forms\Components\TextInput::make('riverwood_address')
                                            ->label('Street Address')
                                            ->required(),
                                        Forms\Components\TextInput::make('riverwood_phone')
                                            ->label('Phone Number')
                                            ->required(),
                                        Forms\Components\TextInput::make('riverwood_hours')
                                            ->label('Trading Hours')
                                            ->required(),
                                        Forms\Components\TextInput::make('riverwood_parking')
                                            ->label('Customer Parking Details')
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('riverwood_map_url')
                                            ->label('Google Maps Navigation Link')
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('riverwood_rating')
                                            ->label('Review Badge / Rating'),
                                    ])->columns(2),
                            ]),

                        Forms\Components\Tabs\Tab::make('Locations FAQ')
                            ->icon('heroicon-o-question-mark-circle')
                            ->schema([
                                Forms\Components\Repeater::make('locations_faqs')
                                    ->label('Frequently Asked Questions')
                                    ->schema([
                                        Forms\Components\TextInput::make('question')
                                            ->label('Question')
                                            ->required(),
                                        Forms\Components\Textarea::make('answer')
                                            ->label('Answer')
                                            ->rows(3)
                                            ->required(),
                                    ])
                                    ->itemLabel(fn (array $state): ?string => $state['question'] ?? 'FAQ Item')
                                    ->collapsible()
                                    ->columnSpanFull(),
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
                ->label('Save Locations Content')
                ->submit('save')
                ->color('primary')
                ->icon('heroicon-o-check-circle'),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            Setting::set($key, $value, 'locations');
        }

        Notification::make()
            ->title('Locations & Workshops saved successfully')
            ->body('Locations page and workshop NAP records updated live on the website.')
            ->success()
            ->send();
    }
}
