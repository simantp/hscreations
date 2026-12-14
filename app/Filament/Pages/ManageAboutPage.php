<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageAboutPage extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
    use \Filament\Pages\Concerns\InteractsWithFormActions;

    protected static ?string $navigationIcon = 'heroicon-o-information-circle';
    protected static ?string $navigationGroup = 'Website Pages';
    protected static ?int $navigationSort = 5;
    protected static ?string $navigationLabel = 'About Us';
    protected static ?string $title = 'About HS Creations Content Editor';
    protected static string $view = 'filament.pages.manage-site-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $keys = [
            'about_badge',
            'about_title',
            'about_subtitle',
            'about_meta_title',
            'about_meta_description',
            'about_story_badge',
            'about_story_heading',
            'about_story_p1',
            'about_story_p2',
            'about_story_image',
            'about_point1_title',
            'about_point1_text',
            'about_point2_title',
            'about_point2_text',
            'about_machinery_badge',
            'about_machinery_heading',
            'about_machinery_subtitle',
            'about_machinery_items',
        ];

        $state = [];
        foreach ($keys as $k) {
            $state[$k] = setting($k);
        }

        if (empty($state['about_badge'])) {
            $state['about_badge'] = 'Independent Sydney Manufacturer';
        }
        if (empty($state['about_title'])) {
            $state['about_title'] = 'About HS Creations';
        }
        if (empty($state['about_subtitle'])) {
            $state['about_subtitle'] = 'Operating from two dedicated facilities on Princes Highway, Rockdale and Belmore Road, Riverwood, we provide businesses with reliable print craftsmanship and certified signage installation.';
        }
        if (empty($state['about_meta_title'])) {
            $state['about_meta_title'] = 'About HS Creations | Sydney Signage & Commercial Print Specialists';
        }
        if (empty($state['about_meta_description'])) {
            $state['about_meta_description'] = 'Learn about HS Creations: independent Sydney print & sign manufacturer operating workshops in Rockdale and Riverwood. In-house flatbed UV, wide format, and certified installers.';
        }
        if (empty($state['about_story_badge'])) {
            $state['about_story_badge'] = 'Local Craftsmanship';
        }
        if (empty($state['about_story_heading'])) {
            $state['about_story_heading'] = 'Why Having Real Sydney Workshops Matters';
        }
        if (empty($state['about_story_p1'])) {
            $state['about_story_p1'] = 'Too many online print sites are simply drop-shippers: virtual brokers who take your payment, outsource your job to large automated interstate trade hubs, and have no ability to troubleshoot color inconsistencies, verify card thickness, or help you meet a hard deadline.';
        }
        if (empty($state['about_story_p2'])) {
            $state['about_story_p2'] = 'At HS Creations, our printing presses and signage fabrication beds are right here in Rockdale and Riverwood. You can walk in, feel physical paper stocks, inspect printed color proofs, or discuss a multi-metre illuminated shopfront sign directly with the craftsperson who will build it.';
        }
        if (empty($state['about_story_image'])) {
            $state['about_story_image'] = 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1000&q=80';
        }
        if (empty($state['about_point1_title'])) {
            $state['about_point1_title'] = '100% Sydney Made';
        }
        if (empty($state['about_point1_text'])) {
            $state['about_point1_text'] = 'Local jobs and direct control';
        }
        if (empty($state['about_point2_title'])) {
            $state['about_point2_title'] = 'Dual Locations';
        }
        if (empty($state['about_point2_text'])) {
            $state['about_point2_text'] = 'Rockdale & Riverwood facilities';
        }
        if (empty($state['about_machinery_badge'])) {
            $state['about_machinery_badge'] = 'Production Infrastructure';
        }
        if (empty($state['about_machinery_heading'])) {
            $state['about_machinery_heading'] = 'Our In-House Machinery';
        }
        if (empty($state['about_machinery_subtitle'])) {
            $state['about_machinery_subtitle'] = 'We continually invest in modern production hardware to deliver sharp resolution, reliable color calibration, and durable outdoor lifespan.';
        }

        if (empty($state['about_machinery_items']) || !is_array($state['about_machinery_items'])) {
            $state['about_machinery_items'] = [
                [
                    'code' => 'UV',
                    'title' => 'Direct-to-Substrate Flatbed UV Press',
                    'desc' => 'Prints directly onto 5mm corflute, 3mm ACM aluminium composite, foamex, acrylic, and timber boards with instant UV LED ink curing.',
                ],
                [
                    'code' => 'CNC',
                    'title' => 'Digital Contour Flatbed Cutter & Router',
                    'desc' => 'Camera-guided optical registration for precision die-cutting stickers to custom shapes, cutting 3D acrylic lettering, and folding composite trays.',
                ],
                [
                    'code' => 'WIDE',
                    'title' => 'High-Speed Eco-Solvent Wide Format Press',
                    'desc' => 'Prints rich, vibrant photographic outdoor banners, vehicle wrapping cast vinyls, and anti-curl satin roll-up banner cassettes up to 3.2m wide.',
                ],
            ];
        }

        $this->form->fill($state);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('About Page Content')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Header & SEO')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Forms\Components\Section::make('Page Header Banner')
                                    ->schema([
                                        Forms\Components\TextInput::make('about_badge')
                                            ->label('Top Eyebrow Badge')
                                            ->required(),
                                        Forms\Components\TextInput::make('about_title')
                                            ->label('Main Page Title')
                                            ->required(),
                                        Forms\Components\Textarea::make('about_subtitle')
                                            ->label('Page Subtitle')
                                            ->rows(3)
                                            ->required()
                                            ->columnSpanFull(),
                                    ])->columns(2),

                                Forms\Components\Section::make('About SEO Meta')
                                    ->schema([
                                        Forms\Components\TextInput::make('about_meta_title')
                                            ->label('Meta Title')
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('about_meta_description')
                                            ->label('Meta Description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Our Story & Craftsmanship')
                            ->icon('heroicon-o-heart')
                            ->schema([
                                Forms\Components\Section::make('Sydney Local Manufacturing Story')
                                    ->schema([
                                        Forms\Components\TextInput::make('about_story_badge')
                                            ->label('Eyebrow Badge'),
                                        Forms\Components\TextInput::make('about_story_heading')
                                            ->label('Section Headline')
                                            ->required(),
                                        Forms\Components\Textarea::make('about_story_p1')
                                            ->label('Paragraph 1')
                                            ->rows(3)
                                            ->required()
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('about_story_p2')
                                            ->label('Paragraph 2')
                                            ->rows(3)
                                            ->required()
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('about_story_image')
                                            ->label('Workshop Photo Image URL')
                                            ->placeholder('https://... or /images/...')
                                            ->columnSpanFull(),
                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('about_point1_title')
                                                    ->label('Highlight 1 Title'),
                                                Forms\Components\TextInput::make('about_point1_text')
                                                    ->label('Highlight 1 Subtitle'),
                                                Forms\Components\TextInput::make('about_point2_title')
                                                    ->label('Highlight 2 Title'),
                                                Forms\Components\TextInput::make('about_point2_text')
                                                    ->label('Highlight 2 Subtitle'),
                                            ]),
                                    ])->columns(2),
                            ]),

                        Forms\Components\Tabs\Tab::make('Production Infrastructure')
                            ->icon('heroicon-o-cog-6-tooth')
                            ->schema([
                                Forms\Components\Section::make('Machinery Section Intro')
                                    ->schema([
                                        Forms\Components\TextInput::make('about_machinery_badge')
                                            ->label('Section Badge'),
                                        Forms\Components\TextInput::make('about_machinery_heading')
                                            ->label('Section Heading')
                                            ->required(),
                                        Forms\Components\Textarea::make('about_machinery_subtitle')
                                            ->label('Section Description')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                    ])->columns(2),

                                Forms\Components\Repeater::make('about_machinery_items')
                                    ->label('Production Machinery Cards')
                                    ->schema([
                                        Forms\Components\Grid::make(3)
                                            ->schema([
                                                Forms\Components\TextInput::make('code')
                                                    ->label('Badge / Initials (e.g. UV, CNC)')
                                                    ->required(),
                                                Forms\Components\TextInput::make('title')
                                                    ->label('Machine Name')
                                                    ->required()
                                                    ->columnSpan(2),
                                            ]),
                                        Forms\Components\Textarea::make('desc')
                                            ->label('Capability Description')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                    ])
                                    ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Machine')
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
                ->label('Save About Us Content')
                ->submit('save')
                ->color('primary')
                ->icon('heroicon-o-check-circle'),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            Setting::set($key, $value, 'about');
        }

        Notification::make()
            ->title('About Us content saved successfully')
            ->body('About page (/about) has been updated live on the website.')
            ->success()
            ->send();
    }
}
