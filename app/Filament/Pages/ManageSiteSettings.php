<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\HtmlString;

class ManageSiteSettings extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
    use \Filament\Pages\Concerns\InteractsWithFormActions;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';
    protected static ?string $navigationGroup = 'Settings & Admin';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Site Settings & SEO';
    protected static ?string $title = 'Site Settings & Technical SEO Control Center';
    protected static string $view = 'filament.pages.manage-site-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = Setting::all()->mapWithKeys(function ($s) {
            $val = $s->value;
            if ($s->type === 'json') {
                $val = json_decode($val, true);
            } elseif ($s->type === 'boolean') {
                $val = filter_var($val, FILTER_VALIDATE_BOOLEAN);
            }
            return [$s->key => $val];
        })->toArray();

        $this->form->fill($settings);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Site Configuration')
                    ->tabs([
                        // Tab 1: Hero & Banners
                        Forms\Components\Tabs\Tab::make('Hero & Banners')
                            ->icon('heroicon-o-sparkles')
                            ->schema([
                                Forms\Components\Section::make('Urgent Top Announcement Bar')
                                    ->description('Appears at the very top of all website pages')
                                    ->schema([
                                        Forms\Components\Toggle::make('announcement_enabled')
                                            ->label('Display Announcement Bar')
                                            ->default(true),
                                        Forms\Components\TextInput::make('announcement_text')
                                            ->label('Bar Text / Notice')
                                            ->placeholder('📍 Rockdale & Riverwood Workshops Open Mon-Sat...')
                                            ->columnSpan(2),
                                        Forms\Components\TextInput::make('announcement_link')
                                            ->label('Target Action URL')
                                            ->placeholder('/locations or /quote'),
                                    ])->columns(4),

                                Forms\Components\Section::make('Homepage Hero Presentation')
                                    ->description('Main high-converting banner above the fold')
                                    ->schema([
                                        Forms\Components\TextInput::make('hero_badge')
                                            ->label('Top Eyebrow Badge')
                                            ->placeholder('Two Sydney Workshops — Rockdale & Riverwood')
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('hero_heading')
                                            ->label('Main Headline')
                                            ->placeholder('Quality Printing & Custom Signage, Crafted Locally in Sydney.')
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('hero_subheading')
                                            ->label('Subheading / Value Proposition')
                                            ->rows(3)
                                            ->placeholder('From 24-hour business cards and UV corflute site signs...')
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('hero_cta_primary_label')
                                            ->label('Primary CTA Button Text')
                                            ->placeholder('Explore Products & Pricing →'),
                                        Forms\Components\TextInput::make('hero_cta_primary_url')
                                            ->label('Primary CTA Button URL')
                                            ->placeholder('/products'),
                                        Forms\Components\TextInput::make('hero_cta_secondary_label')
                                            ->label('Secondary CTA Button Text')
                                            ->placeholder('Request Custom Sign Quote'),
                                        Forms\Components\TextInput::make('hero_cta_secondary_url')
                                            ->label('Secondary CTA Button URL')
                                            ->placeholder('/quote'),
                                        Forms\Components\TextInput::make('hero_slide_interval')
                                            ->label('Slide Interval Duration')
                                            ->numeric()
                                            ->default(5)
                                            ->suffix('seconds')
                                            ->helperText('Default is 5 seconds per slide transition.')
                                            ->columnSpan(1),

                                        Forms\Components\Toggle::make('hero_slider_autoplay')
                                            ->label('Autoplay Slider')
                                            ->default(true)
                                            ->inline(false)
                                            ->helperText('Automatically advance slides every 5 seconds (pauses on hover).')
                                            ->columnSpan(1),

                                        Forms\Components\Repeater::make('hero_slides')
                                            ->label('Hero Slider Slides (Individual Images & Callout Badges)')
                                            ->schema([
                                                Forms\Components\FileUpload::make('image')
                                                    ->label('Slide Image')
                                                    ->disk('uploads')
                                                    ->directory('hero')
                                                    ->image()
                                                    ->imageEditor()
                                                    ->maxSize(10240)
                                                    ->required()
                                                    ->columnSpan(2)
                                                    ->helperText('Upload high-res image (PNG, JPG, WebP) to managed uploads/hero folder'),

                                                Forms\Components\TextInput::make('title')
                                                    ->label('Visual Callout Badge Title')
                                                    ->required()
                                                    ->placeholder('e.g. In-House Manufacturing')
                                                    ->columnSpan(1),

                                                Forms\Components\TextInput::make('subtitle')
                                                    ->label('Visual Callout Badge Subtitle')
                                                    ->placeholder('e.g. Princes Hwy & Belmore Rd')
                                                    ->columnSpan(1),

                                                Forms\Components\Textarea::make('description')
                                                    ->label('Visual Callout Description')
                                                    ->rows(2)
                                                    ->placeholder('e.g. High-definition flatbed UV printing, CNC routing...')
                                                    ->columnSpan(2),
                                            ])
                                            ->columns(2)
                                            ->reorderable()
                                            ->collapsible()
                                            ->cloneable()
                                            ->defaultItems(1)
                                            ->itemLabel(fn (array $state): ?string => (!empty($state['title']) ? $state['title'] . (!empty($state['subtitle']) ? ' — ' . $state['subtitle'] : '') : 'Hero Slide'))
                                            ->columnSpanFull(),
                                    ])->columns(2),

                                Forms\Components\Section::make('Mid-Page Promotional Banner')
                                    ->description('Promotional commercial campaign block situated between products and reviews')
                                    ->schema([
                                        Forms\Components\Toggle::make('promo_banner_enabled')
                                            ->label('Display Promotional Banner')
                                            ->default(true),
                                        Forms\Components\TextInput::make('promo_banner_badge')
                                            ->label('Promo Ribbon / Badge')
                                            ->placeholder('Limited Time Sydney Tradie Special'),
                                        Forms\Components\TextInput::make('promo_banner_title')
                                            ->label('Promo Headline')
                                            ->placeholder('Commercial Vehicle Decals + 5 Corflute Signs')
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('promo_banner_desc')
                                            ->label('Offer Details')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('promo_banner_button_text')
                                            ->label('Action Button Label')
                                            ->placeholder('Request Package Quote →'),
                                        Forms\Components\TextInput::make('promo_banner_button_url')
                                            ->label('Action Button Destination')
                                            ->placeholder('/quote'),
                                    ])->columns(2),
                            ]),

                        // Tab 2: Industry & Categories
                        Forms\Components\Tabs\Tab::make('Industry & Categories')
                            ->icon('heroicon-o-squares-2x2')
                            ->schema([
                                Forms\Components\Section::make('Products By Category Homepage Showcase')
                                    ->description('Interactive white card buttons grid based on visual reference')
                                    ->schema([
                                        Forms\Components\Toggle::make('industry_section_enabled')
                                            ->label('Enable Section on Homepage')
                                            ->default(true),

                                        Forms\Components\TextInput::make('industry_section_title')
                                            ->label('Section Title')
                                            ->default('Products By Category')
                                            ->required()
                                            ->columnSpan(2),

                                        Forms\Components\Select::make('industry_section_theme')
                                            ->label('Background Theme')
                                            ->options([
                                                'light' => 'Warm Light Slate & Stone (Matches Website Light Theme)',
                                                'brand' => 'HS Brand Red (Solid #C8102E)',
                                                'dark' => 'Deep Brand Slate (#0f172a)',
                                                'green' => 'Vibrant Industry Green (#76ba3b)',
                                            ])
                                            ->default('light')
                                            ->required(),

                                        Forms\Components\Textarea::make('industry_section_subtitle')
                                            ->label('Section Subtitle / Description')
                                            ->rows(2)
                                            ->columnSpanFull()
                                            ->placeholder('Browse our comprehensive commercial print and custom signage catalog'),
                                    ])->columns(4),

                                Forms\Components\Section::make('Category Navigation Cards')
                                    ->description('Add, reorder, or customize the white card buttons shown on the homepage')
                                    ->schema([
                                        Forms\Components\Repeater::make('industry_cards')
                                            ->label('Card Items')
                                            ->schema([
                                                Forms\Components\TextInput::make('title')
                                                    ->label('Industry / Category Title')
                                                    ->required()
                                                    ->columnSpan(2),

                                                Forms\Components\Select::make('icon')
                                                    ->label('Vector Outline Icon')
                                                    ->options([
                                                        'real-estate' => 'Real Estate / House',
                                                        'shop' => 'Storefront / Retail Awning',
                                                        'construction' => 'Construction Shovel / Tools',
                                                        'election' => 'Election Checkbox / Ballot',
                                                        'exhibition' => 'Exhibition Stand / Easel Board',
                                                        'office' => 'Corporate Office Building',
                                                        'school' => 'School / Education Book',
                                                        'sports' => 'Sports Ball / Rugby',
                                                        'trades' => 'Tradesperson Safety Vest',
                                                        'warehouse' => 'Warehouse Roller Door',
                                                        'hospitality' => 'Hospitality Dining Dish',
                                                        'vehicle' => 'Commercial Van / Fleet',
                                                        'tag' => 'Generic Tag',
                                                    ])
                                                    ->default('real-estate')
                                                    ->required()
                                                    ->columnSpan(1),

                                                Forms\Components\TextInput::make('url')
                                                    ->label('Destination URL')
                                                    ->default('/products')
                                                    ->required()
                                                    ->columnSpan(2),

                                                Forms\Components\Toggle::make('is_active')
                                                    ->label('Visible')
                                                    ->default(true)
                                                    ->columnSpan(1),
                                            ])
                                            ->columns(6)
                                            ->collapsible()
                                            ->reorderable()
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // Tab 3: Locations & Contact
                        Forms\Components\Tabs\Tab::make('Locations & Contact')
                            ->icon('heroicon-o-building-office-2')
                            ->schema([
                                Forms\Components\Section::make('Central Contact & Registration')
                                    ->schema([
                                        Forms\Components\TextInput::make('contact_phone_primary')
                                            ->label('Primary Phone (Rockdale / Main)')
                                            ->placeholder('(02) 8033 7339'),
                                        Forms\Components\TextInput::make('contact_phone_secondary')
                                            ->label('Secondary Phone (Riverwood)')
                                            ->placeholder('(02) 9007 6009'),
                                        Forms\Components\TextInput::make('contact_email')
                                            ->label('Customer Care Email')
                                            ->placeholder('info@hscreations.com.au'),
                                        Forms\Components\TextInput::make('abn_number')
                                            ->label('Australian Business Number (ABN)')
                                            ->placeholder('45 628 912 345'),
                                    ])->columns(2),

                                Forms\Components\Section::make('Rockdale Production Facility')
                                    ->schema([
                                        Forms\Components\TextInput::make('rockdale_address')
                                            ->label('Rockdale Street Address')
                                            ->placeholder('438 Princes Highway, Rockdale NSW 2216')
                                            ->columnSpan(2),
                                        Forms\Components\TextInput::make('rockdale_phone')
                                            ->label('Facility Direct Phone')
                                            ->placeholder('(02) 8033 7339'),
                                        Forms\Components\TextInput::make('rockdale_hours')
                                            ->label('Trading & Pickup Hours')
                                            ->placeholder('Mon–Fri: 8:30 AM – 5:30 PM | Sat: 9:00 AM – 1:00 PM'),
                                        Forms\Components\TextInput::make('rockdale_map_url')
                                            ->label('Google Maps Navigation Link')
                                            ->placeholder('https://maps.google.com/?q=...')
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('rockdale_description')
                                            ->label('Facility Description & Local Suburbs')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                    ])->columns(2),

                                Forms\Components\Section::make('Riverwood Production Facility')
                                    ->schema([
                                        Forms\Components\TextInput::make('riverwood_address')
                                            ->label('Riverwood Street Address')
                                            ->placeholder('74A Belmore Road, Riverwood NSW 2210')
                                            ->columnSpan(2),
                                        Forms\Components\TextInput::make('riverwood_phone')
                                            ->label('Facility Direct Phone')
                                            ->placeholder('(02) 9007 6009'),
                                        Forms\Components\TextInput::make('riverwood_hours')
                                            ->label('Trading & Pickup Hours')
                                            ->placeholder('Mon–Fri: 8:30 AM – 5:30 PM | Sat: 9:00 AM – 1:00 PM'),
                                        Forms\Components\TextInput::make('riverwood_map_url')
                                            ->label('Google Maps Navigation Link')
                                            ->placeholder('https://maps.google.com/?q=...')
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('riverwood_description')
                                            ->label('Facility Description & Trade Vehicle Bays')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        // Tab 3: Footer & Branding
                        Forms\Components\Tabs\Tab::make('Footer & Branding')
                            ->icon('heroicon-o-paint-brush')
                            ->schema([
                                Forms\Components\Section::make('Brand Identity & Bio')
                                    ->schema([
                                        Forms\Components\TextInput::make('site_name')
                                            ->label('Business / Brand Name')
                                            ->placeholder('HS Creations'),
                                        Forms\Components\TextInput::make('site_tagline')
                                            ->label('Brand Tagline')
                                            ->placeholder('Design • Print • Web • Sign'),
                                        Forms\Components\TextInput::make('site_logo')
                                            ->label('Website Brand Logo URL')
                                            ->placeholder('/images/logo.png')
                                            ->helperText('Path to transparent brand logo PNG (e.g. /images/logo.png)')
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('footer_bio')
                                            ->label('Footer Summary Bio')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('copyright_text')
                                            ->label('Footer Copyright Notice')
                                            ->columnSpanFull(),
                                        Forms\Components\Placeholder::make('footer_editor_link')
                                            ->label('Full 4-Column Footer Layout & Content Editor')
                                            ->content(new HtmlString('To edit all 4 footer columns (Services links, Suburbs served, Operating hours, Payment badges, and Legal links), use the dedicated <a href="/admin/manage-footer-page" class="font-bold text-[#c8102e] underline hover:text-[#a60c23]">Footer Content Editor &rarr;</a>'))
                                            ->columnSpanFull(),
                                    ])->columns(2),

                                Forms\Components\Section::make('Social Media Accounts')
                                    ->schema([
                                        Forms\Components\TextInput::make('social_facebook')
                                            ->label('Facebook URL')
                                            ->placeholder('https://www.facebook.com/...'),
                                        Forms\Components\TextInput::make('social_instagram')
                                            ->label('Instagram URL')
                                            ->placeholder('https://www.instagram.com/...'),
                                        Forms\Components\TextInput::make('social_tiktok')
                                            ->label('TikTok URL')
                                            ->placeholder('https://www.tiktok.com/...'),
                                        Forms\Components\TextInput::make('social_linkedin')
                                            ->label('LinkedIn URL')
                                            ->placeholder('https://www.linkedin.com/...'),
                                    ])->columns(2),

                                Forms\Components\Section::make('Payment & Tax Disclosures')
                                    ->schema([
                                        Forms\Components\TextInput::make('payment_methods_text')
                                            ->label('Payment Guarantee / Tax Disclaimers')
                                            ->placeholder('Prices include Australian GST (10%). Secure checkout via Stripe.')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // Tab 4: Global SEO & Schema
                        Forms\Components\Tabs\Tab::make('Global SEO & Schema')
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                Forms\Components\Section::make('Search Engine Meta Defaults')
                                    ->schema([
                                        Forms\Components\TextInput::make('seo_meta_title_template')
                                            ->label('Browser Title Template')
                                            ->helperText('Use {title} as placeholder for individual page/product names')
                                            ->placeholder('{title} | HS Creations Sydney Print & Signage')
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('seo_default_title')
                                            ->label('Default Homepage Title')
                                            ->maxLength(60)
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('seo_default_description')
                                            ->label('Default Meta Description')
                                            ->maxLength(160)
                                            ->rows(3)
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('seo_og_image')
                                            ->label('Default OpenGraph / Social Share Image URL')
                                            ->placeholder('https://... or /images/...')
                                            ->columnSpanFull(),
                                    ]),

                                Forms\Components\Section::make('Google Webmaster & Structured Data')
                                    ->schema([
                                        Forms\Components\TextInput::make('seo_google_verification')
                                            ->label('Google Search Console Verification Code / Tag')
                                            ->helperText('String or meta verification code from Google Search Console'),
                                        Forms\Components\TextInput::make('seo_price_range')
                                            ->label('Schema.org Price Range Indicator')
                                            ->placeholder('$$ or $'),
                                        Forms\Components\Textarea::make('seo_area_served')
                                            ->label('LocalBusiness Schema Service Areas')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        // Tab 5: Analytics & Tracking
                        Forms\Components\Tabs\Tab::make('Analytics & Tracking')
                            ->icon('heroicon-o-chart-bar')
                            ->schema([
                                Forms\Components\Section::make('Analytics Property IDs')
                                    ->schema([
                                        Forms\Components\TextInput::make('analytics_ga4_id')
                                            ->label('Google Analytics 4 Measurement ID')
                                            ->placeholder('G-XXXXXXXXXX'),
                                        Forms\Components\TextInput::make('analytics_gtm_id')
                                            ->label('Google Tag Manager Container ID')
                                            ->placeholder('GTM-XXXXXXX'),
                                    ])->columns(2),

                                Forms\Components\Section::make('Custom Script & HTML Injection')
                                    ->schema([
                                        Forms\Components\Textarea::make('custom_head_scripts')
                                            ->label('Header Code Injection (<head>...</head>)')
                                            ->helperText('Inserted directly before closing </head> tag for Meta Pixel, Hotjar, or external fonts.')
                                            ->rows(6)
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('custom_body_scripts')
                                            ->label('Footer Code Injection (</body>)')
                                            ->helperText('Inserted immediately before closing </body> tag for live chat widgets or tracking pixels.')
                                            ->rows(6)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // Tab 6: Robots & AI Search
                        Forms\Components\Tabs\Tab::make('Robots & AI Search')
                            ->icon('heroicon-o-cpu-chip')
                            ->schema([
                                Forms\Components\Section::make('Robots.txt Directives')
                                    ->description('Served dynamically at /robots.txt for search engine crawlers')
                                    ->schema([
                                        Forms\Components\Textarea::make('robots_txt_custom')
                                            ->label('robots.txt Configuration')
                                            ->rows(8)
                                            ->columnSpanFull(),
                                    ]),

                                Forms\Components\Section::make('LLMs.txt AI Search Manifesto')
                                    ->description('Served dynamically at /llms.txt for LLM conversational search agents (ChatGPT, Claude, Perplexity)')
                                    ->schema([
                                        Forms\Components\Textarea::make('llms_txt_custom')
                                            ->label('llms.txt Manifesto')
                                            ->rows(10)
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
                ->label('Save All Site Settings')
                ->submit('save')
                ->color('primary')
                ->icon('heroicon-o-check-circle'),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            Setting::set($key, $value);
        }

        Notification::make()
            ->title('Site settings updated successfully')
            ->body('Storefront caches have been refreshed. All changes, SEO meta, and banners are now live.')
            ->success()
            ->send();
    }
}