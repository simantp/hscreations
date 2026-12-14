@php
    $isEnabled = setting('industry_section_enabled', true);
    $title = setting('industry_section_title', 'Products By Category');
    $subtitle = setting('industry_section_subtitle', 'Browse our comprehensive commercial print and custom signage catalog');
    $theme = setting('industry_section_theme', 'light'); // light, green, dark, brand

    $cardsData = setting('industry_cards', []);
    if (empty($cardsData) || !is_array($cardsData)) {
        $cardsData = [
            ['title' => 'Retail & Shops', 'icon' => 'shop', 'url' => '/products/shop-signs', 'is_active' => true],
            ['title' => 'Corporate & Office', 'icon' => 'office', 'url' => '/products/office-signs', 'is_active' => true],
            ['title' => 'Trades & Construction', 'icon' => 'construction', 'url' => '/products/construction-signs', 'is_active' => true],
            ['title' => 'Real Estate', 'icon' => 'real-estate', 'url' => '/products/real-estate-signs', 'is_active' => true],
            ['title' => 'Events & Expos', 'icon' => 'exhibition', 'url' => '/products/exhibition-displays', 'is_active' => true],
            ['title' => 'Fleet & Transport', 'icon' => 'vehicle', 'url' => '/products/vehicle-branding', 'is_active' => true],
            ['title' => 'Schools & Education', 'icon' => 'school', 'url' => '/products/school-signs', 'is_active' => true],
            ['title' => 'Hospitality & Cafes', 'icon' => 'hospitality', 'url' => '/products/hospitality-signage', 'is_active' => true],
        ];
    }

    // Filter active cards
    $cards = array_filter($cardsData, fn($c) => !isset($c['is_active']) || (bool)$c['is_active']);

    // Theme CSS classes & Inline Styles
    $themeStyle = match($theme) {
        'green' => 'background-color: #76ba3b;',
        default => '',
    };

    $themeClasses = match($theme) {
        'dark' => 'bg-slate-900 border-y border-slate-800 text-white',
        'brand' => 'bg-brand-600 text-white',
        'green' => 'bg-[#76ba3b] text-white shadow-inner',
        default => 'bg-slate-100/80 border-b border-slate-200 text-slate-900', // Warm Light Slate & Stone matching website theme
    };

    $headerTextClass = match($theme) {
        'dark', 'brand', 'green' => 'text-white drop-shadow-sm',
        default => 'text-slate-900',
    };

    $subtitleTextClass = match($theme) {
        'dark' => 'text-slate-300 drop-shadow-xs',
        'brand', 'green' => 'text-white/95 drop-shadow-xs',
        default => 'text-slate-600',
    };
@endphp

@if($isEnabled)
<section class="py-14 sm:py-16 lg:py-20 {{ $themeClasses }} relative overflow-hidden select-none transition-colors duration-300" @if(!empty($themeStyle)) style="{{ $themeStyle }}" @endif>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Centered Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-9 sm:mb-12">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight {{ $headerTextClass }}">
                {{ $title }}
            </h2>
            @if(!empty($subtitle))
                <p class="text-sm sm:text-base font-normal sm:font-medium mt-2.5 sm:mt-3 {{ $subtitleTextClass }}">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        <!-- 4-Column Responsive Card Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
            @foreach($cards as $card)
                @php
                    $cardTitle = $card['title'] ?? 'Industry';
                    $cardIcon = $card['icon'] ?? 'real-estate';
                    $cardUrl = $card['url'] ?? '/products';
                @endphp

                <a 
                    href="{{ $cardUrl }}" 
                    class="group flex items-center justify-between px-4 py-3.5 sm:px-5 sm:py-4 bg-white rounded-xl min-h-[56px] sm:min-h-[60px] shadow-xs hover:shadow-md border border-slate-200/80 hover:border-brand-500/40 transition-all duration-200 transform hover:-translate-y-0.5 cursor-pointer"
                >
                    <!-- Left: Outline SVG Icon & Title -->
                    <div class="flex items-center gap-3 sm:gap-3.5 min-w-0 flex-1 pr-2">
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-slate-50 text-slate-600 group-hover:bg-brand-50 group-hover:text-brand-600 border border-slate-200/60 group-hover:border-brand-200 transition-colors flex items-center justify-center flex-shrink-0">
                            @if($cardIcon === 'real-estate')
                                <!-- Real Estate / House Sign Icon -->
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 6h3v4h-3zM21 6v8"/>
                                </svg>
                            @elseif($cardIcon === 'shop')
                                <!-- Storefront / Shop Awning Icon -->
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l2-3h14l2 3"/>
                                </svg>
                            @elseif($cardIcon === 'construction')
                                <!-- Shovel / Construction Tool Icon -->
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 2v2m-2-2h4M12 4v8m0 0l-3 4a2 2 0 002 3h2a2 2 0 002-3l-3-4z"/>
                                </svg>
                            @elseif($cardIcon === 'election')
                                <!-- Election Checkbox Icon -->
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    <rect x="4" y="4" width="16" height="16" rx="3" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            @elseif($cardIcon === 'exhibition')
                                <!-- Exhibition Stand / Easel Board Icon -->
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                    <rect x="3" y="4" width="18" height="12" rx="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 20l4-4 4 4M12 16v4M7 8h10M7 12h5"/>
                                </svg>
                            @elseif($cardIcon === 'office')
                                <!-- Office Building / Corporate Skyscraper Icon -->
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 4h1m4 0h1"/>
                                </svg>
                            @elseif($cardIcon === 'school')
                                <!-- School / Open Book Education Icon -->
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            @elseif($cardIcon === 'sports')
                                <!-- Sports Ball / Rugby Ball Icon -->
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                    <ellipse cx="12" cy="12" rx="9" ry="6" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12M8 10v4M16 10v4M3 12h18"/>
                                </svg>
                            @elseif($cardIcon === 'trades')
                                <!-- Tradesperson Hi-Vis Safety Vest Icon -->
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 3h12l2 6-4 2v10H8V11L4 9l2-6z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 3v6l2 2 2-2V3M6 15h12M6 18h12"/>
                                </svg>
                            @elseif($cardIcon === 'warehouse')
                                <!-- Industrial Warehouse Roller Shutter Door Icon -->
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21V9l9-6 9 6v12M3 21h18"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 21v-8a1 1 0 011-1h8a1 1 0 011 1v8M7 15h10M7 18h10"/>
                                </svg>
                            @elseif($cardIcon === 'hospitality')
                                <!-- Hospitality Dining Dish / Cloche Icon -->
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 18h16M3 18c0-5 4-8 9-8s9 3 9 8M12 10V7m-1 0h2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 10l2-4m-2 4h4"/>
                                </svg>
                            @elseif($cardIcon === 'vehicle')
                                <!-- Commercial Delivery Van Icon -->
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h9v8H5zM14 10h4l2 3v3h-6v-6z"/>
                                    <circle cx="7" cy="18" r="2"/>
                                    <circle cx="17" cy="18" r="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 18h6M3 18h2M19 18h2"/>
                                </svg>
                            @else
                                <!-- Default Generic Category Tag Icon -->
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                            @endif
                        </div>
                        <span class="font-bold text-slate-800 text-[14px] sm:text-[15px] group-hover:text-brand-700 transition-colors truncate">
                            {{ $cardTitle }}
                        </span>
                    </div>

                    <!-- Right: Subtle Arrow Chevron (translates on hover) -->
                    <div class="text-slate-300 group-hover:text-brand-600 group-hover:translate-x-1 transition-all duration-200 flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </a>
            @endforeach
        </div>

    </div>
</section>
@endif