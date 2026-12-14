<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Hero & Banners
            ['group' => 'banners', 'key' => 'announcement_enabled', 'value' => '1', 'type' => 'boolean'],
            ['group' => 'banners', 'key' => 'announcement_text', 'value' => '📍 Rockdale & Riverwood Workshops Open Mon-Sat | Free Factory Pickup | Fast Sydney Metro Delivery', 'type' => 'text'],
            ['group' => 'banners', 'key' => 'announcement_link', 'value' => '/locations', 'type' => 'text'],
            
            ['group' => 'hero', 'key' => 'hero_badge', 'value' => 'Two Sydney Workshops — Rockdale & Riverwood', 'type' => 'text'],
            ['group' => 'hero', 'key' => 'hero_heading', 'value' => 'Quality Printing & Custom Signage, Crafted Locally in Sydney.', 'type' => 'text'],
            ['group' => 'hero', 'key' => 'hero_subheading', 'value' => 'From 24-hour business cards and UV corflute site signs to 3D illuminated shopfront fascias and commercial vehicle wraps. Order online or visit our St George workshops.', 'type' => 'textarea'],
            ['group' => 'hero', 'key' => 'hero_cta_primary_label', 'value' => 'Explore Products & Pricing →', 'type' => 'text'],
            ['group' => 'hero', 'key' => 'hero_cta_primary_url', 'value' => '/products', 'type' => 'text'],
            ['group' => 'hero', 'key' => 'hero_cta_secondary_label', 'value' => 'Request Custom Sign Quote', 'type' => 'text'],
            ['group' => 'hero', 'key' => 'hero_cta_secondary_url', 'value' => '/quote', 'type' => 'text'],
            ['group' => 'hero', 'key' => 'hero_image', 'value' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1200&q=80', 'type' => 'image'],
            ['group' => 'hero', 'key' => 'hero_callout_title', 'value' => 'In-House Manufacturing', 'type' => 'text'],
            ['group' => 'hero', 'key' => 'hero_callout_subtitle', 'value' => 'Princes Hwy & Belmore Rd', 'type' => 'text'],
            ['group' => 'hero', 'key' => 'hero_callout_desc', 'value' => 'High-definition flatbed UV printing, digital cutting, CNC acrylic routing, and vehicle wrap bays.', 'type' => 'textarea'],

            ['group' => 'banners', 'key' => 'promo_banner_enabled', 'value' => '1', 'type' => 'boolean'],
            ['group' => 'banners', 'key' => 'promo_banner_badge', 'value' => 'Limited Time Sydney Tradie Special', 'type' => 'text'],
            ['group' => 'banners', 'key' => 'promo_banner_title', 'value' => 'Commercial Vehicle Decals + 5 High-Impact Corflute Site Signs Package', 'type' => 'text'],
            ['group' => 'banners', 'key' => 'promo_banner_desc', 'value' => 'Complete outdoor branding package for Sydney contractors & builders. Weather-resistant UV laminate.', 'type' => 'textarea'],
            ['group' => 'banners', 'key' => 'promo_banner_button_text', 'value' => 'Request Package Quote →', 'type' => 'text'],
            ['group' => 'banners', 'key' => 'promo_banner_button_url', 'value' => '/quote', 'type' => 'text'],

            // Locations & Contact
            ['group' => 'contact', 'key' => 'contact_phone_primary', 'value' => '(02) 8033 7339', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'contact_phone_secondary', 'value' => '(02) 9007 6009', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'contact_email', 'value' => 'info@hscreations.com.au', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'abn_number', 'value' => '45 628 912 345', 'type' => 'text'],

            ['group' => 'locations', 'key' => 'rockdale_address', 'value' => '438 Princes Highway, Rockdale NSW 2216', 'type' => 'text'],
            ['group' => 'locations', 'key' => 'rockdale_phone', 'value' => '(02) 8033 7339', 'type' => 'text'],
            ['group' => 'locations', 'key' => 'rockdale_hours', 'value' => 'Mon–Fri: 8:30 AM – 5:30 PM | Sat: 9:00 AM – 1:00 PM', 'type' => 'text'],
            ['group' => 'locations', 'key' => 'rockdale_map_url', 'value' => 'https://maps.google.com/?q=438+Princes+Highway+Rockdale+NSW+2216', 'type' => 'text'],
            ['group' => 'locations', 'key' => 'rockdale_description', 'value' => 'Serving Rockdale, Kogarah, Brighton-Le-Sands, Arncliffe, and St George. Customer parking and pickup counter on Princes Highway.', 'type' => 'textarea'],

            ['group' => 'locations', 'key' => 'riverwood_address', 'value' => '74A Belmore Road, Riverwood NSW 2210', 'type' => 'text'],
            ['group' => 'locations', 'key' => 'riverwood_phone', 'value' => '(02) 9007 6009', 'type' => 'text'],
            ['group' => 'locations', 'key' => 'riverwood_hours', 'value' => 'Mon–Fri: 8:30 AM – 5:30 PM | Sat: 9:00 AM – 1:00 PM', 'type' => 'text'],
            ['group' => 'locations', 'key' => 'riverwood_map_url', 'value' => 'https://maps.google.com/?q=74A+Belmore+Road+Riverwood+NSW+2210', 'type' => 'text'],
            ['group' => 'locations', 'key' => 'riverwood_description', 'value' => 'Serving Riverwood, Peakhurst, Padstow, Punchbowl, and Canterbury-Bankstown. Drive-in vehicle branding bay on Belmore Road.', 'type' => 'textarea'],

            // Footer & Branding
            ['group' => 'footer', 'key' => 'site_name', 'value' => 'HS Creations', 'type' => 'text'],
            ['group' => 'footer', 'key' => 'site_logo', 'value' => '/images/logo.png', 'type' => 'image'],
            ['group' => 'footer', 'key' => 'site_tagline', 'value' => 'Design • Print • Web • Sign', 'type' => 'text'],
            ['group' => 'footer', 'key' => 'footer_bio', 'value' => 'Commercial printing, retail shop signage, 3D lettering, and vehicle wraps crafted across our two Sydney production facilities in Rockdale and Riverwood.', 'type' => 'textarea'],
            ['group' => 'footer', 'key' => 'copyright_text', 'value' => '© ' . date('Y') . ' HS Creations. All rights reserved. ABN registered. Australian owned & operated.', 'type' => 'text'],
            ['group' => 'footer', 'key' => 'social_facebook', 'value' => 'https://www.facebook.com/hscreations1', 'type' => 'text'],
            ['group' => 'footer', 'key' => 'social_instagram', 'value' => 'https://www.instagram.com/hscreations_aus', 'type' => 'text'],
            ['group' => 'footer', 'key' => 'social_tiktok', 'value' => 'https://www.tiktok.com/@hscreations_aus', 'type' => 'text'],
            ['group' => 'footer', 'key' => 'social_linkedin', 'value' => 'https://www.linkedin.com/company/hs-creations-sydney', 'type' => 'text'],
            ['group' => 'footer', 'key' => 'payment_methods_text', 'value' => 'Prices include Australian GST (10%). Secure checkout via Stripe.', 'type' => 'text'],

            // Global SEO
            ['group' => 'seo', 'key' => 'seo_meta_title_template', 'value' => '{title} | HS Creations Sydney Print & Signage', 'type' => 'text'],
            ['group' => 'seo', 'key' => 'seo_default_title', 'value' => 'HS Creations | Printing & Signage Rockdale, Riverwood & Sydney', 'type' => 'text'],
            ['group' => 'seo', 'key' => 'seo_default_description', 'value' => 'Business cards, banners, stickers, shop signage and vehicle branding. Two Sydney locations in Rockdale and Riverwood. Fast turnaround, local St George service.', 'type' => 'textarea'],
            ['group' => 'seo', 'key' => 'seo_og_image', 'value' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1200&q=80', 'type' => 'image'],
            ['group' => 'seo', 'key' => 'seo_google_verification', 'value' => 'google-site-verification-hscreations-sydney-2026', 'type' => 'text'],
            ['group' => 'seo', 'key' => 'seo_price_range', 'value' => '$$', 'type' => 'text'],
            ['group' => 'seo', 'key' => 'seo_area_served', 'value' => 'Rockdale, Riverwood, Kogarah, Hurstville, Bexley, Peakhurst, Beverly Hills, St George, Sydney', 'type' => 'textarea'],

            // Analytics & Tracking
            ['group' => 'analytics', 'key' => 'analytics_ga4_id', 'value' => 'G-HSCREATIONS', 'type' => 'text'],
            ['group' => 'analytics', 'key' => 'analytics_gtm_id', 'value' => '', 'type' => 'text'],
            ['group' => 'analytics', 'key' => 'custom_head_scripts', 'value' => '<!-- HS Creations Custom Analytics Script Injection -->', 'type' => 'code'],
            ['group' => 'analytics', 'key' => 'custom_body_scripts', 'value' => '', 'type' => 'code'],

            // Robots & LLMs AI Search
            ['group' => 'robots', 'key' => 'robots_txt_custom', 'value' => "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /livewire\nDisallow: /checkout\nDisallow: /cart\n\n# AI Crawlers for Local & Conversational Search\nUser-agent: GPTBot\nAllow: /\n\nUser-agent: ClaudeBot\nAllow: /\n\nUser-agent: PerplexityBot\nAllow: /\n\nSitemap: https://hscreations.com.au/sitemap.xml", 'type' => 'code'],
            ['group' => 'robots', 'key' => 'llms_txt_custom', 'value' => "# HS Creations — Sydney Print & Signage AI Directory\n> In-house manufacturing in Rockdale (Princes Hwy) & Riverwood (Belmore Rd).\n\n## Core Services\n1. Commercial Business Cards & Flyers (350gsm - 450gsm)\n2. Outdoor Heavy-Duty Vinyl Banners & Metal A-Frames\n3. Corflute Construction, Trade & Real Estate Signs\n4. Custom Die-Cut Waterproof Vinyl Stickers & Product Labels\n5. 3D Fabricated Acrylic & LED Illuminated Shopfront Fascias\n6. Commercial Vehicle Wraps, Ute Trays & One-Way Window Vision\n\n## Locations & Direct Contact\n- Rockdale Facility: 438 Princes Hwy, Rockdale NSW 2216. Phone: 02 8033 7339.\n- Riverwood Facility: 74A Belmore Rd, Riverwood NSW 2210. Phone: 02 9007 6009.\n- Web: https://hscreations.com.au | Email: info@hscreations.com.au\n- Catalog: https://hscreations.com.au/products", 'type' => 'code'],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(
                ['key' => $s['key']],
                [
                    'group' => $s['group'],
                    'value' => $s['value'],
                    'type' => $s['type'],
                ]
            );
        }
    }
}
