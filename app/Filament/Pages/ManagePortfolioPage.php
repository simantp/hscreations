<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManagePortfolioPage extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
    use \Filament\Pages\Concerns\InteractsWithFormActions;

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'Website Pages';
    protected static ?int $navigationSort = 4;
    protected static ?string $navigationLabel = 'Portfolio Showcase';
    protected static ?string $title = 'Completed Projects & Portfolio Showcase';
    protected static string $view = 'filament.pages.manage-site-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $keys = [
            'portfolio_badge',
            'portfolio_title',
            'portfolio_subtitle',
            'portfolio_meta_title',
            'portfolio_meta_description',
            'portfolio_projects',
        ];

        $state = [];
        foreach ($keys as $k) {
            $state[$k] = setting($k);
        }

        if (empty($state['portfolio_badge'])) {
            $state['portfolio_badge'] = 'Sydney Work Showcase';
        }
        if (empty($state['portfolio_title'])) {
            $state['portfolio_title'] = 'Completed Print & Signage Projects';
        }
        if (empty($state['portfolio_subtitle'])) {
            $state['portfolio_subtitle'] = 'Take a look through our recent installations and finished commercial print jobs delivered across Rockdale, Riverwood, St George, and Greater Sydney.';
        }
        if (empty($state['portfolio_meta_title'])) {
            $state['portfolio_meta_title'] = 'Recent Completed Signage & Print Projects Sydney | HS Creations Portfolio';
        }
        if (empty($state['portfolio_meta_description'])) {
            $state['portfolio_meta_description'] = 'Explore recent vehicle wraps, 3D shopfront signs, lightboxes, banners, and print projects delivered across Rockdale, Riverwood, Hurstville and Sydney.';
        }

        if (empty($state['portfolio_projects']) || !is_array($state['portfolio_projects'])) {
            $state['portfolio_projects'] = [
                [
                    'category' => 'shopfront',
                    'title' => '3D Fabricated Illuminated Retail Storefront',
                    'suburb' => 'Kogarah NSW',
                    'materials' => '3D Acrylic Letters, Samsung LED Halo Backlit, 3mm ACM Fascia',
                    'desc' => 'Complete storefront renovation including removal of old plywood sign, installation of 6-metre anthracite grey composite panels, and energy-efficient 3D warm-white LED letters.',
                    'image' => 'https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=800&q=80',
                ],
                [
                    'category' => 'vehicles',
                    'title' => 'Electrical Fleet Van Graphics & One-Way Vision',
                    'suburb' => 'Riverwood NSW',
                    'materials' => 'Avery Dennison Cast Vinyl, UV Gloss Laminate, Perforated Rear Vision',
                    'desc' => 'Branding for three commercial trade vans. Precision applied at our Riverwood workshop with zero seams and bubble-free installation.',
                    'image' => 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=800&q=80',
                ],
                [
                    'category' => 'banners',
                    'title' => 'Construction Site Mesh Banners & Flute Signs',
                    'suburb' => 'Rockdale NSW',
                    'materials' => 'Premium Air-Mesh Vinyl 280gsm, 5mm UV Flute Safety Signs',
                    'desc' => 'Wind-permeable boundary perimeter banners and council mandatory safety sign packages for a 12-unit residential building site on Princes Hwy.',
                    'image' => 'https://images.unsplash.com/photo-1541888946425-d0fbb186c5f7?auto=format&fit=crop&w=800&q=80',
                ],
                [
                    'category' => 'shopfront',
                    'title' => 'Under-Awning Double-Sided LED Lightbox',
                    'suburb' => 'Hurstville NSW',
                    'materials' => 'Extruded Aluminium Frame, Translucent Opal Acrylic, IP67 Waterproof LEDs',
                    'desc' => 'High-visibility illuminated sign for pedestrian street traffic, complete with engineering structural sign-off and council approval drawings.',
                    'image' => 'https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?auto=format&fit=crop&w=800&q=80',
                ],
                [
                    'category' => 'stationery',
                    'title' => 'Luxury Velvet Business Cards with Raised Gold Foil',
                    'suburb' => 'Bexley NSW',
                    'materials' => '450gsm Premium Artboard, Soft-Touch Velvet Cello, Digital Hot Stamping',
                    'desc' => 'Executive business cards for a boutique architecture practice. Printed and finished in 24 hours at our Rockdale press facility.',
                    'image' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=800&q=80',
                ],
                [
                    'category' => 'vehicles',
                    'title' => 'Civil Contractor Ute Tray Wrap & Door Logos',
                    'suburb' => 'Peakhurst NSW',
                    'materials' => '3M 1080 Series Cast Wrap Film, High-Tack Reflective Hazard Striping',
                    'desc' => 'Heavy-duty commercial utility truck vehicle branding with Chapter 8 compliant rear reflective chevron safety striping for civil highway access.',
                    'image' => 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=800&q=80',
                ],
            ];
        }

        $this->form->fill($state);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Portfolio Showcase')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Header & SEO')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Forms\Components\Section::make('Page Header Banner')
                                    ->schema([
                                        Forms\Components\TextInput::make('portfolio_badge')
                                            ->label('Top Eyebrow Badge')
                                            ->required(),
                                        Forms\Components\TextInput::make('portfolio_title')
                                            ->label('Main Page Title')
                                            ->required(),
                                        Forms\Components\Textarea::make('portfolio_subtitle')
                                            ->label('Page Subtitle')
                                            ->rows(3)
                                            ->required()
                                            ->columnSpanFull(),
                                    ])->columns(2),

                                Forms\Components\Section::make('Portfolio SEO Meta')
                                    ->schema([
                                        Forms\Components\TextInput::make('portfolio_meta_title')
                                            ->label('Meta Title')
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('portfolio_meta_description')
                                            ->label('Meta Description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Showcase Projects')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                Forms\Components\Repeater::make('portfolio_projects')
                                    ->label('Completed Projects')
                                    ->schema([
                                        Forms\Components\Grid::make(3)
                                            ->schema([
                                                Forms\Components\Select::make('category')
                                                    ->label('Filter Category')
                                                    ->options([
                                                        'shopfront' => 'Shopfront & Lightboxes',
                                                        'vehicles' => 'Vehicle Wraps & Fleets',
                                                        'banners' => 'Banners & Corflute',
                                                        'stationery' => 'Cards & Stationery',
                                                    ])
                                                    ->required(),
                                                Forms\Components\TextInput::make('title')
                                                    ->label('Project Title')
                                                    ->required()
                                                    ->columnSpan(2),
                                            ]),
                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('suburb')
                                                    ->label('Suburb / Location')
                                                    ->placeholder('e.g. Kogarah NSW'),
                                                Forms\Components\TextInput::make('image')
                                                    ->label('Project Photo Image URL')
                                                    ->placeholder('https://... or /images/...'),
                                            ]),
                                        Forms\Components\TextInput::make('materials')
                                            ->label('Materials & Specs')
                                            ->placeholder('e.g. 3D Acrylic Letters, Samsung LED Halo Backlit')
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('desc')
                                            ->label('Project Scope & Overview')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ])
                                    ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Portfolio Project')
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
                ->label('Save Portfolio Projects')
                ->submit('save')
                ->color('primary')
                ->icon('heroicon-o-check-circle'),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            Setting::set($key, $value, 'portfolio');
        }

        Notification::make()
            ->title('Portfolio saved successfully')
            ->body('Projects showcase has been updated live on the storefront portfolio page.')
            ->success()
            ->send();
    }
}
