<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageFooterPage extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
    use \Filament\Pages\Concerns\InteractsWithFormActions;

    protected static ?string $navigationIcon = 'heroicon-o-bars-3-bottom-left';
    protected static ?string $navigationGroup = 'Website Pages';
    protected static ?int $navigationSort = 7;
    protected static ?string $navigationLabel = 'Footer';
    protected static ?string $title = 'Website Footer Content Editor';
    protected static string $view = 'filament.pages.manage-site-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $keys = [
            // Col 1: Brand & Workshops
            'footer_bio',
            'contact_email',
            'footer_rockdale_title',
            'rockdale_address',
            'rockdale_phone',
            'footer_riverwood_title',
            'riverwood_address',
            'riverwood_phone',

            // Col 2: Services & Quick Links
            'footer_services_title',
            'footer_services_links',
            'footer_services_cta_label',
            'footer_services_cta_url',

            // Col 3: Areas & Suburbs
            'footer_areas_title',
            'footer_areas_subtitle',
            'footer_areas_suburbs',
            'footer_areas_link_label',
            'footer_areas_link_url',

            // Col 4: Hours, Payments & Social
            'footer_hours_title',
            'footer_hours_mon_fri_label',
            'footer_hours_mon_fri',
            'footer_hours_sat_label',
            'footer_hours_sat',
            'footer_hours_sun_label',
            'footer_hours_sun',
            'footer_payments_title',
            'payment_methods_text',
            'footer_payment_badges',
            'footer_social_title',
            'social_facebook',
            'social_instagram',
            'social_tiktok',
            'social_linkedin',

            // Bottom Bar: Copyright & Links
            'copyright_text',
            'footer_legal_links',
        ];

        $state = [];
        foreach ($keys as $k) {
            $state[$k] = setting($k);
        }

        // Col 1 Defaults
        if (empty($state['footer_bio'])) {
            $state['footer_bio'] = 'Commercial printing, retail shop signage, 3D lettering, and vehicle wraps crafted across our two Sydney production facilities in Rockdale and Riverwood.';
        }
        if (empty($state['contact_email'])) {
            $state['contact_email'] = 'info@hscreations.com.au';
        }
        if (empty($state['footer_rockdale_title'])) {
            $state['footer_rockdale_title'] = 'Rockdale Workshop:';
        }
        if (empty($state['rockdale_address'])) {
            $state['rockdale_address'] = '438 Princes Highway, Rockdale NSW 2216';
        }
        if (empty($state['rockdale_phone'])) {
            $state['rockdale_phone'] = '(02) 8033 7339';
        }
        if (empty($state['footer_riverwood_title'])) {
            $state['footer_riverwood_title'] = 'Riverwood Workshop:';
        }
        if (empty($state['riverwood_address'])) {
            $state['riverwood_address'] = '74A Belmore Road, Riverwood NSW 2210';
        }
        if (empty($state['riverwood_phone'])) {
            $state['riverwood_phone'] = '(02) 9007 6009';
        }

        // Col 2 Defaults
        if (empty($state['footer_services_title'])) {
            $state['footer_services_title'] = 'What We Do';
        }
        if (empty($state['footer_services_links'])) {
            $state['footer_services_links'] = [
                ['label' => 'Business Cards & Stationery', 'url' => '/products/business-cards-flyers'],
                ['label' => 'Corflute Signs & Pull-up Banners', 'url' => '/products/banners-posters-stickers'],
                ['label' => 'Custom Die-Cut Vinyl Stickers', 'url' => '/products/banners-posters-stickers'],
                ['label' => '3D Fabricated Shopfront Signage', 'url' => '/services/shop-signage'],
                ['label' => 'Illuminated LED Lightboxes', 'url' => '/services/shop-signage'],
                ['label' => 'Commercial Vehicle Wraps & Ute Signage', 'url' => '/services/vehicle-branding'],
                ['label' => 'Office Window Frosting & Privacy Decals', 'url' => '/services/shop-signage'],
            ];
        }
        if (empty($state['footer_services_cta_label'])) {
            $state['footer_services_cta_label'] = 'Request Bespoke Installation Quote →';
        }
        if (empty($state['footer_services_cta_url'])) {
            $state['footer_services_cta_url'] = '/quote';
        }

        // Col 3 Defaults
        if (empty($state['footer_areas_title'])) {
            $state['footer_areas_title'] = 'St George & Sydney Areas';
        }
        if (empty($state['footer_areas_subtitle'])) {
            $state['footer_areas_subtitle'] = 'Local factory pickup, mobile installation teams, and courier delivery throughout:';
        }
        if (empty($state['footer_areas_suburbs'])) {
            $state['footer_areas_suburbs'] = [
                'Rockdale 2216', 'Riverwood 2210', 'Kogarah 2217', 'Hurstville 2220',
                'Bexley 2207', 'Peakhurst 2210', 'Beverly Hills 2209', 'Kingsgrove 2208',
                'Penshurst 2222', 'Carlton 2218', 'Arncliffe 2205', 'Sydney CBD'
            ];
        }
        if (empty($state['footer_areas_link_label'])) {
            $state['footer_areas_link_label'] = 'View comprehensive service map & turnaround →';
        }
        if (empty($state['footer_areas_link_url'])) {
            $state['footer_areas_link_url'] = '/locations';
        }

        // Col 4 Defaults
        if (empty($state['footer_hours_title'])) {
            $state['footer_hours_title'] = 'Production Hours';
        }
        if (empty($state['footer_hours_mon_fri_label'])) {
            $state['footer_hours_mon_fri_label'] = 'Monday – Friday:';
        }
        if (empty($state['footer_hours_mon_fri'])) {
            $state['footer_hours_mon_fri'] = '8:30 AM – 5:30 PM';
        }
        if (empty($state['footer_hours_sat_label'])) {
            $state['footer_hours_sat_label'] = 'Saturday:';
        }
        if (empty($state['footer_hours_sat'])) {
            $state['footer_hours_sat'] = '9:00 AM – 1:00 PM';
        }
        if (empty($state['footer_hours_sun_label'])) {
            $state['footer_hours_sun_label'] = 'Sunday:';
        }
        if (empty($state['footer_hours_sun'])) {
            $state['footer_hours_sun'] = 'Closed (Online open 24/7)';
        }
        if (empty($state['footer_payments_title'])) {
            $state['footer_payments_title'] = 'Secure Payments';
        }
        if (empty($state['payment_methods_text'])) {
            $state['payment_methods_text'] = 'Prices include Australian GST (10%). Secure checkout via Stripe.';
        }
        if (empty($state['footer_payment_badges'])) {
            $state['footer_payment_badges'] = ['Visa', 'Mastercard', 'AMEX', 'Apple Pay'];
        }
        if (empty($state['footer_social_title'])) {
            $state['footer_social_title'] = 'Connect With Us';
        }

        // Bottom Bar Defaults
        if (empty($state['copyright_text'])) {
            $state['copyright_text'] = '© ' . date('Y') . ' HS Creations. All rights reserved. ABN registered. Australian owned & operated.';
        }
        if (empty($state['footer_legal_links'])) {
            $state['footer_legal_links'] = [
                ['label' => 'About Us', 'url' => '/about'],
                ['label' => 'Workshops', 'url' => '/locations'],
                ['label' => 'Custom Quotes', 'url' => '/quote'],
                ['label' => 'llms.txt', 'url' => '/llms.txt'],
                ['label' => 'Sitemap', 'url' => '/sitemap.xml'],
            ];
        }

        $this->form->fill($state);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Footer Management')
                    ->tabs([
                        // Tab 1: Column 1
                        Forms\Components\Tabs\Tab::make('Col 1: Brand & Workshops')
                            ->icon('heroicon-o-building-storefront')
                            ->schema([
                                Forms\Components\Section::make('Brand Bio & Public Support')
                                    ->description('Summary narrative and inquiry email displayed under the logo in footer column 1')
                                    ->schema([
                                        Forms\Components\Textarea::make('footer_bio')
                                            ->label('Footer Summary Narrative')
                                            ->rows(3)
                                            ->required()
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('contact_email')
                                            ->label('Public Inquiries Email')
                                            ->email()
                                            ->required()
                                            ->columnSpanFull(),
                                    ]),

                                Forms\Components\Section::make('Rockdale Facility Card')
                                    ->schema([
                                        Forms\Components\TextInput::make('footer_rockdale_title')
                                            ->label('Card Heading')
                                            ->required(),
                                        Forms\Components\TextInput::make('rockdale_phone')
                                            ->label('Direct Telephone')
                                            ->required(),
                                        Forms\Components\TextInput::make('rockdale_address')
                                            ->label('Street Address')
                                            ->required()
                                            ->columnSpanFull(),
                                    ])->columns(2),

                                Forms\Components\Section::make('Riverwood Facility Card')
                                    ->schema([
                                        Forms\Components\TextInput::make('footer_riverwood_title')
                                            ->label('Card Heading')
                                            ->required(),
                                        Forms\Components\TextInput::make('riverwood_phone')
                                            ->label('Direct Telephone')
                                            ->required(),
                                        Forms\Components\TextInput::make('riverwood_address')
                                            ->label('Street Address')
                                            ->required()
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        // Tab 2: Column 2
                        Forms\Components\Tabs\Tab::make('Col 2: Services & Pillars')
                            ->icon('heroicon-o-wrench-screwdriver')
                            ->schema([
                                Forms\Components\Section::make('Services Column Heading')
                                    ->schema([
                                        Forms\Components\TextInput::make('footer_services_title')
                                            ->label('Column Title')
                                            ->required(),
                                    ]),

                                Forms\Components\Section::make('Service Links List')
                                    ->description('Add, reorder, or update links pointing to key commercial print and signage products or services')
                                    ->schema([
                                        Forms\Components\Repeater::make('footer_services_links')
                                            ->label('Services Navigation Links')
                                            ->schema([
                                                Forms\Components\TextInput::make('label')
                                                    ->label('Link Label')
                                                    ->required(),
                                                Forms\Components\TextInput::make('url')
                                                    ->label('Target URL')
                                                    ->required(),
                                            ])
                                            ->columns(2)
                                            ->collapsible()
                                            ->reorderableWithButtons()
                                            ->columnSpanFull(),
                                    ]),

                                Forms\Components\Section::make('Prominent Quote CTA Link')
                                    ->schema([
                                        Forms\Components\TextInput::make('footer_services_cta_label')
                                            ->label('Highlighted CTA Link Text')
                                            ->required(),
                                        Forms\Components\TextInput::make('footer_services_cta_url')
                                            ->label('Target CTA URL')
                                            ->required(),
                                    ])->columns(2),
                            ]),

                        // Tab 3: Column 3
                        Forms\Components\Tabs\Tab::make('Col 3: Suburbs & Delivery')
                            ->icon('heroicon-o-map-pin')
                            ->schema([
                                Forms\Components\Section::make('Service Area Overview')
                                    ->schema([
                                        Forms\Components\TextInput::make('footer_areas_title')
                                            ->label('Column Title')
                                            ->required(),
                                        Forms\Components\Textarea::make('footer_areas_subtitle')
                                            ->label('Dispatch & Delivery Notice')
                                            ->rows(2)
                                            ->required()
                                            ->columnSpanFull(),
                                    ]),

                                Forms\Components\Section::make('Suburbs & Regional Coverage Badges')
                                    ->description('Add or remove suburb tags displayed in the geographical service block')
                                    ->schema([
                                        Forms\Components\TagsInput::make('footer_areas_suburbs')
                                            ->label('Serviced Suburbs & Postcodes')
                                            ->placeholder('Type suburb and press Enter')
                                            ->columnSpanFull(),
                                    ]),

                                Forms\Components\Section::make('Locations Hub Link')
                                    ->schema([
                                        Forms\Components\TextInput::make('footer_areas_link_label')
                                            ->label('Link Text')
                                            ->required(),
                                        Forms\Components\TextInput::make('footer_areas_link_url')
                                            ->label('Target URL')
                                            ->required(),
                                    ])->columns(2),
                            ]),

                        // Tab 4: Column 4
                        Forms\Components\Tabs\Tab::make('Col 4: Hours & Payments')
                            ->icon('heroicon-o-clock')
                            ->schema([
                                Forms\Components\Section::make('Production Hours Schedule')
                                    ->schema([
                                        Forms\Components\TextInput::make('footer_hours_title')
                                            ->label('Section Title')
                                            ->required()
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('footer_hours_mon_fri_label')
                                            ->label('Mon-Fri Row Label')
                                            ->required(),
                                        Forms\Components\TextInput::make('footer_hours_mon_fri')
                                            ->label('Mon-Fri Operating Hours')
                                            ->required(),
                                        Forms\Components\TextInput::make('footer_hours_sat_label')
                                            ->label('Saturday Row Label')
                                            ->required(),
                                        Forms\Components\TextInput::make('footer_hours_sat')
                                            ->label('Saturday Operating Hours')
                                            ->required(),
                                        Forms\Components\TextInput::make('footer_hours_sun_label')
                                            ->label('Sunday Row Label')
                                            ->required(),
                                        Forms\Components\TextInput::make('footer_hours_sun')
                                            ->label('Sunday Operating Hours')
                                            ->required(),
                                    ])->columns(2),

                                Forms\Components\Section::make('Payment Security & Accepted Methods')
                                    ->schema([
                                        Forms\Components\TextInput::make('footer_payments_title')
                                            ->label('Section Title')
                                            ->required(),
                                        Forms\Components\Textarea::make('payment_methods_text')
                                            ->label('GST & Security Notice')
                                            ->rows(2)
                                            ->required()
                                            ->columnSpanFull(),
                                        Forms\Components\TagsInput::make('footer_payment_badges')
                                            ->label('Accepted Payment Brand Badges')
                                            ->placeholder('Type method and press Enter')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // Tab 5: Social Media
                        Forms\Components\Tabs\Tab::make('Col 4: Social Media')
                            ->icon('heroicon-o-share')
                            ->schema([
                                Forms\Components\Section::make('Social Media Channels')
                                    ->description('Direct social links displayed under the payments block in footer column 4')
                                    ->schema([
                                        Forms\Components\TextInput::make('footer_social_title')
                                            ->label('Section Title')
                                            ->required()
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('social_facebook')
                                            ->label('Facebook URL')
                                            ->url()
                                            ->placeholder('https://facebook.com/hscreations'),
                                        Forms\Components\TextInput::make('social_instagram')
                                            ->label('Instagram URL')
                                            ->url()
                                            ->placeholder('https://instagram.com/hscreations'),
                                        Forms\Components\TextInput::make('social_tiktok')
                                            ->label('TikTok URL')
                                            ->url()
                                            ->placeholder('https://tiktok.com/@hscreations'),
                                        Forms\Components\TextInput::make('social_linkedin')
                                            ->label('LinkedIn URL')
                                            ->url()
                                            ->placeholder('https://linkedin.com/company/hscreations'),
                                    ])->columns(2),
                            ]),

                        // Tab 6: Bottom Bar
                        Forms\Components\Tabs\Tab::make('Bottom Bar & Legal')
                            ->icon('heroicon-o-shield-check')
                            ->schema([
                                Forms\Components\Section::make('Copyright Statement')
                                    ->schema([
                                        Forms\Components\Textarea::make('copyright_text')
                                            ->label('Copyright Statement')
                                            ->rows(2)
                                            ->required()
                                            ->columnSpanFull(),
                                    ]),

                                Forms\Components\Section::make('Bottom Legal & Quick Links')
                                    ->description('Horizontal footer links displayed in the bottom bar next to the copyright')
                                    ->schema([
                                        Forms\Components\Repeater::make('footer_legal_links')
                                            ->label('Footer Legal Links')
                                            ->schema([
                                                Forms\Components\TextInput::make('label')
                                                    ->label('Link Label')
                                                    ->required(),
                                                Forms\Components\TextInput::make('url')
                                                    ->label('Target URL')
                                                    ->required(),
                                            ])
                                            ->columns(2)
                                            ->collapsible()
                                            ->reorderableWithButtons()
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
                ->label('Save Footer Content')
                ->submit('save')
                ->color('primary')
                ->icon('heroicon-o-check-circle'),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            Setting::set($key, $value, 'footer');
        }

        Notification::make()
            ->title('Footer content saved successfully')
            ->body('All footer columns, workshop addresses, operating hours, and links have been updated live.')
            ->success()
            ->send();
    }
}
