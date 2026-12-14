<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class IndustryCategorySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure categories exist in database
        $industries = [
            [
                'name' => 'Real Estate Signs',
                'slug' => 'real-estate-signs',
                'description' => 'Corflute for-sale signs, open house A-frames, photo boards, and solar-illuminated window displays for real estate agencies.',
                'meta_title' => 'Real Estate Signs Sydney | Corflute & Photo Boards | HS Creations',
                'meta_description' => 'Fast turnaround real estate signs, corflute signboards, and open house A-frames manufactured in St George & Sydney.',
                'sort_order' => 10,
            ],
            [
                'name' => 'Shop Signs',
                'slug' => 'shop-signs',
                'description' => 'Storefront fascia signs, 3D fabricated lettering, illuminated lightboxes, and vibrant window decals for retail shops.',
                'meta_title' => 'Retail Shop Signs & Storefront Displays Sydney | HS Creations',
                'meta_description' => 'Custom 3D lettering, lightbox fascia signs, and window graphics designed and installed across Sydney.',
                'sort_order' => 11,
            ],
            [
                'name' => 'Construction Signs',
                'slug' => 'construction-signs',
                'description' => 'Site safety signs, perimeter fence banner mesh, hazard notices, and builders corflute boards compliant with Australian standards.',
                'meta_title' => 'Construction Signs & Site Safety Banners Sydney | HS Creations',
                'meta_description' => 'Heavy-duty construction safety signage, printed fence mesh, and danger corflutes for builders across Sydney.',
                'sort_order' => 12,
            ],
            [
                'name' => 'Election Signs',
                'slug' => 'election-signs',
                'description' => 'High-volume corflute campaign signs, T-frame lawn signs, polling booth banners, and campaign promotional print.',
                'meta_title' => 'Election Signs & Campaign Corflutes Sydney | HS Creations',
                'meta_description' => 'Weatherproof UV-printed election corflutes and banners for Australian federal, state, and local council campaigns.',
                'sort_order' => 13,
            ],
            [
                'name' => 'Exhibition Displays',
                'slug' => 'exhibition-displays',
                'description' => 'Premium pull-up banners, fabric media backdrops, exhibition display counters, and modular trade show booths.',
                'meta_title' => 'Exhibition Displays & Trade Show Media Walls Sydney | HS Creations',
                'meta_description' => 'Portable trade show displays, pull-up banners, and stretch fabric media walls for ICC Sydney and exhibitions.',
                'sort_order' => 14,
            ],
            [
                'name' => 'Office Signs',
                'slug' => 'office-signs',
                'description' => 'Reception 3D logo plaques, frosted glass privacy film, meeting room door signs, and corporate directories.',
                'meta_title' => 'Corporate Office Signs & Reception Plaques Sydney | HS Creations',
                'meta_description' => 'Architectural office signage, frosted window film, and premium acrylic reception signs across Sydney.',
                'sort_order' => 15,
            ],
            [
                'name' => 'School Signs',
                'slug' => 'school-signs',
                'description' => 'Wayfinding directories, campus entry monuments, sports house banners, and school event displays.',
                'meta_title' => 'School Signs & Educational Campus Wayfinding Sydney | HS Creations',
                'meta_description' => 'Durable school signage, campus directional wayfinding, and sports house banners for educational institutions.',
                'sort_order' => 16,
            ],
            [
                'name' => 'Sports Clubs',
                'slug' => 'sports-clubs',
                'description' => 'Field perimeter sponsor boards, teardrop flags, club presentation media walls, and tournament signage.',
                'meta_title' => 'Sports Club Signs & Sponsor Banners Sydney | HS Creations',
                'meta_description' => 'Custom sports club banners, sponsor boards, and teardrop flags manufactured locally in St George.',
                'sort_order' => 17,
            ],
            [
                'name' => 'Tradespeople',
                'slug' => 'tradespeople-signage',
                'description' => 'Ute tray signage, vehicle magnets, job site corflutes, and reflective hi-vis vehicle markings for trade contractors.',
                'meta_title' => 'Tradespeople Vehicle Signs & Site Corflutes Sydney | HS Creations',
                'meta_description' => 'Durable ute and van graphics, magnetic signs, and site corflutes built tough for Sydney tradies.',
                'sort_order' => 18,
            ],
            [
                'name' => 'Warehouse Signs',
                'slug' => 'warehouse-signs',
                'description' => 'Aisle markers, anti-slip floor graphics, pallet racking labels, and loading dock safety signs.',
                'meta_title' => 'Industrial Warehouse Signs & Floor Graphics Sydney | HS Creations',
                'meta_description' => 'High-visibility warehouse signage, safety notices, and reflective markers for logistics and industrial facilities.',
                'sort_order' => 19,
            ],
            [
                'name' => 'Hospitality',
                'slug' => 'hospitality-signage',
                'description' => 'Cafe pavement A-frames, illuminated takeaway menus, custom window frosting, and acrylic table QR stands.',
                'meta_title' => 'Hospitality Signs & Cafe Pavement Displays Sydney | HS Creations',
                'meta_description' => 'Eye-catching restaurant signage, illuminated menu boards, and pavement A-frames for Sydney hospitality venues.',
                'sort_order' => 20,
            ],
            [
                'name' => 'Vehicles & Fleets',
                'slug' => 'vehicle-branding',
                'description' => 'Commercial van wraps, vehicle decals, one-way rear vision film, and corporate fleet vehicle branding.',
                'meta_title' => 'Commercial Vehicle Wraps & Fleet Signage Sydney | HS Creations',
                'meta_description' => 'High-impact vehicle graphics and full commercial vehicle wraps fitted in our Rockdale & Riverwood bays.',
                'sort_order' => 21,
            ],
        ];

        foreach ($industries as $data) {
            Category::firstOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }

        // 2. Seed Settings for the Industry Category Grid
        Setting::set('industry_section_enabled', true, 'industry', 'boolean');
        Setting::set('industry_section_title', 'Products By Category', 'industry', 'text');
        Setting::set('industry_section_subtitle', 'Browse our comprehensive commercial print and custom signage catalog', 'industry', 'text');
        Setting::set('industry_section_theme', 'light', 'industry', 'text'); // light, green, dark, brand

        $industryCards = [
            [
                'title' => 'Retail & Shops',
                'icon' => 'shop',
                'url' => '/products/shop-signs',
                'is_active' => true,
            ],
            [
                'title' => 'Corporate & Office',
                'icon' => 'office',
                'url' => '/products/office-signs',
                'is_active' => true,
            ],
            [
                'title' => 'Trades & Construction',
                'icon' => 'construction',
                'url' => '/products/construction-signs',
                'is_active' => true,
            ],
            [
                'title' => 'Real Estate',
                'icon' => 'real-estate',
                'url' => '/products/real-estate-signs',
                'is_active' => true,
            ],
            [
                'title' => 'Events & Expos',
                'icon' => 'exhibition',
                'url' => '/products/exhibition-displays',
                'is_active' => true,
            ],
            [
                'title' => 'Fleet & Transport',
                'icon' => 'vehicle',
                'url' => '/products/vehicle-branding',
                'is_active' => true,
            ],
            [
                'title' => 'Schools & Education',
                'icon' => 'school',
                'url' => '/products/school-signs',
                'is_active' => true,
            ],
            [
                'title' => 'Hospitality & Cafes',
                'icon' => 'hospitality',
                'url' => '/products/hospitality-signage',
                'is_active' => true,
            ],
        ];

        Setting::set('industry_cards', $industryCards, 'industry', 'json');
    }
}