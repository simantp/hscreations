<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageServicesPage extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
    use \Filament\Pages\Concerns\InteractsWithFormActions;

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';
    protected static ?string $navigationGroup = 'Website Pages';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Services & Pillars';
    protected static ?string $title = 'Commercial Services & 5 Pillars Editor';
    protected static string $view = 'filament.pages.manage-site-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $keys = [
            'services_badge',
            'services_title',
            'services_subtitle',
            'services_meta_title',
            'services_meta_description',
            'service_pillars',
        ];

        $state = [];
        foreach ($keys as $k) {
            $state[$k] = setting($k);
        }

        if (empty($state['services_badge'])) {
            $state['services_badge'] = 'End-to-End Production & Installation';
        }
        if (empty($state['services_title'])) {
            $state['services_title'] = 'Commercial Print & Signage Services';
        }
        if (empty($state['services_subtitle'])) {
            $state['services_subtitle'] = 'From everyday promotional stationery to bespoke 3D illuminated storefronts and fleet graphics, our certified trades team delivers precision manufacturing across Sydney.';
        }
        if (empty($state['services_meta_title'])) {
            $state['services_meta_title'] = 'Print & Signage Services Sydney | Rockdale & Riverwood | HS Creations';
        }
        if (empty($state['services_meta_description'])) {
            $state['services_meta_description'] = 'Explore HS Creations five core service pillars: Business Cards & Flyers, Banners & Posters, Shopfront Signage, Vehicle Branding, and Custom Design. Sydney workshops.';
        }

        if (empty($state['service_pillars']) || !is_array($state['service_pillars'])) {
            $state['service_pillars'] = [
                [
                    'slug' => 'business-cards-flyers',
                    'title' => 'Business Cards, Flyers & Corporate Stationery',
                    'badge' => 'High-Speed Commercial Digital Print',
                    'desc' => 'Your corporate stationery is often the first physical touchpoint with your clients. We print on heavy-duty 350gsm–450gsm FSC certified boards with luxury matte cello, high gloss, or tactile spot UV varnishes.',
                    'bullets' => "Standard Australian 90x55mm cards\nDouble-sided full colour digital press\n150gsm–350gsm brochures and marketing flyers\nLetterheads, presentation folders and envelopes",
                    'image' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=800&q=80',
                    'direct_question' => 'How quickly can I get business cards printed in Sydney?',
                    'direct_answer' => 'HS Creations prints business cards directly in our Rockdale and Riverwood workshops with standard 24-to-48-hour turnaround, and same-day express service available upon request. Orders can be collected free from our factory counters or couriered across Sydney.',
                ],
                [
                    'slug' => 'banners-posters-stickers',
                    'title' => 'Wide-Format Banners, Corflute Signs & Stickers',
                    'badge' => 'UV-Cured Wide Format Printing',
                    'desc' => 'High-visibility visual marketing built to withstand Sydney sun and rain. We run roll-to-roll eco-solvent and flatbed UV presses capable of printing directly onto 5mm corflute boards, heavy 510gsm outdoor vinyl banners, pull-up retractable cassettes, and custom contour die-cut stickers.',
                    'bullets' => "5mm weatherproof corflute with brass eyelets\nAnti-curl satin roll-up banner cassettes\nUV waterproof outdoor vinyl die-cut stickers\nHigh-res satin architectural posters",
                    'image' => 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?auto=format&fit=crop&w=800&q=80',
                    'direct_question' => 'What is the most durable temporary outdoor sign material for Sydney weather?',
                    'direct_answer' => 'Heavy-duty 5mm fluted polypropylene (Corflute) printed with UV-stabilized inks is the most durable, cost-effective outdoor temporary signage material in Sydney, resisting rain, coastal humidity, and solar UV radiation for 6 to 18 months.',
                ],
                [
                    'slug' => 'shop-signage',
                    'title' => 'Shopfront Signage, 3D Letters & Lightboxes',
                    'badge' => 'Architectural Fabrication & Installation',
                    'desc' => 'Transform your retail store, medical clinic, cafe, or industrial factory. We engineer 3D fabricated acrylic and aluminium letters, Samsung LED illuminated channel letters, double-sided under-awning lightboxes, and architectural glass privacy frosting meeting AS 1428 standards.',
                    'bullets' => "3D illuminated acrylic letters & halo backlighting\nAluminium Composite (ACM) building fascia panels\nUnder-awning double-sided lightboxes\nLicensed boom lift & cherry picker installation in St George",
                    'image' => 'https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=800&q=80',
                    'direct_question' => 'How much does shopfront signage cost in Sydney?',
                    'direct_answer' => 'In Sydney, a standard non-illuminated Aluminium Composite (ACM) shopfront fascia sign typically costs between $1,200 and $3,500, while custom 3D fabricated lettering with internal LED illumination ranges between $3,500 and $9,500+ depending on height and installation access.',
                ],
                [
                    'slug' => 'vehicle-branding',
                    'title' => 'Commercial Vehicle Branding & Fleet Graphics',
                    'badge' => 'Certified Vehicle Cast Vinyl Applications',
                    'desc' => 'Turn your work vehicle into your strongest 24/7 advertising asset. We wrap trade utes, delivery vans, sales sedans, and trucks in our clean temperature-controlled bays at Riverwood and Rockdale. We use premium 3M and Avery Dennison cast wrapping vinyl with UV over-laminates.',
                    'bullets' => "Ute tray sides and one-way rear window vision\nCommercial van side panels and rear door logos\nFull or half vehicle wrapping\nMagnetic vehicle signs for personal/work dual use",
                    'image' => 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=800&q=80',
                    'direct_question' => 'How long does commercial vehicle signage last in Sydney?',
                    'direct_answer' => 'When installed using premium cast vinyl (such as 3M or Avery Dennison) and finished with a matched UV over-laminate, commercial vehicle signage in Sydney typically lasts between 5 and 7 years without peeling, cracking, or color fade.',
                ],
                [
                    'slug' => 'custom-design',
                    'title' => 'Graphic Design, Brand Identity & Print Prep',
                    'badge' => 'In-House Pre-Press & Brand Engineering',
                    'desc' => 'Do not risk expensive reprints from low-resolution artwork or un-vectored logos. Our in-house design studio creates high-impact corporate identities, draws production-ready vector files, renders photorealistic signage architectural elevations, and sets up bleed-compliant print layouts.',
                    'bullets' => "Logo vector redraws and high-res brand packaging\nScale elevations for signage permits and landlord approval\nProfessional pre-press CMYK colour correction\nFast 24hr turnaround on artwork adjustments",
                    'image' => 'https://images.unsplash.com/photo-1542744094-3a31f272c490?auto=format&fit=crop&w=800&q=80',
                    'direct_question' => 'What file format is best for commercial printing and signage?',
                    'direct_answer' => 'The best file format for commercial printing in Australia is a vector PDF (PDF/X-1a or PDF/X-4) with all fonts converted to curves/outlines, colors set to CMYK, images at 300 DPI resolution, and a minimum 3mm external bleed on all perimeter edges.',
                ],
            ];
        }

        $this->form->fill($state);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Services Management')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Services Hub Header & SEO')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Forms\Components\Section::make('Page Header Banner')
                                    ->schema([
                                        Forms\Components\TextInput::make('services_badge')
                                            ->label('Top Eyebrow Badge')
                                            ->required(),
                                        Forms\Components\TextInput::make('services_title')
                                            ->label('Main Page Title')
                                            ->required(),
                                        Forms\Components\Textarea::make('services_subtitle')
                                            ->label('Page Subtitle')
                                            ->rows(3)
                                            ->required()
                                            ->columnSpanFull(),
                                    ])->columns(2),

                                Forms\Components\Section::make('Services SEO Meta')
                                    ->schema([
                                        Forms\Components\TextInput::make('services_meta_title')
                                            ->label('Meta Title')
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('services_meta_description')
                                            ->label('Meta Description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Five Core Service Pillars')
                            ->icon('heroicon-o-bars-3-bottom-left')
                            ->schema([
                                Forms\Components\Repeater::make('service_pillars')
                                    ->label('Service Pillars')
                                    ->schema([
                                        Forms\Components\Grid::make(3)
                                            ->schema([
                                                Forms\Components\TextInput::make('slug')
                                                    ->label('URL Slug')
                                                    ->helperText('e.g. shop-signage, vehicle-branding')
                                                    ->required(),
                                                Forms\Components\TextInput::make('title')
                                                    ->label('Pillar Title')
                                                    ->required()
                                                    ->columnSpan(2),
                                            ]),
                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('badge')
                                                    ->label('Eyebrow Badge / Tagline'),
                                                Forms\Components\TextInput::make('image')
                                                    ->label('Cover Image URL')
                                                    ->placeholder('https://...'),
                                            ]),
                                        Forms\Components\Textarea::make('desc')
                                            ->label('Overview Summary')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('bullets')
                                            ->label('Key Capabilities / Bullets (One per line)')
                                            ->rows(4)
                                            ->columnSpanFull(),
                                        Forms\Components\Section::make('E-E-A-T Q&A FAQ')
                                            ->schema([
                                                Forms\Components\TextInput::make('direct_question')
                                                    ->label('Direct SEO Question')
                                                    ->columnSpanFull(),
                                                Forms\Components\Textarea::make('direct_answer')
                                                    ->label('Authoritative Direct Answer')
                                                    ->rows(3)
                                                    ->columnSpanFull(),
                                            ])->collapsed(),
                                    ])
                                    ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Service Pillar')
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
                ->label('Save Services & Pillars')
                ->submit('save')
                ->color('primary')
                ->icon('heroicon-o-check-circle'),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            Setting::set($key, $value, 'services');
        }

        Notification::make()
            ->title('Services & Pillars saved successfully')
            ->body('Services hub and pillar pages have been updated live on the website.')
            ->success()
            ->send();
    }
}
