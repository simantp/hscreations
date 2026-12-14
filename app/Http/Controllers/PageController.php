<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BlogPost;
use App\Models\Order;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function locations()
    {
        return view('pages.locations');
    }

    public function services()
    {
        return view('pages.services');
    }

    public function serviceDetail(string $slug)
    {
        $services = [
            'business-cards-flyers' => [
                'title' => 'Business Cards, Flyers & Corporate Stationery',
                'subtitle' => 'High-precision commercial digital printing on 350gsm–450gsm premium Australian stocks.',
                'meta_title' => 'Business Card & Flyer Printing Sydney | HS Creations Rockdale & Riverwood',
                'meta_description' => 'Standard Australian 90x55mm business cards, velvet matte cello, spot UV, and full-colour marketing flyers printed in Sydney with fast pickup.',
                'direct_question' => 'How quickly can I get business cards printed in Sydney?',
                'direct_answer' => 'HS Creations prints business cards directly in our Rockdale and Riverwood workshops with standard 24-to-48-hour turnaround, and same-day express service available upon request. Orders can be collected free from our factory counters or couriered across Sydney.',
                'body_html' => '<p>Whether you need 250 premium business cards for a sudden trade exhibition or 10,000 letterbox marketing flyers for a St George property campaign, we run high-capacity commercial digital presses calibrated to ISO color standards.</p>
                <h3>Available Finishes & Stocks:</h3>
                <ul>
                    <li><strong>350gsm Standard Artboard:</strong> Crisp, professional, and economical.</li>
                    <li><strong>450gsm Heavyweight Deluxe:</strong> Uncompromising rigidity for executive branding.</li>
                    <li><strong>Velvet Soft-Touch Cello:</strong> Anti-glare luxury matte film that repels scratches.</li>
                    <li><strong>Raised Spot UV Glaze:</strong> High-gloss dimensional lacquer over logos and key titles.</li>
                </ul>',
            ],
            'banners-posters-stickers' => [
                'title' => 'Wide-Format Banners, Corflute Signs & Stickers',
                'subtitle' => 'Weatherproof UV-cured outdoor signage, retractable roll banners, and waterproof vinyl stickers.',
                'meta_title' => 'Corflute Signs, Pull-Up Banners & Stickers Sydney | HS Creations',
                'meta_description' => 'Heavy-duty 5mm corflute boards, roll-up banner stands, and outdoor waterproof vinyl die-cut stickers printed in Sydney.',
                'direct_question' => 'What is the most durable temporary outdoor sign material for Sydney weather?',
                'direct_answer' => 'Heavy-duty 5mm fluted polypropylene (Corflute) printed with UV-stabilized inks is the most durable, cost-effective outdoor temporary signage material in Sydney, resisting rain, coastal humidity, and solar UV radiation for 6 to 18 months.',
                'body_html' => '<p>We manufacture banners and signs for construction builders, real estate agencies, event promoters, and retail outlets throughout St George and Southern Sydney.</p>
                <h3>Our Wide-Format Products:</h3>
                <ul>
                    <li><strong>5mm Corflute Signs:</strong> High rigidity flute board with brass eyelets for fence mounting.</li>
                    <li><strong>Pull-Up Roll Banners:</strong> 850x2000mm anti-curl satin film in silver or teardrop bases.</li>
                    <li><strong>Outdoor Vinyl Stickers:</strong> Contour cut to any shape, waterproof with UV lamination.</li>
                    <li><strong>Mesh Banners:</strong> Wind-permeable vinyl mesh for construction site fencing.</li>
                </ul>',
            ],
            'shop-signage' => [
                'title' => 'Shopfront Signage, 3D Letters & Lightboxes',
                'subtitle' => 'Custom architectural shopfront fascias, illuminated LED channel letters, and retail displays.',
                'meta_title' => 'Shopfront Signage Sydney | 3D Letters & Lightboxes | HS Creations',
                'meta_description' => 'Custom storefront signage in Rockdale, Riverwood and Sydney. 3D acrylic lettering, illuminated lightboxes, and council-compliant installation.',
                'direct_question' => 'How much does shopfront signage cost in Sydney?',
                'direct_answer' => 'In Sydney, a standard non-illuminated Aluminium Composite (ACM) shopfront fascia sign typically costs between $1,200 and $3,500, while custom 3D fabricated lettering with internal LED illumination ranges between $3,500 and $9,500+ depending on height and installation access.',
                'body_html' => '<p>A well-crafted shopfront sign generates thousands of impressions daily. We handle complete commercial shopfront transformations from initial site survey to council application drawings, precision CNC fabrication, and licensed elevated installation.</p>
                <h3>Signage Capabilities:</h3>
                <ul>
                    <li><strong>3D Fabricated Letters:</strong> Precision acrylic returns with Samsung low-voltage LED modules.</li>
                    <li><strong>ACM Fascias:</strong> 3mm Aluminium Composite panels folded into seamless architectural trays.</li>
                    <li><strong>Under-Awning Lightboxes:</strong> Double-sided illuminated signs visible to street foot traffic.</li>
                    <li><strong>Window Frosting:</strong> AS 1428 code-compliant privacy etched manifestation.</li>
                </ul>',
            ],
            'vehicle-branding' => [
                'title' => 'Commercial Vehicle Branding & Fleet Graphics',
                'subtitle' => 'Turn your work car, ute, or van into a high-impact mobile advertisement across Sydney roads.',
                'meta_title' => 'Vehicle Signage Sydney | Ute & Van Wraps Rockdale & Riverwood',
                'meta_description' => 'Commercial vehicle wraps, ute tray signage, and perforated one-way window vision installed in our Riverwood & Rockdale indoor bays.',
                'direct_question' => 'How long does commercial vehicle signage last in Sydney?',
                'direct_answer' => 'When installed using premium cast vinyl (such as 3M or Avery Dennison) and finished with a matched UV over-laminate, commercial vehicle signage in Sydney typically lasts between 5 and 7 years without peeling, cracking, or color fade.',
                'body_html' => '<p>Every kilometre you drive across Sydney is a free marketing opportunity. We apply graphics in our dedicated indoor vehicle bays at Riverwood and Rockdale, preventing dust contamination and ensuring bubble-free adhesion.</p>
                <h3>Vehicle Services:</h3>
                <ul>
                    <li><strong>One-Way Rear Window Vision:</strong> Perforated micro-dot film visible outside, transparent inside.</li>
                    <li><strong>Spot Decals & Logos:</strong> High-impact door, bonnet, and tailgate branding.</li>
                    <li><strong>Partial & Full Wraps:</strong> Full colour digitally printed cast films with matching UV laminate.</li>
                    <li><strong>Magnetic Car Signs:</strong> Removable heavy-duty magnets for shared private/work vehicles.</li>
                </ul>',
            ],
            'custom-design' => [
                'title' => 'Graphic Design, Brand Identity & Artwork Prep',
                'subtitle' => 'Professional visual identity packages, logo creation, vector redraws, and pre-press file setup.',
                'meta_title' => 'Graphic Design Services Sydney | Brand Identity & Print Design | HS Creations',
                'meta_description' => 'In-house graphic design in Rockdale and Riverwood. Logo design, marketing collateral, and pre-press file preparation for Sydney businesses.',
                'direct_question' => 'What file format is best for commercial printing and signage?',
                'direct_answer' => 'The best file format for commercial printing in Australia is a vector PDF (PDF/X-1a or PDF/X-4) with all fonts converted to curves/outlines, colors set to CMYK, images at 300 DPI resolution, and a minimum 3mm external bleed on all perimeter edges.',
                'body_html' => '<p>Do not let poor resolution or RGB color shifts compromise your brand. Our in-house designers review your existing files, redraw low-res logos into sharp infinite vectors, and format artwork to exact machine tolerances.</p>
                <h3>Design Services:</h3>
                <ul>
                    <li><strong>Logo Design & Vector Redraw:</strong> Convert blurry JPEGs to crisp vector EPS/PDFs.</li>
                    <li><strong>Brand Identity Packages:</strong> Colour formulas, font pairings, and stationery kits.</li>
                    <li><strong>Signage Elevation Mockups:</strong> Photorealistic mockups showing exactly how your sign will look on your building.</li>
                </ul>',
            ],
        ];

        if (!isset($services[$slug])) {
            abort(404);
        }

        $service = $services[$slug];
        return view('pages.service-detail', compact('service'));
    }

    public function portfolio()
    {
        return view('pages.portfolio');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function blogIndex()
    {
        $posts = BlogPost::published()->orderBy('published_at', 'desc')->get();
        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug)
    {
        $post = BlogPost::published()->where('slug', $slug)->firstOrFail();
        return view('blog.show', compact('post'));
    }

    public function accountOrders(Request $request)
    {
        $order = null;
        if ($request->filled('order_number') && $request->filled('email')) {
            $order = Order::with('items')
                ->where('order_number', trim($request->order_number))
                ->where('customer_email', trim($request->email))
                ->first();
        }

        return view('pages.account-orders', compact('order'));
    }
}
