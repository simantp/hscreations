<x-layouts.app 
    :metaTitle="setting('seo_default_title', 'HS Creations | Printing & Signage Rockdale, Riverwood & Sydney')"
    :metaDescription="setting('seo_default_description', 'Business cards, banners, stickers, shop signage and vehicle branding. Two Sydney locations in Rockdale and Riverwood. Fast turnaround, local St George service.')">
    
    <!-- Hero Section -->
    <section class="relative bg-slate-50 text-slate-900 overflow-hidden py-16 sm:py-24 border-b border-slate-200">
        <div class="absolute top-0 right-1/4 w-[28rem] h-[28rem] bg-brand-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-1/4 w-[28rem] h-[28rem] bg-orange-400/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <div class="lg:col-span-7 space-y-6">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-slate-900 leading-tight">
                        {{ setting('hero_heading', 'Quality Printing & Custom Signage, Crafted Locally in Sydney.') }}
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 max-w-2xl leading-relaxed">
                        {{ setting('hero_subheading', 'From 24-hour business cards and UV corflute site signs to 3D illuminated shopfront fascias and commercial vehicle wraps. Order online or visit our St George workshops.') }}
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 pt-2">
                        <a href="{{ setting('hero_cta_primary_url', '/products') }}" class="inline-flex items-center justify-center px-7 py-4 rounded-xl font-extrabold text-sm text-white bg-brand-600 hover:bg-brand-700 shadow-lg hover:shadow-brand-600/30 transition transform hover:-translate-y-0.5">
                            {{ setting('hero_cta_primary_label', 'Explore Products & Pricing →') }}
                        </a>
                        <a href="{{ setting('hero_cta_secondary_url', '/quote') }}" class="inline-flex items-center justify-center px-7 py-4 rounded-xl font-extrabold text-sm text-white bg-orange-500 hover:bg-orange-600 shadow-lg hover:shadow-orange-500/30 transition transform hover:-translate-y-0.5">
                            {{ setting('hero_cta_secondary_label', 'Request Custom Sign Quote') }}
                        </a>
                    </div>
                </div>

                <!-- Hero Visual Showcase & Smooth Glitch-Free Interactive Slider -->
                <div class="lg:col-span-5 relative">
                    @php
                        $slidesData = setting('hero_slides', []);
                        
                        // Fallback handling if hero_slides is empty
                        if (empty($slidesData) || !is_array($slidesData)) {
                            $legacyImages = setting('hero_images', []);
                            if (!empty($legacyImages) && is_array($legacyImages)) {
                                $slidesData = [];
                                foreach ($legacyImages as $img) {
                                    $slidesData[] = [
                                        'image' => $img,
                                        'title' => setting('hero_callout_title', 'In-House Manufacturing'),
                                        'subtitle' => setting('hero_callout_subtitle', 'Princes Hwy & Belmore Rd'),
                                        'description' => setting('hero_callout_desc', 'High-definition flatbed UV printing, digital cutting, CNC acrylic routing, and vehicle wrap bays.'),
                                    ];
                                }
                            } else {
                                $slidesData = [
                                    [
                                        'image' => 'hero/hero-slide-1.jpg',
                                        'title' => 'In-House Manufacturing',
                                        'subtitle' => 'Princes Hwy & Belmore Rd',
                                        'description' => 'High-definition flatbed UV printing, digital cutting, CNC acrylic routing, and vehicle wrap bays.',
                                    ],
                                    [
                                        'image' => 'hero/hero-slide-2.jpg',
                                        'title' => 'Fleet Vehicle Wraps',
                                        'subtitle' => 'Drive-In Climate Bays',
                                        'description' => 'Full commercial van wraps, one-way vision window film, and reflective hi-vis safety markings.',
                                    ],
                                    [
                                        'image' => 'hero/hero-slide-3.jpg',
                                        'title' => '3D Fabricated Signage',
                                        'subtitle' => 'Sydney Metro Installation',
                                        'description' => 'Illuminated LED lightboxes, acrylic lettering, architectural pylons, and laser-cut metal signs.',
                                    ],
                                ];
                            }
                        }

                        $heroSlides = [];
                        foreach ($slidesData as $slide) {
                            $img = $slide['image'] ?? '';
                            if (empty($img)) continue;
                            if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://') || str_starts_with($img, '/')) {
                                $imageUrl = $img;
                            } elseif (str_starts_with($img, 'uploads/')) {
                                $imageUrl = asset($img);
                            } else {
                                $imageUrl = asset('uploads/' . $img);
                            }

                            $heroSlides[] = [
                                'image_url' => $imageUrl,
                                'title' => $slide['title'] ?? 'Commercial Print & Signage',
                                'subtitle' => $slide['subtitle'] ?? 'Sydney Workshops',
                                'description' => $slide['description'] ?? '',
                            ];
                        }

                        if (empty($heroSlides)) {
                            $heroSlides[] = [
                                'image_url' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1000&q=80',
                                'title' => 'In-House Manufacturing',
                                'subtitle' => 'Princes Hwy & Belmore Rd',
                                'description' => 'High-definition flatbed UV printing, digital cutting, CNC acrylic routing, and vehicle wrap bays.',
                            ];
                        }

                        $slideInterval = max(1, (int) setting('hero_slide_interval', 5)) * 1000;
                        $autoplay = setting('hero_slider_autoplay', true) ? 'true' : 'false';
                    @endphp

                    <div 
                        x-data="{
                            current: 0,
                            total: {{ count($heroSlides) }},
                            interval: {{ $slideInterval }},
                            autoplay: {{ $autoplay }},
                            timer: null,
                            init() {
                                if (this.autoplay && this.total > 1) {
                                    this.start();
                                }
                            },
                            start() {
                                this.stop();
                                if (this.total > 1 && this.autoplay) {
                                    this.timer = setInterval(() => {
                                        this.next();
                                    }, this.interval);
                                }
                            },
                            stop() {
                                if (this.timer) {
                                    clearInterval(this.timer);
                                    this.timer = null;
                                }
                            },
                            next() {
                                this.current = (this.current + 1) % this.total;
                            },
                            prev() {
                                this.current = (this.current - 1 + this.total) % this.total;
                            },
                            goTo(i) {
                                this.current = i;
                                this.start();
                            }
                        }"
                        @mouseenter="stop()"
                        @mouseleave="start()"
                        class="relative bg-white rounded-3xl border border-slate-200 p-3 sm:p-4 shadow-xl overflow-hidden group select-none"
                    >
                        <!-- Slide Images Viewport (Strict Fixed Aspect / Height to Prevent Glitches) -->
                        <div class="relative w-full h-80 sm:h-96 rounded-2xl overflow-hidden bg-slate-100">
                            @foreach($heroSlides as $index => $slide)
                                <div 
                                    class="absolute inset-0 w-full h-full transition-opacity duration-1000 ease-in-out will-change-[opacity]"
                                    :class="current === {{ $index }} ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none'"
                                >
                                    <img 
                                        src="{{ $slide['image_url'] }}" 
                                        alt="{{ $slide['title'] }} — {{ $slide['subtitle'] }}" 
                                        class="w-full h-full object-cover transform transition-transform duration-1000 ease-out"
                                        :class="current === {{ $index }} ? 'scale-100' : 'scale-105'"
                                        loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                    >
                                </div>
                            @endforeach

                            <!-- Navigation Arrows (appear on hover when > 1 slide) -->
                            @if(count($heroSlides) > 1)
                                <button 
                                    type="button"
                                    @click.stop="prev(); start()"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 z-30 w-10 h-10 rounded-full bg-white/90 hover:bg-brand-600 text-slate-700 hover:text-white flex items-center justify-center backdrop-blur border border-slate-200 transition-all opacity-0 group-hover:opacity-100 focus:opacity-100 shadow-md transform -translate-x-2 group-hover:translate-x-0 cursor-pointer"
                                    aria-label="Previous Slide"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                </button>
                                <button 
                                    type="button"
                                    @click.stop="next(); start()"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 z-30 w-10 h-10 rounded-full bg-white/90 hover:bg-brand-600 text-slate-700 hover:text-white flex items-center justify-center backdrop-blur border border-slate-200 transition-all opacity-0 group-hover:opacity-100 focus:opacity-100 shadow-md transform translate-x-2 group-hover:translate-x-0 cursor-pointer"
                                    aria-label="Next Slide"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            @endif
                        </div>

                        <!-- Per-Slide Dedicated Visual Callout Badge (Title, Subtitle, Description) -->
                        <div class="absolute bottom-6 left-6 right-6 p-4 rounded-2xl bg-white/95 backdrop-blur-md border border-slate-200/90 text-slate-800 text-xs z-20 min-h-[5.5rem] flex flex-col justify-center shadow-lg">
                            @foreach($heroSlides as $index => $slide)
                                <div 
                                    class="transition-all duration-500 ease-out"
                                    :class="current === {{ $index }} ? 'block opacity-100 translate-y-0' : 'hidden opacity-0 translate-y-2'"
                                >
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="font-bold text-slate-900 text-sm tracking-wide">{{ $slide['title'] }}</span>
                                        @if(!empty($slide['subtitle']))
                                            <span class="text-brand-700 font-mono text-[11px] bg-brand-50 px-2 py-0.5 rounded-md border border-brand-200/80 font-semibold">{{ $slide['subtitle'] }}</span>
                                        @endif
                                    </div>
                                    @if(!empty($slide['description']))
                                        <div class="text-slate-600 leading-relaxed">
                                            {{ $slide['description'] }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Products By Category Section (Placed above Popular Print Products) --}}
    @if(setting('industry_section_enabled', true))
        <x-industry-category-grid />
    @endif

    <!-- Popular Instant Buy Products -->
    <section class="py-16 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-10 gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-brand-600">{{ setting('popular_section_badge', 'Fast Online Ordering') }}</span>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight mt-1">{{ setting('popular_section_title', 'Popular Print Products') }}</h2>
                </div>
                <a href="/products" class="text-sm font-bold text-brand-600 hover:underline">
                    Browse All Catalog Items &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $popular = \App\Models\Product::with(['category', 'images'])->where('is_custom_quote_only', false)->take(8)->get();
                @endphp

                @foreach($popular as $prod)
                    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col group">
                        <a href="/products/{{ $prod->category->slug }}/{{ $prod->slug }}" class="aspect-[4/3] bg-slate-100 overflow-hidden block">
                            <img src="{{ $prod->primary_image }}" alt="{{ $prod->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </a>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-[11px] font-bold text-brand-600 uppercase tracking-wide block mb-1">{{ $prod->category->name }}</span>
                                <h3 class="font-bold text-sm text-slate-900 group-hover:text-brand-600 transition line-clamp-1 mb-1">
                                    <a href="/products/{{ $prod->category->slug }}/{{ $prod->slug }}">{{ $prod->name }}</a>
                                </h3>
                                <p class="text-xs text-slate-500 line-clamp-2 mb-3">{{ $prod->short_description }}</p>
                            </div>
                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] text-slate-400 block">From (inc GST)</span>
                                    <span class="text-base font-black text-slate-900">${{ number_format($prod->base_price, 2) }}</span>
                                </div>
                                <a href="/products/{{ $prod->category->slug }}/{{ $prod->slug }}" class="px-3 py-1.5 text-xs font-bold rounded-lg bg-brand-600 hover:bg-brand-700 text-white transition">
                                    Order
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 5 Service Pillars -->
    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-red-50 px-3.5 py-1.5 rounded-full border border-red-200">
                    {{ setting('home_capabilities_badge', 'Comprehensive Visual Solutions') }}
                </span>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight mt-3 mb-3">
                    {{ setting('home_capabilities_title', 'Five Core Capabilities Built for Sydney Businesses') }}
                </h2>
                <p class="text-sm text-slate-600">
                    {{ setting('home_capabilities_subtitle', 'From everyday marketing essentials to complex architectural signs, our machinery and certified signwriters deliver end-to-end excellence.') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- Pillar 1: Cards & Flyers (Brand Red) -->
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition group flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-red-50 text-brand-600 flex items-center justify-center font-bold text-xl mb-4 group-hover:bg-brand-600 group-hover:text-white transition">
                            01
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Business Cards & Flyers</h3>
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">
                            Premium 350gsm–450gsm cards with velvet matte, gloss cello, or raised spot UV. High-impact full colour A4/A5 promotional flyers.
                        </p>
                    </div>
                    <a href="/products/business-cards-flyers" class="text-xs font-bold text-brand-600 hover:text-brand-700 hover:underline inline-flex items-center gap-1">
                        View Cards & Flyers &rarr;
                    </a>
                </div>

                <!-- Pillar 2: Banners & Stickers (Brand Orange) -->
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition group flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center font-bold text-xl mb-4 group-hover:bg-orange-500 group-hover:text-white transition">
                            02
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Banners, Posters & Stickers</h3>
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">
                            UV-cured 5mm corflute boards, portable trade show pull-up banners, and 100% waterproof outdoor vinyl die-cut contour stickers.
                        </p>
                    </div>
                    <a href="/products/banners-posters-stickers" class="text-xs font-bold text-brand-600 hover:text-brand-700 hover:underline inline-flex items-center gap-1">
                        View Banners & Signs &rarr;
                    </a>
                </div>

                <!-- Pillar 3: Shop Signage (Mosaic Cyan) -->
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition group flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center font-bold text-xl mb-4 group-hover:bg-sky-600 group-hover:text-white transition">
                            03
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Shop Signage & Displays</h3>
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">
                            3D illuminated acrylic letters, Alupanel fascias, under-awning lightboxes, window frosting manifestation, and reception signage.
                        </p>
                    </div>
                    <a href="/services/shop-signage" class="text-xs font-bold text-brand-600 hover:text-brand-700 hover:underline inline-flex items-center gap-1">
                        Explore Shop Signage &rarr;
                    </a>
                </div>

                <!-- Pillar 4: Vehicle Branding (Mosaic Lime Green) -->
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition group flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-lime-50 text-lime-700 flex items-center justify-center font-bold text-xl mb-4 group-hover:bg-lime-600 group-hover:text-white transition">
                            04
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Vehicle Branding & Graphics</h3>
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">
                            Commercial van wraps, ute tray signage, magnetic doors, and perforated one-way rear vision film applied at Rockdale or Riverwood.
                        </p>
                    </div>
                    <a href="/services/vehicle-branding" class="text-xs font-bold text-brand-600 hover:text-brand-700 hover:underline inline-flex items-center gap-1">
                        Explore Vehicle Wraps &rarr;
                    </a>
                </div>

                <!-- Pillar 5: Custom Design (Mosaic Warm Amber/Yellow) -->
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition group flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center font-bold text-xl mb-4 group-hover:bg-amber-500 group-hover:text-white transition">
                            05
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Custom Design & Merchandise</h3>
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">
                            Professional brand identity design, logo generation, vector redraws, architectural elevation mockups, and trade promotional merchandise.
                        </p>
                    </div>
                    <a href="/services/custom-design" class="text-xs font-bold text-brand-600 hover:text-brand-700 hover:underline inline-flex items-center gap-1">
                        Design Services &rarr;
                    </a>
                </div>

                <!-- Custom Quote Callout -->
                <div class="bg-brand-600 rounded-2xl p-6 text-white shadow-md flex flex-col justify-between border border-brand-700">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-amber-200 block mb-2">{{ setting('home_quote_card_badge', 'Need Something Bespoke?') }}</span>
                        <h3 class="text-lg font-bold text-white mb-2">{{ setting('home_quote_card_title', 'Custom Measurements & Site Visits') }}</h3>
                        <p class="text-xs text-white/90 leading-relaxed mb-4">
                            {{ setting('home_quote_card_subtitle', 'We come to your shop or factory in St George and Southern Sydney to measure, photograph, and provide formal mockups.') }}
                        </p>
                    </div>
                    <a href="/quote" class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg text-xs font-bold text-slate-950 bg-white hover:bg-amber-100 transition shadow-md">
                        {{ setting('home_quote_card_cta_label', 'Book a Measure & Quote →') }}
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- Mid-Page Promotional Commercial Banner -->
    @if(setting('promo_banner_enabled', '1') == '1' || setting('promo_banner_enabled') === true)
    <section class="py-14 bg-brand-700 text-white relative overflow-hidden shadow-lg">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white/10 rounded-3xl border border-white/20 p-8 sm:p-12 shadow-2xl flex flex-col lg:flex-row items-center justify-between gap-8 backdrop-blur-md">
                <div class="space-y-4 max-w-3xl text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-black/20 border border-white/30 text-amber-200 text-xs font-bold tracking-wide uppercase">
                        ⚡ {{ setting('promo_banner_badge', 'Limited Time Sydney Tradie Special') }}
                    </div>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white tracking-tight">
                        {{ setting('promo_banner_title', 'Commercial Vehicle Decals + 5 High-Impact Corflute Site Signs Package') }}
                    </h2>
                    <p class="text-sm sm:text-base text-white/90 leading-relaxed">
                        {{ setting('promo_banner_desc', 'Complete outdoor branding package for Sydney contractors & builders. Weather-resistant UV laminate.') }}
                    </p>
                </div>
                <div class="flex-shrink-0">
                    <a href="{{ setting('promo_banner_button_url', '/quote') }}" class="inline-flex items-center justify-center px-8 py-4 rounded-xl font-black text-sm text-slate-950 bg-white hover:bg-amber-100 shadow-xl transition transform hover:-translate-y-0.5">
                        {{ setting('promo_banner_button_text', 'Request Package Quote →') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Customer Reviews / Trust Signals -->
    <section class="py-16 bg-slate-50 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <div class="inline-flex items-center gap-1.5 text-amber-500 font-bold text-sm mb-1">
                    ★★★★★ <span class="text-slate-800">5.0 Star Rating</span>
                </div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Trusted Across the St George Community</h2>
                <p class="text-xs text-slate-500 mt-2">Verified local feedback from Rockdale, Riverwood, Hurstville, and Kogarah business owners.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @php
                    $homeReviews = \App\Models\Review::take(3)->get();
                @endphp

                @foreach($homeReviews as $rev)
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-amber-500 font-bold">★★★★★</span>
                            <span class="text-[11px] font-bold text-slate-400">Google Review</span>
                        </div>
                        <p class="text-xs text-slate-700 leading-relaxed italic">
                            "{{ $rev->body }}"
                        </p>
                        <div class="pt-2 border-t border-slate-100 flex justify-between items-center text-xs">
                            <strong class="text-slate-900">{{ $rev->customer_name }}</strong>
                            <span class="text-brand-600 font-medium">{{ $rev->suburb }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Recent Guides & Blog Articles -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-10 gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Print & Sign Advice</span>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight mt-1">Sydney Printing Guides</h2>
                </div>
                <a href="/blog" class="text-sm font-bold text-brand-600 hover:underline">
                    View All Articles &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @php
                    $posts = \App\Models\BlogPost::published()->take(3)->get();
                @endphp

                @foreach($posts as $post)
                    <article class="bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col group">
                        <a href="/blog/{{ $post->slug }}" class="aspect-[16/9] bg-slate-200 overflow-hidden block">
                            <img src="{{ $post->cover_image }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </a>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-2 text-[11px] text-slate-500 mb-2">
                                    <span>{{ $post->published_at->format('d M Y') }}</span>
                                    <span>•</span>
                                    <span>{{ $post->read_time }}</span>
                                </div>
                                <h3 class="font-bold text-base text-slate-900 group-hover:text-brand-600 transition mb-2">
                                    <a href="/blog/{{ $post->slug }}">{{ $post->title }}</a>
                                </h3>
                                <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                                    {{ $post->excerpt }}
                                </p>
                            </div>
                            <div class="pt-4 mt-4 border-t border-slate-200">
                                <a href="/blog/{{ $post->slug }}" class="text-xs font-bold text-brand-600 hover:underline">
                                    Read Full Guide &rarr;
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

</x-layouts.app>
