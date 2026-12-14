<?php

namespace Database\Seeders;

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\QuoteRequest;
use App\Models\ProductVariant;
use Carbon\Carbon;

class DemoActivitySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Recent Commercial Orders
        $ordersData = [
            [
                'order_number' => 'HSC-2026-1092',
                'customer_name' => 'Marcus Vance (Vance Plumbing St George)',
                'customer_email' => 'marcus@vanceplumbing.com.au',
                'customer_phone' => '0412 998 123',
                'status' => 'in_production',
                'subtotal' => 380.00,
                'gst' => 38.00,
                'shipping_amount' => 0.00,
                'total' => 418.00,
                'delivery_method' => 'Rockdale Workshop Pickup',
                'payment_status' => 'paid_stripe_test',
                'customer_notes' => 'Need ready for trade van pickup Friday morning at Rockdale counter.',
                'created_at' => Carbon::now()->subHours(4),
                'items' => [
                    ['name' => 'Corflute Site Signs (5mm)', 'variant' => '900x600mm / Pack of 10', 'qty' => 1, 'price' => 260.00],
                    ['name' => 'Premium Matt Cello Cards', 'variant' => '450gsm Velvet / 500 pack', 'qty' => 1, 'price' => 120.00],
                ],
            ],
            [
                'order_number' => 'HSC-2026-1089',
                'customer_name' => 'Elena Rostova (Luxe Dental Clinic)',
                'customer_email' => 'elena@luxedental.com.au',
                'customer_phone' => '0423 445 678',
                'status' => 'ready_for_pickup',
                'subtotal' => 540.00,
                'gst' => 54.00,
                'shipping_amount' => 0.00,
                'total' => 594.00,
                'delivery_method' => 'Riverwood Workshop Pickup',
                'payment_status' => 'paid_stripe_test',
                'customer_notes' => 'Spot UV business cards for 3 practitioners + reception window decal.',
                'created_at' => Carbon::now()->subDay(),
                'items' => [
                    ['name' => 'Premium Matt Cello Cards', 'variant' => '450gsm Spot UV / 1000 pack', 'qty' => 3, 'price' => 180.00],
                ],
            ],
            [
                'order_number' => 'HSC-2026-1085',
                'customer_name' => 'Tariq Al-Mansoor (Sydney Kebabs & Grills)',
                'customer_email' => 'tariq@sydneykebabs.com.au',
                'customer_phone' => '0434 776 890',
                'status' => 'completed',
                'subtotal' => 780.00,
                'gst' => 78.00,
                'shipping_amount' => 25.00,
                'total' => 883.00,
                'delivery_method' => 'Sydney Metro Courier',
                'payment_status' => 'paid_stripe_test',
                'customer_notes' => 'Heavy-duty promotional vinyl banner + 2 outdoor A-Frames.',
                'created_at' => Carbon::now()->subDays(2),
                'items' => [
                    ['name' => 'Heavy-Duty Vinyl Banner (510gsm)', 'variant' => '4000x1000mm / Welded Hems & Eyelets', 'qty' => 1, 'price' => 340.00],
                    ['name' => 'Metal Face A-Frame Sandwich Board', 'variant' => '600x900mm Double Sided Laminated', 'qty' => 2, 'price' => 220.00],
                ],
            ],
            [
                'order_number' => 'HSC-2026-1081',
                'customer_name' => 'Jason Miller (Kogarah Fitness Club)',
                'customer_email' => 'jason@kogarahfitness.com.au',
                'customer_phone' => '0411 223 344',
                'status' => 'completed',
                'subtotal' => 450.00,
                'gst' => 45.00,
                'shipping_amount' => 0.00,
                'total' => 495.00,
                'delivery_method' => 'Rockdale Workshop Pickup',
                'payment_status' => 'paid_stripe_test',
                'customer_notes' => 'Promotional flyer bundles for local letterbox drop.',
                'created_at' => Carbon::now()->subDays(4),
                'items' => [
                    ['name' => 'Promotional Flyers & Brochures', 'variant' => 'A5 Full Colour / 5000 pack', 'qty' => 1, 'price' => 450.00],
                ],
            ],
            [
                'order_number' => 'HSC-2026-1077',
                'customer_name' => 'Sarah Jennings (Boutique Cafe Hurstville)',
                'customer_email' => 'sarah@boutiquecafe.com.au',
                'customer_phone' => '0450 112 334',
                'status' => 'completed',
                'subtotal' => 320.00,
                'gst' => 32.00,
                'shipping_amount' => 0.00,
                'total' => 352.00,
                'delivery_method' => 'Riverwood Workshop Pickup',
                'payment_status' => 'paid_cash',
                'customer_notes' => 'Custom coffee cup die-cut waterproof stickers.',
                'created_at' => Carbon::now()->subDays(6),
                'items' => [
                    ['name' => 'Custom Die-Cut Vinyl Stickers', 'variant' => '60mm Circle / 2000 pack Waterproof', 'qty' => 1, 'price' => 320.00],
                ],
            ],
            [
                'order_number' => 'HSC-2026-1072',
                'customer_name' => 'George Papas (Bexley Auto Electrics)',
                'customer_email' => 'george@bexleyauto.com.au',
                'customer_phone' => '0408 334 556',
                'status' => 'pending',
                'subtotal' => 290.00,
                'gst' => 29.00,
                'shipping_amount' => 0.00,
                'total' => 319.00,
                'delivery_method' => 'Rockdale Workshop Pickup',
                'payment_status' => 'pending',
                'customer_notes' => 'Awaiting artwork file confirmation for fleet magnetic signs.',
                'created_at' => Carbon::now()->subHours(2),
                'items' => [
                    ['name' => 'Vehicle Magnetics', 'variant' => '600x300mm Heavy-Duty Pair', 'qty' => 1, 'price' => 290.00],
                ],
            ],
        ];

        foreach ($ordersData as $oData) {
            $items = $oData['items'];
            unset($oData['items']);

            $order = Order::updateOrCreate(
                ['order_number' => $oData['order_number']],
                $oData
            );

            foreach ($items as $item) {
                OrderItem::firstOrCreate(
                    [
                        'order_id' => $order->id,
                        'product_name' => $item['name'],
                        'variant_name' => $item['variant'],
                    ],
                    [
                        'quantity' => $item['qty'],
                        'unit_price' => $item['price'],
                        'options_summary' => 'Direct Factory Production',
                    ]
                );
            }
        }

        // 2. Seed Custom Signage & Branding Quote Requests
        $quotesData = [
            [
                'customer_name' => 'Anthony Maroun (St George Medical Centre)',
                'email' => 'anthony@stgeorgemedical.com.au',
                'phone' => '0418 772 119',
                'service_type' => 'Shopfront Signage & LED Lightbox',
                'description' => 'Need illuminated 3D fabricated channel letters for our main medical centre façade on Princes Hwy Rockdale. Approx 6m width, warm white 4000K internal LEDs.',
                'dimensions' => '6.0m x 0.9m fascia panel',
                'preferred_location' => 'Rockdale Workshop',
                'status' => 'new',
                'created_at' => Carbon::now()->subHours(3),
            ],
            [
                'customer_name' => 'Damian Brooks (Brooks Electrical & Solar)',
                'email' => 'damian@brookselectrical.com.au',
                'phone' => '0421 990 443',
                'service_type' => 'Vehicle Wraps & Trade Fleet',
                'description' => 'Full side and rear branding for 3 Toyota Hilux dual-cab utes. High-vis safety chevron rear stripes and matte black company logo livery.',
                'dimensions' => '3x Toyota Hilux 2024 Utes',
                'preferred_location' => 'Riverwood Workshop',
                'status' => 'new',
                'created_at' => Carbon::now()->subHours(8),
            ],
            [
                'customer_name' => 'Natasha Lin (Zenith Architectural Interiors)',
                'email' => 'natasha@zenithinteriors.com.au',
                'phone' => '0433 118 774',
                'service_type' => 'Office Window Frosting & Safety Manifestation',
                'description' => 'Dusted crystal privacy frosting manifestation with laser-cut geometric pattern across 14 boardroom glass partitions in Hurstville commercial office.',
                'dimensions' => '14 glass panels (each 2100x1200mm)',
                'preferred_location' => 'Rockdale Workshop',
                'status' => 'reviewing',
                'created_at' => Carbon::now()->subDay(),
            ],
            [
                'customer_name' => 'Brad Henderson (Southern Cross Construction)',
                'email' => 'brad@southerncrossconst.com.au',
                'phone' => '0405 667 889',
                'service_type' => 'Corflute Construction Signs',
                'description' => 'Large run of UV flute site safety signage: 50x builder site signs, 20x danger hard-hat signs, and 4x mesh banner rolls (50m x 1.8m).',
                'dimensions' => '50 corflutes + 4 banner mesh rolls',
                'preferred_location' => 'Riverwood Workshop',
                'status' => 'quoted',
                'created_at' => Carbon::now()->subDays(3),
            ],
            [
                'customer_name' => 'Chloe D’Souza (Bespoke Florals & Events)',
                'email' => 'chloe@bespokeflorals.com.au',
                'phone' => '0414 556 221',
                'service_type' => 'Custom Design & Merchandise',
                'description' => 'Luxury foil stamped gold packaging boxes, embossed swing tags, and 500 holographic die-cut circular stickers.',
                'dimensions' => 'Custom packaging run',
                'preferred_location' => 'Rockdale Workshop',
                'status' => 'won',
                'created_at' => Carbon::now()->subDays(5),
            ],
        ];

        foreach ($quotesData as $qData) {
            QuoteRequest::updateOrCreate(
                ['email' => $qData['email'], 'customer_name' => $qData['customer_name']],
                $qData
            );
        }
    }
}
