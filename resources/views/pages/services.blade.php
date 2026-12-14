<x-layouts.app 
    :metaTitle="setting('services_meta_title', 'Print & Signage Services Sydney | Rockdale & Riverwood | HS Creations')"
    :metaDescription="setting('services_meta_description', 'Explore HS Creations five core service pillars: Business Cards & Flyers, Banners & Posters, Shopfront Signage, Vehicle Branding, and Custom Design. Sydney workshops.')">

    <!-- Header -->
    <div class="bg-slate-50 text-slate-900 py-14 px-4 sm:px-6 lg:px-8 border-b border-slate-200">
        <div class="max-w-7xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-3 py-1 rounded-full border border-brand-200">
                {{ setting('services_badge', 'End-to-End Production & Installation') }}
            </span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-slate-900 mt-4 mb-3">
                {{ setting('services_title', 'Commercial Print & Signage Services') }}
            </h1>
            <p class="text-sm sm:text-base text-slate-600 max-w-3xl leading-relaxed">
                {{ setting('services_subtitle', 'From everyday promotional stationery to bespoke 3D illuminated storefronts and fleet graphics, our certified trades team delivers precision manufacturing across Sydney.') }}
            </p>
        </div>
    </div>

    <!-- Services Detailed Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="space-y-12">
            
            @php
                $pillars = setting('service_pillars', [
                    [
                        'slug' => 'business-cards-flyers',
                        'title' => 'Business Cards, Flyers & Corporate Stationery',
                        'badge' => 'High-Speed Commercial Digital Print',
                        'desc' => 'Your corporate stationery is often the first physical touchpoint with your clients. We print on heavy-duty 350gsm–450gsm FSC certified boards with luxury matte cello, high gloss, or tactile spot UV varnishes. All trimmed with precision hydraulic guillotines at our Sydney workshops.',
                        'bullets' => ['Standard Australian 90x55mm cards', 'Double-sided full colour digital press', '150gsm–350gsm brochures and marketing flyers', 'Letterheads, presentation folders and envelopes'],
                        'image' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'slug' => 'banners-posters-stickers',
                        'title' => 'Wide-Format Banners, Corflute Signs & Stickers',
                        'badge' => 'UV-Cured Wide Format Printing',
                        'desc' => 'High-visibility visual marketing built to withstand Sydney sun and rain. We run roll-to-roll eco-solvent and flatbed UV presses capable of printing directly onto 5mm corflute boards, heavy 510gsm outdoor vinyl banners, pull-up retractable cassettes, and custom contour die-cut stickers.',
                        'bullets' => ['5mm weatherproof corflute with brass eyelets', 'Anti-curl satin roll-up banner cassettes', 'UV waterproof outdoor vinyl die-cut stickers', 'High-res satin architectural posters'],
                        'image' => 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'slug' => 'shop-signage',
                        'title' => 'Shopfront Signage, 3D Letters & Lightboxes',
                        'badge' => 'Architectural Fabrication & Installation',
                        'desc' => 'Transform your retail store, medical clinic, cafe, or industrial factory. We engineer 3D fabricated acrylic and aluminium letters, Samsung LED illuminated channel letters, double-sided under-awning lightboxes, and architectural glass privacy frosting meeting AS 1428 standards.',
                        'bullets' => ['3D illuminated acrylic letters & halo backlighting', 'Aluminium Composite (ACM) building fascia panels', 'Under-awning double-sided lightboxes', 'Licensed boom lift & cherry picker installation in St George'],
                        'image' => 'https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'slug' => 'vehicle-branding',
                        'title' => 'Commercial Vehicle Branding & Fleet Graphics',
                        'badge' => 'Certified Vehicle Cast Vinyl Applications',
                        'desc' => 'Turn your work vehicle into your strongest 24/7 advertising asset. We wrap trade utes, delivery vans, sales sedans, and trucks in our clean temperature-controlled bays at Riverwood and Rockdale. We use premium 3M and Avery Dennison cast wrapping vinyl with UV over-laminates.',
                        'bullets' => ['Ute tray sides and one-way rear window vision', 'Commercial van side panels and rear door logos', 'Full or half vehicle wrapping', 'Magnetic vehicle signs for personal/work dual use'],
                        'image' => 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'slug' => 'custom-design',
                        'title' => 'Graphic Design, Brand Identity & Print Prep',
                        'badge' => 'Sydney Graphic Design Studio',
                        'desc' => 'Do not have print-ready artwork? Our in-house design team works directly with you at our Rockdale or Riverwood design desks to create logos, brand identity packages, vector redraws, and signage mockups that convert visitors into paying customers.',
                        'bullets' => ['Logo design & vector file generation', 'Complete corporate style guides & colour matching', 'Signage elevation mockups for council DA', 'Pre-flight file checking to ensure zero print errors'],
                        'image' => 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=800&q=80',
                    ],
                ]);
            @endphp

            @foreach($pillars as $idx => $pil)
                @php
                    $bullets = is_array($pil['bullets'] ?? null) 
                        ? $pil['bullets'] 
                        : array_filter(array_map('trim', explode("\n", (string) ($pil['bullets'] ?? ''))));
                @endphp
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition grid grid-cols-1 lg:grid-cols-12 gap-8 p-8 items-center">
                    <div class="lg:col-span-5 aspect-[4/3] rounded-2xl overflow-hidden bg-slate-100 border border-slate-200">
                        <img src="{{ $pil['image'] ?? '' }}" alt="{{ $pil['title'] ?? '' }}" class="w-full h-full object-cover">
                    </div>
                    <div class="lg:col-span-7 space-y-4">
                        <span class="text-xs font-bold text-brand-600 uppercase tracking-wider">{{ $pil['badge'] ?? '' }}</span>
                        <h2 class="text-2xl font-black text-slate-900">{{ $pil['title'] ?? '' }}</h2>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $pil['desc'] ?? '' }}</p>
                        
                        @if(!empty($bullets))
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-2">
                                @foreach($bullets as $bullet)
                                    <div class="flex items-center gap-2 text-xs text-slate-700 font-medium">
                                        <span class="text-emerald-500 font-bold">✓</span> {{ $bullet }}
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div class="pt-4 flex flex-wrap gap-3">
                            <a href="/services/{{ $pil['slug'] ?? '' }}" class="px-5 py-2.5 rounded-xl font-bold text-xs bg-slate-100 hover:bg-slate-200 text-slate-800 transition">
                                Detailed Service Guide &rarr;
                            </a>
                            <a href="/quote?service={{ urlencode($pil['title'] ?? '') }}" class="px-5 py-2.5 rounded-xl font-bold text-xs bg-brand-600 hover:bg-brand-700 text-white transition shadow">
                                Request Quote
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</x-layouts.app>
