<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use App\Models\Review;
use App\Models\BlogPost;
use App\Models\Page;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Site Settings
        $this->call(SettingSeeder::class);
        $this->call(IndustryCategorySeeder::class);

        // 0.1 Default Admin User
        User::firstOrCreate(
            ['email' => 'admin@hscreations.com.au'],
            [
                'name' => 'HS Admin',
                'password' => Hash::make('password'),
            ]
        );

        // 1. Categories
        $categoriesData = [
            [
                'name' => 'Business Cards & Flyers',
                'slug' => 'business-cards-flyers',
                'description' => 'Fast turnaround business cards, flyers, and stationery printed and finished in our Rockdale & Riverwood workshops.',
                'meta_title' => 'Business Card & Flyer Printing Sydney | HS Creations Rockdale & Riverwood',
                'meta_description' => 'Premium business cards, flyers, and stationery in Sydney. Fast local turnaround in Rockdale, Riverwood & St George. Order online or visit our workshop.',
                'image' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=800&q=80',
                'sort_order' => 1,
            ],
            [
                'name' => 'Banners, Posters & Stickers',
                'slug' => 'banners-posters-stickers',
                'description' => 'Pull-up banners, outdoor vinyl banners, custom die-cut stickers, and large format posters.',
                'meta_title' => 'Custom Banners, Posters & Stickers Sydney | Rockdale & Riverwood',
                'meta_description' => 'High-resolution pull-up banners, vinyl banners, corflute signs and waterproof stickers printed locally in Sydney with fast pickup.',
                'image' => 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?auto=format&fit=crop&w=800&q=80',
                'sort_order' => 2,
            ],
            [
                'name' => 'Shop Signage & Displays',
                'slug' => 'shop-signage',
                'description' => 'Fascia signs, 3D fabricated lettering, lightbox signs, window graphics, and internal directional signage.',
                'meta_title' => 'Shop Signage & Retail Displays Sydney | St George & Riverwood Signwriters',
                'meta_description' => 'Transform your storefront with professional signage in Rockdale, Riverwood, and Sydney. Custom design, manufacturing, and on-site installation.',
                'image' => 'https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=800&q=80',
                'sort_order' => 3,
            ],
            [
                'name' => 'Vehicle Branding & Graphics',
                'slug' => 'vehicle-branding',
                'description' => 'Turn your car, van, ute, or fleet into a mobile billboard with spot graphics, one-way vision, and partial wraps.',
                'meta_title' => 'Vehicle Signage & Car Wrapping Sydney | HS Creations St George',
                'meta_description' => 'Commercial vehicle wraps, ute tray signage, and magnetic signs fitted at our Rockdale or Riverwood workshops.',
                'image' => 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=800&q=80',
                'sort_order' => 4,
            ],
            [
                'name' => 'Custom Design & Branded Materials',
                'slug' => 'custom-design',
                'description' => 'Full graphic design service, logo creation, brand identity packages, and custom promotional items.',
                'meta_title' => 'Graphic Design & Branded Merchandise Sydney | HS Creations',
                'meta_description' => 'Professional graphic design and bespoke branded materials tailored for Sydney small businesses. Meet with our designers in Rockdale or Riverwood.',
                'image' => 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=800&q=80',
                'sort_order' => 5,
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $c) {
            $categories[$c['slug']] = Category::create($c);
        }

        // 2. Products & Variants

        // Product 1: Premium Matte Business Cards
        $p1 = Product::create([
            'category_id' => $categories['business-cards-flyers']->id,
            'name' => 'Premium Matte Business Cards (350gsm)',
            'slug' => 'premium-matte-business-cards-350gsm',
            'short_description' => 'Heavyweight 350gsm artboard with a smooth, velvety matte cello glaze. Printed double-sided in high definition.',
            'description' => 'Our 350gsm Premium Matte Business Cards are the gold standard for Sydney professionals. Printed right here in our St George workshops on FSC-certified artboard, both sides are laminated with a tactile, anti-glare matte cello finish that resists fingerprints and scuffs. Standard Australian dimensions (90 x 55mm) fit perfectly in wallets and card holders.',
            'base_price' => 49.00,
            'sku' => 'BC-MATTE-350',
            'is_custom_quote_only' => false,
            'meta_title' => 'Premium Matte Business Cards 350gsm | Fast Sydney Printing | HS Creations',
            'meta_description' => 'Order 350gsm matte laminated business cards online. Standard Australian 90x55mm size. Collect in Rockdale or Riverwood, or fast courier across Sydney.',
            'status' => 'published',
        ]);
        ProductImage::create([
            'product_id' => $p1->id,
            'path' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=800&q=80',
            'alt_text' => 'Premium Matte Business Cards 350gsm printed by HS Creations Sydney',
            'sort_order' => 1,
        ]);
        ProductVariant::create([
            'product_id' => $p1->id,
            'name' => '250 Cards - 90x55mm - Double Sided',
            'sku' => 'BC-350-250',
            'price' => 49.00,
            'attributes' => ['quantity' => '250', 'size' => '90x55mm', 'finish' => 'Matte Cello Double-Sided'],
        ]);
        ProductVariant::create([
            'product_id' => $p1->id,
            'name' => '500 Cards - 90x55mm - Double Sided',
            'sku' => 'BC-350-500',
            'price' => 69.00,
            'attributes' => ['quantity' => '500', 'size' => '90x55mm', 'finish' => 'Matte Cello Double-Sided'],
        ]);
        ProductVariant::create([
            'product_id' => $p1->id,
            'name' => '1000 Cards - 90x55mm - Double Sided',
            'sku' => 'BC-350-1000',
            'price' => 99.00,
            'attributes' => ['quantity' => '1000', 'size' => '90x55mm', 'finish' => 'Matte Cello Double-Sided'],
        ]);
        ProductVariant::create([
            'product_id' => $p1->id,
            'name' => '2000 Cards - 90x55mm - Double Sided',
            'sku' => 'BC-350-2000',
            'price' => 169.00,
            'attributes' => ['quantity' => '2000', 'size' => '90x55mm', 'finish' => 'Matte Cello Double-Sided'],
        ]);

        // Product 2: Heavy-Duty Corflute Signs
        $p2 = Product::create([
            'category_id' => $categories['banners-posters-stickers']->id,
            'name' => 'Heavy-Duty Corflute Signs (5mm Flute)',
            'slug' => 'heavy-duty-corflute-signs-5mm',
            'short_description' => 'Weatherproof 5mm flute board printed with UV-stabilized inks. Available with rust-proof brass eyelets.',
            'description' => 'Engineered for Sydney job sites, real estate marketing, council campaigns, and outdoor events. Unlike cheap 3mm corflute that bends in the wind, our 5mm thick ribbed polypropylene boards provide rigidity and weather resistance. Printed directly with UV-cured inks that will not run or fade in Australian weather.',
            'base_price' => 28.00,
            'sku' => 'SGN-CORF-5MM',
            'is_custom_quote_only' => false,
            'meta_title' => '5mm Corflute Signs Sydney | Construction & Real Estate Signs | HS Creations',
            'meta_description' => 'Durable 5mm corflute printing in Rockdale and Riverwood. 600x450mm and 900x600mm with eyelets. Fast turnaround for trades and builders across Sydney.',
            'status' => 'published',
        ]);
        ProductImage::create([
            'product_id' => $p2->id,
            'path' => 'https://images.unsplash.com/photo-1541888946425-d0fbb186c5f7?auto=format&fit=crop&w=800&q=80',
            'alt_text' => 'Corflute 5mm outdoor signs printed in Rockdale Sydney',
            'sort_order' => 1,
        ]);
        ProductVariant::create([
            'product_id' => $p2->id,
            'name' => '600 x 450mm - Single Sign (4 Eyelets)',
            'sku' => 'CF-6045-1',
            'price' => 28.00,
            'attributes' => ['size' => '600x450mm', 'pack' => '1 Pack', 'finishing' => '4 Corner Eyelets'],
        ]);
        ProductVariant::create([
            'product_id' => $p2->id,
            'name' => '600 x 450mm - Pack of 5 Signs',
            'sku' => 'CF-6045-5',
            'price' => 95.00,
            'attributes' => ['size' => '600x450mm', 'pack' => '5 Pack', 'finishing' => '4 Corner Eyelets'],
        ]);
        ProductVariant::create([
            'product_id' => $p2->id,
            'name' => '900 x 600mm - Single Sign (4 Eyelets)',
            'sku' => 'CF-9060-1',
            'price' => 42.00,
            'attributes' => ['size' => '900x600mm', 'pack' => '1 Pack', 'finishing' => '4 Corner Eyelets'],
        ]);
        ProductVariant::create([
            'product_id' => $p2->id,
            'name' => '900 x 600mm - Pack of 5 Signs',
            'sku' => 'CF-9060-5',
            'price' => 165.00,
            'attributes' => ['size' => '900x600mm', 'pack' => '5 Pack', 'finishing' => '4 Corner Eyelets'],
        ]);

        // Product 3: Pull-Up Retractable Banners
        $p3 = Product::create([
            'category_id' => $categories['banners-posters-stickers']->id,
            'name' => 'Pull-Up Retractable Banners (850 x 2000mm)',
            'slug' => 'pull-up-retractable-banners',
            'short_description' => 'Lightweight aluminium cassette with vibrant anti-curl satin film. Includes padded transport carry bag.',
            'description' => 'Instant brand presence for Sydney trade shows, retail showrooms, corporate conferences, and pop-up events. Our pull-up roll banners use high-grade anti-curl grey-back blockout film, ensuring your graphic stays flat and opaque without light shining through from behind. Assembles in under 30 seconds.',
            'base_price' => 129.00,
            'sku' => 'BAN-PULLUP-8520',
            'is_custom_quote_only' => false,
            'meta_title' => 'Pull Up Banners Sydney | Retractable Roll Up Banners | HS Creations',
            'meta_description' => 'Professional pull-up banners 850x2000mm printed in Sydney. Anti-curl satin graphic with padded carry bag. Collect in Rockdale or Riverwood.',
            'status' => 'published',
        ]);
        ProductImage::create([
            'product_id' => $p3->id,
            'path' => 'https://images.unsplash.com/photo-1542744094-3a31f272c490?auto=format&fit=crop&w=800&q=80',
            'alt_text' => 'Retractable pull up banner stand display for trade shows Sydney',
            'sort_order' => 1,
        ]);
        ProductVariant::create([
            'product_id' => $p3->id,
            'name' => 'Standard Silver Base (850 x 2000mm)',
            'sku' => 'PUB-STD-850',
            'price' => 129.00,
            'attributes' => ['size' => '850x2000mm', 'base' => 'Standard Silver Dual Feet', 'material' => 'Anti-curl Satin Blockout'],
        ]);
        ProductVariant::create([
            'product_id' => $p3->id,
            'name' => 'Premium Teardrop Chrome Base (850 x 2000mm)',
            'sku' => 'PUB-PREM-850',
            'price' => 169.00,
            'attributes' => ['size' => '850x2000mm', 'base' => 'Heavyweight Chrome Teardrop (Footless)', 'material' => 'Anti-curl Satin Blockout'],
        ]);
        ProductVariant::create([
            'product_id' => $p3->id,
            'name' => 'Double-Sided Retractable Banner (850 x 2000mm)',
            'sku' => 'PUB-DBL-850',
            'price' => 229.00,
            'attributes' => ['size' => '850x2000mm', 'base' => 'Double-Sided Cassette', 'material' => 'Dual Anti-curl Satin Graphics'],
        ]);

        // Product 4: Custom Die-Cut Vinyl Stickers
        $p4 = Product::create([
            'category_id' => $categories['banners-posters-stickers']->id,
            'name' => 'Custom Die-Cut Vinyl Stickers & Labels',
            'slug' => 'custom-die-cut-vinyl-stickers',
            'short_description' => 'Precision cut to any shape. 100% waterproof, UV-laminated outdoor vinyl that will not peel or fade.',
            'description' => 'Make your brand stick across Sydney. Ideal for product packaging, coffee cups, toolboxes, laptop stickers, and promotional giveaways. Printed on premium German monomeric vinyl with high-tack adhesive and your choice of protective gloss or satin-matte lamination.',
            'base_price' => 45.00,
            'sku' => 'STK-DIECUT',
            'is_custom_quote_only' => false,
            'meta_title' => 'Custom Die Cut Stickers Sydney | Waterproof Vinyl Labels | HS Creations',
            'meta_description' => 'Order custom vinyl stickers cut to any custom contour. UV resistant, waterproof, printed in Sydney. Fast pickup at Rockdale or Riverwood.',
            'status' => 'published',
        ]);
        ProductImage::create([
            'product_id' => $p4->id,
            'path' => 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?auto=format&fit=crop&w=800&q=80',
            'alt_text' => 'Custom die cut outdoor waterproof vinyl stickers Sydney',
            'sort_order' => 1,
        ]);
        ProductVariant::create([
            'product_id' => $p4->id,
            'name' => '50mm Custom Shape - Pack of 100',
            'sku' => 'STK-50-100',
            'price' => 45.00,
            'attributes' => ['size' => 'Up to 50mm', 'quantity' => '100', 'finish' => 'Gloss UV Laminate'],
        ]);
        ProductVariant::create([
            'product_id' => $p4->id,
            'name' => '75mm Custom Shape - Pack of 250',
            'sku' => 'STK-75-250',
            'price' => 95.00,
            'attributes' => ['size' => 'Up to 75mm', 'quantity' => '250', 'finish' => 'Gloss or Matte UV Laminate'],
        ]);
        ProductVariant::create([
            'product_id' => $p4->id,
            'name' => '100mm Custom Shape - Pack of 500',
            'sku' => 'STK-100-500',
            'price' => 160.00,
            'attributes' => ['size' => 'Up to 100mm', 'quantity' => '500', 'finish' => 'Gloss or Matte UV Laminate'],
        ]);

        // Product 5: A4 Gloss Marketing Flyers
        $p5 = Product::create([
            'category_id' => $categories['business-cards-flyers']->id,
            'name' => 'A4 Full Colour Marketing Flyers (150gsm Gloss)',
            'slug' => 'a4-marketing-flyers-150gsm-gloss',
            'short_description' => 'Double-sided vibrant print on silky 150gsm gloss artpaper. Perfect for letterbox drops and point of sale.',
            'description' => 'Crisp photography and rich saturation printed on commercial digital presses. Whether you are running a restaurant promotion in Hurstville, a trade service launch in Rockdale, or a corporate mailer in Kogarah, our flyers present your business with impeccable clarity.',
            'base_price' => 110.00,
            'sku' => 'FLY-A4-150',
            'is_custom_quote_only' => false,
            'meta_title' => 'A4 Flyer Printing Sydney | 150gsm Gloss Letterbox Flyers | HS Creations',
            'meta_description' => 'High impact A4 full colour flyers printed double sided. Fast turnaround in St George Sydney. Collect in Rockdale or Riverwood.',
            'status' => 'published',
        ]);
        ProductImage::create([
            'product_id' => $p5->id,
            'path' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=800&q=80',
            'alt_text' => 'A4 gloss marketing promotional flyers printed Sydney',
            'sort_order' => 1,
        ]);
        ProductVariant::create([
            'product_id' => $p5->id,
            'name' => '500 Flyers - A4 - Double Sided',
            'sku' => 'FLY-A4-500',
            'price' => 110.00,
            'attributes' => ['size' => 'A4 (210x297mm)', 'quantity' => '500', 'stock' => '150gsm Gloss Artpaper'],
        ]);
        ProductVariant::create([
            'product_id' => $p5->id,
            'name' => '1000 Flyers - A4 - Double Sided',
            'sku' => 'FLY-A4-1000',
            'price' => 145.00,
            'attributes' => ['size' => 'A4 (210x297mm)', 'quantity' => '1000', 'stock' => '150gsm Gloss Artpaper'],
        ]);
        ProductVariant::create([
            'product_id' => $p5->id,
            'name' => '2500 Flyers - A4 - Double Sided',
            'sku' => 'FLY-A4-2500',
            'price' => 235.00,
            'attributes' => ['size' => 'A4 (210x297mm)', 'quantity' => '2500', 'stock' => '150gsm Gloss Artpaper'],
        ]);

        // Product 6: Bespoke Shopfront Signage (Quote Only)
        $p6 = Product::create([
            'category_id' => $categories['shop-signage']->id,
            'name' => '3D Fabricated Illuminated Shopfront Signs & Lightboxes',
            'slug' => '3d-fabricated-illuminated-shopfront-signs',
            'short_description' => 'Custom 3D acrylic or aluminium letters with internal Samsung LED modules, aluminium composite fascias, and under-awning lightboxes.',
            'description' => 'Make your shopfront unmissable day and night. We custom fabricate 3D letters, halo-illuminated logos, edge-lit panels, and lightbox fascias for cafes, retail shops, medical clinics, and industrial units across Sydney. We handle everything from site measurements in St George to manufacturing in our Rockdale & Riverwood workshops, council DA submissions, and licensed installation.',
            'base_price' => 0.00,
            'sku' => 'SGN-BESPOKE-3D',
            'is_custom_quote_only' => true,
            'meta_title' => 'Shopfront Signage Sydney | 3D Illuminated Letters & Lightboxes | HS Creations',
            'meta_description' => 'Custom retail shopfront signage in Sydney. 3D fabricated lettering, under-awning signs, illuminated lightboxes. Measure, build, and install across St George.',
            'status' => 'published',
        ]);
        ProductImage::create([
            'product_id' => $p6->id,
            'path' => 'https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=800&q=80',
            'alt_text' => '3D illuminated acrylic storefront signage fabricated by HS Creations Sydney',
            'sort_order' => 1,
        ]);

        // Product 7: Commercial Vehicle Graphics & Wraps (Quote Only)
        $p7 = Product::create([
            'category_id' => $categories['vehicle-branding']->id,
            'name' => 'Commercial Vehicle Branding & Partial Wraps',
            'slug' => 'commercial-vehicle-branding-partial-wraps',
            'short_description' => 'Turn your work vehicle into your best salesperson with high-grade cast vinyl wraps, tailgate logos, and perforated one-way rear window vision.',
            'description' => 'We brand utes, vans, trailers, trucks, and company sales cars with precision-applied 3M / Avery Dennison premium vehicle cast films. Designed to withstand Sydney sun, stone chips, and automatic car washes. Installed in our temperature-controlled bays in Rockdale and Riverwood.',
            'base_price' => 0.00,
            'sku' => 'VEH-WRAP-BESPOKE',
            'is_custom_quote_only' => true,
            'meta_title' => 'Vehicle Signage Sydney | Car Ute Van Wraps Rockdale & Riverwood | HS Creations',
            'meta_description' => 'High quality vehicle signage and partial wraps in Sydney. Ute trays, van side panels, one-way window graphics. Fitted locally in St George.',
            'status' => 'published',
        ]);
        ProductImage::create([
            'product_id' => $p7->id,
            'path' => 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=800&q=80',
            'alt_text' => 'Commercial van vehicle signage wrap installed in Riverwood Sydney',
            'sort_order' => 1,
        ]);

        // Product 8: Window Frosting & Privacy Films (Quote Only)
        $p8 = Product::create([
            'category_id' => $categories['shop-signage']->id,
            'name' => 'Architectural Window Frosting & Privacy Decals',
            'slug' => 'architectural-window-frosting-privacy-decals',
            'short_description' => 'Dusted crystal etched frosted films for office meeting rooms, medical suites, street-level retail privacy, and safety manifestation bands.',
            'description' => 'Enhance office elegance and fulfill Australian building code (AS 1428) glass safety manifestation compliance. Precision computer-cut with corporate logos, geometric patterns, or full privacy block panels. Professional on-site bubble-free installation throughout St George and Greater Sydney.',
            'base_price' => 0.00,
            'sku' => 'SGN-FROSTING',
            'is_custom_quote_only' => true,
            'meta_title' => 'Window Frosting Sydney | Office Privacy Film & Manifestation | HS Creations',
            'meta_description' => 'Custom etched glass frosting and privacy window films in Sydney. Ideal for offices, medical clinics, and retail shopfronts in Rockdale & Riverwood.',
            'status' => 'published',
        ]);
        ProductImage::create([
            'product_id' => $p8->id,
            'path' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=800&q=80',
            'alt_text' => 'Architectural office glass window frosting installed Sydney',
            'sort_order' => 1,
        ]);

        // Product 9: Outdoor Heavy-Duty Vinyl Banners (510gsm)
        $p9 = Product::create([
            'category_id' => $categories['banners-posters-stickers']->id,
            'name' => 'Outdoor Heavy-Duty Vinyl Banners (510gsm Welded)',
            'slug' => 'outdoor-heavy-duty-vinyl-banners-510gsm',
            'short_description' => 'Tough 510gsm PVC banner fabric with heat-welded reinforced hems and rustproof nickel eyelets every 500mm.',
            'description' => 'Engineered to withstand high winds, intense Australian UV, and coastal Sydney rainstorms. Perfect for temporary storefront promotions, school sports events, construction fences, and market stalls. Printed with vibrant solvent outdoor inks that will not fade.',
            'base_price' => 79.00,
            'sku' => 'BAN-VINYL-510',
            'is_custom_quote_only' => false,
            'meta_title' => 'Outdoor Vinyl Banners Sydney | Heavy Duty 510gsm Banners | HS Creations',
            'meta_description' => 'Custom printed outdoor vinyl banners in Rockdale & Riverwood. Welded hems and eyelets included. Order online for fast Sydney dispatch.',
            'status' => 'published',
        ]);
        ProductImage::create([
            'product_id' => $p9->id,
            'path' => 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?auto=format&fit=crop&w=800&q=80',
            'alt_text' => 'Heavy duty outdoor vinyl banner with eyelets printed in Sydney',
            'sort_order' => 1,
        ]);
        ProductVariant::create([
            'product_id' => $p9->id,
            'name' => '2000 x 1000mm (2x1m) - Welded Hems & Eyelets',
            'sku' => 'VB-2X1',
            'price' => 79.00,
            'attributes' => ['size' => '2x1m (2000x1000mm)', 'material' => '510gsm Heavy PVC', 'finishing' => 'Ropes & Eyelets Every 500mm'],
        ]);
        ProductVariant::create([
            'product_id' => $p9->id,
            'name' => '3000 x 1000mm (3x1m) - Welded Hems & Eyelets',
            'sku' => 'VB-3X1',
            'price' => 119.00,
            'attributes' => ['size' => '3x1m (3000x1000mm)', 'material' => '510gsm Heavy PVC', 'finishing' => 'Ropes & Eyelets Every 500mm'],
        ]);
        ProductVariant::create([
            'product_id' => $p9->id,
            'name' => '4000 x 1000mm (4x1m) - Welded Hems & Eyelets',
            'sku' => 'VB-4X1',
            'price' => 159.00,
            'attributes' => ['size' => '4x1m (4000x1000mm)', 'material' => '510gsm Heavy PVC', 'finishing' => 'Ropes & Eyelets Every 500mm'],
        ]);

        // Product 10: Metal Face A-Frame Sandwich Board Sign
        $p10 = Product::create([
            'category_id' => $categories['shop-signage']->id,
            'name' => 'Metal Face A-Frame Sandwich Board Sign (600x900mm)',
            'slug' => 'metal-face-a-frame-sandwich-board-sign-600x900',
            'short_description' => 'Heavyweight black powder-coated steel frame with double-sided laminated graphics. Built for Sydney footpaths.',
            'description' => 'The definitive footpath marketing tool for Sydney cafes, retail shops, hair salons, and professional offices. Features a heavy-duty steel tubular frame that resists tipping over in the wind, a sturdy carry handle, and double-sided high-resolution vinyl graphics with protective UV overlaminate.',
            'base_price' => 165.00,
            'sku' => 'AF-METAL-6090',
            'is_custom_quote_only' => false,
            'meta_title' => 'Metal Face A-Frame Signs Sydney | 600x900mm Sandwich Boards | HS Creations',
            'meta_description' => 'Durable double-sided metal face A-frame signs in Sydney. 600x900mm footpath signs with protective UV laminate. Pick up in Rockdale or Riverwood.',
            'status' => 'published',
        ]);
        ProductImage::create([
            'product_id' => $p10->id,
            'path' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=800&q=80',
            'alt_text' => 'Metal Face A-Frame sign board outside Sydney cafe',
            'sort_order' => 1,
        ]);
        ProductVariant::create([
            'product_id' => $p10->id,
            'name' => 'Standard Metal Face A-Frame (600x900mm)',
            'sku' => 'AF-STD-6090',
            'price' => 165.00,
            'attributes' => ['size' => '600x900mm', 'sides' => 'Double Sided Printed', 'frame' => 'Black Powdercoated Steel'],
        ]);
        ProductVariant::create([
            'product_id' => $p10->id,
            'name' => 'Heavy-Duty with Wheels (600x900mm)',
            'sku' => 'AF-WHL-6090',
            'price' => 195.00,
            'attributes' => ['size' => '600x900mm', 'sides' => 'Double Sided Printed', 'frame' => 'Black Steel with Bottom Roll Wheels'],
        ]);

        // Product 11: Promotional Gloss Flyers & Menus
        $p11 = Product::create([
            'category_id' => $categories['business-cards-flyers']->id,
            'name' => 'Promotional Gloss Flyers & Menus (150gsm Artpaper)',
            'slug' => 'promotional-gloss-flyers-menus-150gsm',
            'short_description' => 'Crisp full-colour commercial offset & digital flyer printing. Available in DL, A5, and A4 sizes with optional folding.',
            'description' => 'From letterbox drops and takeaway menus to corporate product sheets. Printed on FSC-certified 150gsm gloss artpaper that brings out rich colours and razor-sharp typography. Fast turnaround across our St George production hubs.',
            'base_price' => 69.00,
            'sku' => 'FLY-GLOSS-150',
            'is_custom_quote_only' => false,
            'meta_title' => 'Flyer & Menu Printing Sydney | Fast A5, A4, DL Flyers | HS Creations',
            'meta_description' => 'Affordable full-colour flyer and brochure printing in Rockdale and Riverwood. High definition 150gsm gloss stock. Same-week Sydney delivery.',
            'status' => 'published',
        ]);
        ProductImage::create([
            'product_id' => $p11->id,
            'path' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=800&q=80',
            'alt_text' => 'Full colour gloss promotional flyers printed in Sydney',
            'sort_order' => 1,
        ]);
        ProductVariant::create([
            'product_id' => $p11->id,
            'name' => '500 DL Flyers (99x210mm) - Double Sided',
            'sku' => 'FL-DL-500',
            'price' => 69.00,
            'attributes' => ['size' => 'DL (99x210mm)', 'quantity' => '500', 'stock' => '150gsm Gloss Artpaper'],
        ]);
        ProductVariant::create([
            'product_id' => $p11->id,
            'name' => '1000 DL Flyers (99x210mm) - Double Sided',
            'sku' => 'FL-DL-1000',
            'price' => 99.00,
            'attributes' => ['size' => 'DL (99x210mm)', 'quantity' => '1000', 'stock' => '150gsm Gloss Artpaper'],
        ]);
        ProductVariant::create([
            'product_id' => $p11->id,
            'name' => '1000 A5 Flyers (148x210mm) - Double Sided',
            'sku' => 'FL-A5-1000',
            'price' => 145.00,
            'attributes' => ['size' => 'A5 (148x210mm)', 'quantity' => '1000', 'stock' => '150gsm Gloss Artpaper'],
        ]);

        // Product 12: Ultra-Slim Snap-Frame Illuminated LED Lightbox
        $p12 = Product::create([
            'category_id' => $categories['shop-signage']->id,
            'name' => 'Ultra-Slim Snap-Frame Illuminated LED Lightbox',
            'slug' => 'ultra-slim-snap-frame-illuminated-led-lightbox',
            'short_description' => 'Sleek 22mm anodised aluminium edge-lit frame with magnetic snap borders for instant poster changeovers.',
            'description' => 'Bright, energy-efficient edge-lit LED lightboxes for Sydney restaurants, real estate agencies, shopping centre kiosks, and corporate reception areas. Front-loading snap frame allows you to swap printed backlit film posters in seconds without tools.',
            'base_price' => 249.00,
            'sku' => 'SGN-LIGHTBOX-SLIM',
            'is_custom_quote_only' => false,
            'meta_title' => 'Slim LED Lightboxes Sydney | Snap Frame Illuminated Poster Signs | HS Creations',
            'meta_description' => 'Architectural slim LED lightboxes in A1 and A0 sizes. Front snap-frame for easy poster changes. Designed and built in Sydney by HS Creations.',
            'status' => 'published',
        ]);
        ProductImage::create([
            'product_id' => $p12->id,
            'path' => 'https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=800&q=80',
            'alt_text' => 'Ultra-slim illuminated LED snap frame lightbox menu sign Sydney',
            'sort_order' => 1,
        ]);
        ProductVariant::create([
            'product_id' => $p12->id,
            'name' => 'A1 Size (594 x 841mm) - Silver Anodised',
            'sku' => 'LB-A1-SILV',
            'price' => 249.00,
            'attributes' => ['size' => 'A1 (594x841mm)', 'illumination' => 'Edge-lit Samsung LED', 'frame' => 'Silver Anodised Aluminium 22mm'],
        ]);
        ProductVariant::create([
            'product_id' => $p12->id,
            'name' => 'A0 Size (841 x 1189mm) - Silver Anodised',
            'sku' => 'LB-A0-SILV',
            'price' => 389.00,
            'attributes' => ['size' => 'A0 (841x1189mm)', 'illumination' => 'Edge-lit Samsung LED', 'frame' => 'Silver Anodised Aluminium 28mm'],
        ]);

        // 3. Blog Posts (Targeted for AI Answer Engines + Local SEO)
        BlogPost::create([
            'title' => 'Business Card Size & Finish Guide (Australia)',
            'slug' => 'business-card-size-and-finish-guide-australia',
            'excerpt' => 'The standard Australian business card size is 90mm x 55mm. Learn the differences between 350gsm and 450gsm stocks, and matte vs gloss cello vs spot UV.',
            'body' => '<h2>What is the standard business card size in Australia?</h2>
<p>The standard business card size in Australia is <strong>90mm x 55mm</strong> (width x height), with a standard print artwork canvas size of 96mm x 61mm to incorporate a 3mm external bleed on all edges. While international cards (such as US standard 89 x 51mm or credit card size 85.6 x 53.98mm) exist, 90 x 55mm is universally expected by Australian professionals and fits all Australian business card holders and wallets.</p>

<h2>Choosing the right card weight: 350gsm vs 450gsm</h2>
<p>In Australian commercial printing, "gsm" stands for grams per square metre:</p>
<ul>
    <li><strong>350gsm Artboard:</strong> The reliable industry standard. Sturdy, cost-effective, and ideal for high-volume networking, trades, real estate agents, and service businesses.</li>
    <li><strong>450gsm Deluxe Board:</strong> A substantially heavier card with virtually zero bend. Recommended for luxury real estate, legal firms, medical specialists, and executive branding.</li>
</ul>

<h2>Matte Cello vs Gloss Cello vs Spot UV Glaze</h2>
<p>Lamination (known as cello-glazing in the print trade) seals the paper fibers and shields your cards from moisture and pocket wear:</p>
<ul>
    <li><strong>Matte Cello:</strong> Provides a soft, non-reflective, modern aesthetic. High tactile feel without glare. Easy to read under bright office lighting.</li>
    <li><strong>Gloss Cello:</strong> Deepens color saturation, makes photographs pop with high contrast, and delivers a shiny, high-energy finish.</li>
    <li><strong>Spot UV:</strong> A clear, raised high-gloss lacquer applied exclusively over your logo or key text elements against a matte background, creating a premium textural contrast.</li>
</ul>

<h2>Fast Local Pickup in Sydney</h2>
<p>Need business cards printed urgently? HS Creations operates full production lines at both our <strong>Rockdale (438 Princes Hwy)</strong> and <strong>Riverwood (74A Belmore Rd)</strong> facilities, offering standard 24–48 hour turnaround with express same-day dispatch available upon request.</p>',
            'cover_image' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1200&q=80',
            'meta_title' => 'Business Card Size & Finish Guide Australia | HS Creations Sydney',
            'meta_description' => 'What is standard business card size in Australia? Learn why 90x55mm is the benchmark, 350gsm vs 450gsm, and matte vs gloss cello coatings.',
            'published_at' => now()->subDays(10),
            'author' => 'HS Creations Print Team',
            'read_time' => '4 min read',
        ]);

        BlogPost::create([
            'title' => 'Corflute vs Foamex vs Aluminium Composite: Which Sign Material for Outdoor Use in Sydney?',
            'slug' => 'corflute-vs-foamex-vs-aluminium-composite-outdoor-signs-sydney',
            'excerpt' => 'Comparing Corflute (corrugated plastic), Foamex (PVC foam board), and ACM (Aluminium Composite Material) for Sydney weather, durability, and cost.',
            'body' => '<h2>Which sign material is best for outdoor use in Sydney?</h2>
<p>For permanent outdoor signage in Sydney, <strong>Aluminium Composite Material (ACM / Alupanel)</strong> is the superior choice, lasting 5 to 10+ years without warping under intense UV and coastal humidity. For temporary construction or event signage lasting under 12 months, <strong>5mm Corflute</strong> is the most cost-effective solution.</p>

<h2>Material Comparison: Corflute vs Foamex vs ACM</h2>
<table class="w-full text-left border-collapse border border-gray-200 my-4">
    <thead>
        <tr class="bg-gray-100">
            <th class="border p-2">Material</th>
            <th class="border p-2">Expected Outdoor Life</th>
            <th class="border p-2">Rigidity</th>
            <th class="border p-2">Best For</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="border p-2 font-semibold">Corflute (5mm)</td>
            <td class="border p-2">6 to 18 months</td>
            <td class="border p-2">Lightweight / flexible</td>
            <td class="border p-2">Building sites, real estate, directional signs</td>
        </tr>
        <tr>
            <td class="border p-2 font-semibold">Foamex (PVC 5mm-10mm)</td>
            <td class="border p-2">1 to 3 years</td>
            <td class="border p-2">Smooth / semi-rigid</td>
            <td class="border p-2">Under-awning signs, exhibitions, sheltered outdoor</td>
        </tr>
        <tr>
            <td class="border p-2 font-semibold">Aluminium Composite (3mm ACM)</td>
            <td class="border p-2">5 to 10+ years</td>
            <td class="border p-2">Ultra-rigid / flat</td>
            <td class="border p-2">Shopfront fascias, factory signs, roadside billboards</td>
        </tr>
    </tbody>
</table>

<h2>How Sydney Climate Affects Sign Lifespan</h2>
<p>Sydney experiences high ultraviolet solar radiation during summer coupled with coastal sea salt spray across the St George and Botany Bay corridor (Rockdale, Kogarah, Brighton-Le-Sands). Cheap PVC and unlaminated vinyl will crack and yellow within six months. At HS Creations, every outdoor sign is printed with outdoor solvent/UV inks and finished with polymeric UV cast over-laminates to guarantee color fastness.</p>',
            'cover_image' => 'https://images.unsplash.com/photo-1541888946425-d0fbb186c5f7?auto=format&fit=crop&w=1200&q=80',
            'meta_title' => 'Corflute vs Foamex vs Aluminium Composite Outdoor Signs Sydney',
            'meta_description' => 'Which sign material lasts longest in Sydney? Direct comparison between Corflute, Foamex, and Aluminium Composite (ACM) for durability and cost.',
            'published_at' => now()->subDays(6),
            'author' => 'HS Creations Signage Engineers',
            'read_time' => '5 min read',
        ]);

        BlogPost::create([
            'title' => 'How Much Does Shopfront Signage Cost in Sydney? (2026 Price Guide)',
            'slug' => 'how-much-does-shopfront-signage-cost-sydney-price-guide',
            'excerpt' => 'Average retail shopfront signage in Sydney ranges between $1,200 and $8,500+ depending on whether you choose flat ACM panels, 3D fabricated lettering, or illuminated LED lightboxes.',
            'body' => '<h2>How much does retail shopfront signage cost in Sydney?</h2>
<p>In 2026, a standard retail shopfront sign in Sydney typically costs between <strong>$1,200 and $3,500</strong> for a non-illuminated Aluminium Composite (ACM) fascia sign, and between <strong>$3,500 and $9,500+</strong> for custom 3D fabricated lettering with internal LED illumination, including professional installation.</p>

<h2>Detailed Shopfront Signage Pricing Breakdown</h2>
<ul>
    <li><strong>Aluminium Composite (ACM) Fascia Panels:</strong> $1,200 – $2,800. The standard for modern strip shops and commercial units across Rockdale, Hurstville, and Riverwood.</li>
    <li><strong>Under-Awning Double-Sided Lightboxes:</strong> $1,400 – $2,600. Essential for catching pedestrian foot traffic walking down high-traffic strips like Belmore Road or Princes Highway.</li>
    <li><strong>3D Fabricated Acrylic Letters:</strong> $2,200 – $4,800. Raised letters (30mm to 100mm return) creating dramatic architectural depth.</li>
    <li><strong>Halo-Lit or Face-Lit LED Channel Letters:</strong> $4,200 – $9,800+. High-impact night visibility using low-voltage weatherproof Samsung LED modules.</li>
    <li><strong>Window Graphics & One-Way Vision:</strong> $350 – $1,200. Cost-effective branding and sun-glare control.</li>
</ul>

<h2>Factors That Influence Your Signage Quote</h2>
<ol>
    <li><strong>Working at Heights:</strong> Signs requiring scissor lifts or boom lifts on busy roads (like Princes Hwy Rockdale) require traffic control permits and elevated work equipment.</li>
    <li><strong>Electrical Connection:</strong> Existing power points on your fascia will minimize electrician fees.</li>
    <li><strong>Local Council Regulations:</strong> Bayside Council (Rockdale) and Georges River Council (Riverwood/Hurstville) have specific heritage and illumination guidelines for shopfront signs.</li>
</ol>

<h2>Get an Exact Quote for Your Store</h2>
<p>HS Creations offers complimentary on-site measurement and visual mockup proposals for businesses throughout St George and Southern Sydney. Contact our team today on <strong>(02) 8033 7339</strong> or use our online custom quote builder.</p>',
            'cover_image' => 'https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=1200&q=80',
            'meta_title' => 'How Much Does Shopfront Signage Cost in Sydney? 2026 Price Guide',
            'meta_description' => 'Real 2026 pricing guide for Sydney shopfront signage, 3D illuminated letters, lightboxes, and ACM fascia signs in Rockdale, Riverwood and St George.',
            'published_at' => now()->subDays(2),
            'author' => 'HS Creations Estimation Team',
            'read_time' => '6 min read',
        ]);

        BlogPost::create([
            'title' => 'Sydney Signage Regulations & Council Approval Guide: Rockdale, Bayside & Georges River',
            'slug' => 'sydney-signage-regulations-council-approval-guide-bayside-georges-river',
            'excerpt' => 'Understanding exempt development under NSW SEPP, under-awning lightbox limits, and when you need a DA for commercial shopfront signage in St George Sydney.',
            'body' => '<h2>Do you need Council approval for commercial signage in Sydney?</h2>
<p>Under the NSW <em>State Environmental Planning Policy (Exempt and Complying Development Codes) 2008</em>, many standard business identification signs are classified as <strong>Exempt Development</strong> and do not require a formal Development Application (DA), provided they meet specific size, projection, and illumination constraints.</p>

<h2>Signs That Generally Do Not Require a Council DA (Exempt)</h2>
<ul>
    <li><strong>Fascia Signs:</strong> Mounted flat against the existing fascia board, not projecting above or beyond the perimeter of the fascia.</li>
    <li><strong>Under-Awning Signs:</strong> Limited to one sign per premises occupancy, minimum clearance of 2.6m above the footpath, and at least 600mm setback from the road kerb line.</li>
    <li><strong>Window Decals:</strong> Covering less than 20% of the glazed window area (or non-illuminated privacy frosting).</li>
    <li><strong>A-Frame Footpath Signs:</strong> Must maintain an unobstructed pedestrian path (typically 1.5m to 2.0m clear walkway) and comply with local council Footpath Dining & Trading Policies.</li>
</ul>

<h2>Specific Council Guidelines: Bayside vs Georges River</h2>
<p>In <strong>Bayside Council</strong> (Rockdale, Kogarah, Mascot, Botany), heritage conservation areas on Princes Highway and King Street require non-garish color palettes and prohibit strobe or flashing LED displays.</p>
<p>In <strong>Georges River Council</strong> (Riverwood, Hurstville, Mortdale), illuminated under-awning signs must automatically dim or turn off between 11:00 PM and 6:00 AM to minimize light spill into adjacent residential apartment zones.</p>

<h2>How HS Creations Helps You Stay Compliant</h2>
<p>Our project management team prepares architectural elevation drawings and coordinates with local council compliance officers so your business signage is legally compliant from day one.</p>',
            'cover_image' => 'https://images.unsplash.com/photo-1541888946425-d0fbb186c5f7?auto=format&fit=crop&w=1200&q=80',
            'meta_title' => 'Sydney Signage Regulations & Council Approval Guide | HS Creations',
            'meta_description' => 'Comprehensive guide to commercial signage rules in Bayside and Georges River Councils. Exempt development criteria for shopfronts and lightboxes.',
            'published_at' => now()->subDay(),
            'author' => 'HS Creations Compliance Team',
            'read_time' => '5 min read',
        ]);

        // 4. Authentic Local Reviews
        $reviews = [
            [
                'product_id' => $p1->id,
                'customer_name' => 'Marcus L.',
                'suburb' => 'Rockdale NSW',
                'rating' => 5,
                'body' => 'Needed 1000 matte business cards printed within 24 hours for a networking conference in Sydney CBD. The team at Rockdale had them finished and boxed before lunch. Impeccable print quality and feel.',
                'source' => 'google',
            ],
            [
                'product_id' => $p2->id,
                'customer_name' => 'David T. (ProBuild Group)',
                'suburb' => 'Riverwood NSW',
                'rating' => 5,
                'body' => 'We order all our site safety signs and builder corflutes from HS Creations Riverwood. Solid 5mm boards that actually hold up through rain and wind on our Kogarah construction site. Great local supplier.',
                'source' => 'google',
            ],
            [
                'product_id' => $p3->id,
                'customer_name' => 'Samantha K.',
                'suburb' => 'Hurstville NSW',
                'rating' => 5,
                'body' => 'Ordered two pull-up banners for an expo at ICC Sydney. The anti-curl finish is real — they stood perfectly straight and the colours matched our brand hex codes exactly. Will definitely reorder.',
                'source' => 'google',
            ],
            [
                'product_id' => $p6->id,
                'customer_name' => 'Elias B. (Cafe & Bakery)',
                'suburb' => 'Kogarah NSW',
                'rating' => 5,
                'body' => 'HS Creations built and installed our new 3D illuminated shopfront sign and under-awning lightbox. The team handled the measurement, design mockup, and installation seamlessly. Our shopfront looks incredible at night.',
                'source' => 'google',
            ],
            [
                'product_id' => $p7->id,
                'customer_name' => 'Andrew N.',
                'suburb' => 'Bexley NSW',
                'rating' => 5,
                'body' => 'Had our two electrical trade vans signed with spot graphics and one-way rear window vision. Dropped them off in Riverwood and picked them up that afternoon. Clean installation with zero bubbles.',
                'source' => 'google',
            ],
            [
                'product_id' => $p9->id,
                'customer_name' => 'Chloe H.',
                'suburb' => 'Padstow NSW',
                'rating' => 5,
                'body' => 'Ordered a 4x1m heavy-duty vinyl banner for our sports club registration day. Eyelets every half metre made hanging on the chainwire fence so easy. Survived heavy rain without any fading.',
                'source' => 'google',
            ],
            [
                'product_id' => $p10->id,
                'customer_name' => 'Nathan R.',
                'suburb' => 'Mascot NSW',
                'rating' => 5,
                'body' => 'The metal face A-frame sign is super sturdy and doesn’t get blown over like our old plastic sandwich board. The double-sided print is vibrant and easy to wipe clean after rainy days.',
                'source' => 'google',
            ],
            [
                'product_id' => $p4->id,
                'customer_name' => 'Fatima K. (Organic Skincare)',
                'suburb' => 'Marrickville NSW',
                'rating' => 5,
                'body' => 'Our custom die-cut product labels came out breathtaking. Crisp metallic details and 100% waterproof on our cosmetic bottles. Incredible turnaround from the Rockdale branch.',
                'source' => 'google',
            ],
        ];

        foreach ($reviews as $rev) {
            Review::create($rev);
        }
    }
}
