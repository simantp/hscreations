<!DOCTYPE html>
<html lang="en-AU" class="h-full bg-slate-50 text-slate-800 antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $metaTitle ?? setting('seo_default_title', 'HS Creations | Printing & Signage Rockdale, Riverwood & Sydney') }}</title>
    <meta name="description" content="{{ $metaDescription ?? setting('seo_default_description', 'Business cards, banners, stickers, shop signage and vehicle branding. Two Sydney locations in Rockdale and Riverwood. Fast turnaround, local St George service.') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/png" href="{{ setting('site_logo', '/images/logo.png') }}">
    
    <!-- Open Graph / Social Meta -->
    <meta property="og:site_name" content="{{ setting('site_name', 'HS Creations') }}">
    <meta property="og:title" content="{{ $metaTitle ?? setting('seo_default_title', 'HS Creations | Printing & Signage Sydney') }}">
    <meta property="og:description" content="{{ $metaDescription ?? setting('seo_default_description', 'Quality printing & custom signage in Rockdale, Riverwood and across Sydney.') }}">
    <meta property="og:image" content="{{ $ogImage ?? setting('seo_og_image', 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1200&q=80') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle ?? setting('seo_default_title', 'HS Creations | Printing & Signage Sydney') }}">
    <meta name="twitter:description" content="{{ $metaDescription ?? setting('seo_default_description', 'Quality printing & custom signage in Rockdale, Riverwood and across Sydney.') }}">
    
    @if(setting('seo_google_verification'))
    <!-- Google Search Console Verification -->
    <meta name="google-site-verification" content="{{ setting('seo_google_verification') }}">
    @endif
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Global LocalBusiness Schema (Rockdale & Riverwood Locations) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "PrintingService",
      "name": "HS CREATIONS",
      "alternateName": "HS Creations Print & Signage Sydney",
      "image": "https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1200&q=80",
      "url": "https://hscreations.com.au",
      "telephone": "+61280337339",
      "email": "info@hscreations.com.au",
      "priceRange": "$$",
      "paymentAccepted": "Cash, Credit Card, Stripe, Direct Deposit",
      "currenciesAccepted": "AUD",
      "address": [
        {
          "@type": "PostalAddress",
          "streetAddress": "438 Princes Highway",
          "addressLocality": "Rockdale",
          "addressRegion": "NSW",
          "postalCode": "2216",
          "addressCountry": "AU"
        },
        {
          "@type": "PostalAddress",
          "streetAddress": "74A Belmore Road",
          "addressLocality": "Riverwood",
          "addressRegion": "NSW",
          "postalCode": "2210",
          "addressCountry": "AU"
        }
      ],
      "geo": [
        {
          "@type": "GeoCoordinates",
          "latitude": -33.9515,
          "longitude": 151.1396
        },
        {
          "@type": "GeoCoordinates",
          "latitude": -33.9482,
          "longitude": 151.0538
        }
      ],
      "openingHoursSpecification": [
        {
          "@type": "OpeningHoursSpecification",
          "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
          "opens": "08:30",
          "closes": "17:30"
        },
        {
          "@type": "OpeningHoursSpecification",
          "dayOfWeek": "Saturday",
          "opens": "09:00",
          "closes": "13:00"
        }
      ],
      "areaServed": [
        {"@type": "AdministrativeArea", "name": "Rockdale NSW 2216"},
        {"@type": "AdministrativeArea", "name": "Riverwood NSW 2210"},
        {"@type": "AdministrativeArea", "name": "Kogarah NSW 2217"},
        {"@type": "AdministrativeArea", "name": "Hurstville NSW 2220"},
        {"@type": "AdministrativeArea", "name": "Bexley NSW 2207"},
        {"@type": "AdministrativeArea", "name": "Peakhurst NSW 2210"},
        {"@type": "AdministrativeArea", "name": "Beverly Hills NSW 2209"},
        {"@type": "AdministrativeArea", "name": "Sydney NSW"}
      ],
      "sameAs": [
        "https://www.facebook.com/hscreations1",
        "https://www.instagram.com/hscreations_aus",
        "https://www.tiktok.com/@hscreations_aus"
      ]
    }
    </script>
    
    {{ $schema ?? '' }}
    
    @if(setting('analytics_ga4_id'))
    <!-- Google Analytics 4 (GA4) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ setting('analytics_ga4_id') }}"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '{{ setting('analytics_ga4_id') }}');
    </script>
    @endif

    @if(setting('analytics_gtm_id'))
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','{{ setting('analytics_gtm_id') }}');</script>
    @endif

    @if(setting('custom_head_scripts'))
    {!! setting('custom_head_scripts') !!}
    @endif
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        /* High-Visibility Form Controls & Inputs Across Whole Website */
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="date"],
        input[type="datetime-local"],
        input[type="month"],
        input[type="search"],
        input[type="tel"],
        input[type="time"],
        input[type="url"],
        input[type="week"],
        textarea,
        select {
            border: 1.5px solid #cbd5e1 !important;
            background-color: #ffffff !important;
            color: #0f172a !important;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.04) !important;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out !important;
        }

        input[type="text"]:hover,
        input[type="email"]:hover,
        input[type="password"]:hover,
        input[type="number"]:hover,
        input[type="search"]:hover,
        input[type="tel"]:hover,
        input[type="url"]:hover,
        textarea:hover,
        select:hover {
            border-color: #94a3b8 !important;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="number"]:focus,
        input[type="search"]:focus,
        input[type="tel"]:focus,
        input[type="url"]:focus,
        textarea:focus,
        select:focus {
            border-color: #c8102e !important;
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(200, 16, 46, 0.18) !important;
        }

        input[type="radio"],
        input[type="checkbox"] {
            border: 1.5px solid #94a3b8 !important;
        }
        input[type="radio"]:checked,
        input[type="checkbox"]:checked {
            border-color: #c8102e !important;
            background-color: #c8102e !important;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col font-sans" x-data="{ mobileMenuOpen: false }">

    <!-- Top Urgent Turnaround Bar -->
    @if(setting('announcement_enabled', '1') == '1' || setting('announcement_enabled') === true)
    <div class="bg-brand-600 text-white text-xs py-2 px-4 shadow-xs font-medium">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center gap-4 text-center sm:text-left text-white/95">
                <span>📍 <strong class="text-white font-bold">Rockdale:</strong> {{ setting('rockdale_address', '438 Princes Hwy') }} <a href="tel:{{ preg_replace('/[^0-9]/', '', setting('rockdale_phone', '0280337339')) }}" class="text-amber-200 font-bold hover:underline">{{ setting('rockdale_phone', '(02) 8033 7339') }}</a></span>
                <span class="hidden md:inline text-white/30">|</span>
                <span>📍 <strong class="text-white font-bold">Riverwood:</strong> {{ setting('riverwood_address', '74A Belmore Rd') }} <a href="tel:{{ preg_replace('/[^0-9]/', '', setting('riverwood_phone', '0290076009')) }}" class="text-amber-200 font-bold hover:underline">{{ setting('riverwood_phone', '(02) 9007 6009') }}</a></span>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-amber-200 font-bold">{{ setting('announcement_text', '⚡ Fast Local Turnaround — St George & Sydney Wide') }}</span>
            </div>
        </div>
    </div>
    @endif

    <!-- Main Navigation Header -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="/" class="flex items-center group py-1">
                        <img src="{{ setting('site_logo', '/images/logo.png') }}" 
                             alt="{{ setting('site_name', 'HS Creations') }}" 
                             class="h-11 sm:h-12 w-auto object-contain transition-all duration-200 group-hover:opacity-90">
                    </a>
                </div>

                <!-- Desktop Nav -->
                <nav class="hidden lg:flex items-center space-x-7 text-sm font-semibold text-slate-700">
                    <a href="/" class="hover:text-brand-600 transition {{ request()->is('/') ? 'text-brand-600' : '' }}">Home</a>
                    <a href="/products" class="hover:text-brand-600 transition {{ request()->is('products*') ? 'text-brand-600' : '' }}">Products</a>
                    <a href="/services" class="hover:text-brand-600 transition {{ request()->is('services*') ? 'text-brand-600' : '' }}">Services</a>
                    <a href="/locations" class="hover:text-brand-600 transition {{ request()->is('locations*') ? 'text-brand-600' : '' }}">Locations</a>
                    <a href="/portfolio" class="hover:text-brand-600 transition {{ request()->is('portfolio*') ? 'text-brand-600' : '' }}">Portfolio</a>
                    <a href="/blog" class="hover:text-brand-600 transition {{ request()->is('blog*') ? 'text-brand-600' : '' }}">Blog</a>
                    <a href="/about" class="hover:text-brand-600 transition {{ request()->is('about*') ? 'text-brand-600' : '' }}">About Us</a>
                    <a href="/contact" class="hover:text-brand-600 transition {{ request()->is('contact*') ? 'text-brand-600' : '' }}">Contact</a>
                </nav>

                <!-- Actions: Cart & Quote Button -->
                <div class="flex items-center gap-3 sm:gap-4">
                    <!-- Cart Button (Livewire component or link) -->
                    @livewire('cart-badge')

                    <!-- Custom Quote CTA -->
                    <a href="/quote" class="hidden sm:inline-flex items-center justify-center px-5 py-2.5 rounded-lg font-bold text-sm text-white bg-orange-500 hover:bg-orange-600 transition shadow-sm hover:shadow-md">
                        Get a Free Quote
                    </a>

                    <!-- Mobile Menu Trigger -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="lg:hidden p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none" aria-label="Toggle navigation">
                        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div 
            x-show="mobileMenuOpen" 
            x-cloak 
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98]"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 -translate-y-2 scale-[0.98]"
            class="lg:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-6 space-y-2 shadow-xl"
        >
            <div class="pb-3 mb-2 border-b border-slate-100 flex items-center justify-between">
                <a href="/" class="inline-block">
                    <img src="{{ setting('site_logo', '/images/logo.png') }}" alt="{{ setting('site_name', 'HS Creations') }}" class="h-9 w-auto object-contain">
                </a>
            </div>
            <a href="/" class="block px-3 py-2 rounded-md font-semibold text-slate-800 hover:bg-slate-100">Home</a>
            <a href="/products" class="block px-3 py-2 rounded-md font-semibold text-slate-800 hover:bg-slate-100">Products & Instant Pricing</a>
            <a href="/services" class="block px-3 py-2 rounded-md font-semibold text-slate-800 hover:bg-slate-100">Services & Pillars</a>
            <a href="/locations" class="block px-3 py-2 rounded-md font-semibold text-slate-800 hover:bg-slate-100">Rockdale & Riverwood Workshops</a>
            <a href="/portfolio" class="block px-3 py-2 rounded-md font-semibold text-slate-800 hover:bg-slate-100">Completed Projects</a>
            <a href="/blog" class="block px-3 py-2 rounded-md font-semibold text-slate-800 hover:bg-slate-100">Blog</a>
            <a href="/about" class="block px-3 py-2 rounded-md font-semibold text-slate-800 hover:bg-slate-100">About HS Creations</a>
            <a href="/contact" class="block px-3 py-2 rounded-md font-semibold text-slate-800 hover:bg-slate-100">Contact & Maps</a>
            <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
                <a href="/quote" class="w-full text-center py-3 bg-brand-600 hover:bg-brand-700 text-white font-bold rounded-lg shadow-sm">Request Custom Quote</a>
                <div class="text-xs text-slate-500 text-center pt-2">
                    Rockdale: <a href="tel:{{ preg_replace('/[^0-9]/', '', setting('rockdale_phone', '0280337339')) }}" class="font-bold text-slate-700">{{ setting('rockdale_phone', '02 8033 7339') }}</a> | Riverwood: <a href="tel:{{ preg_replace('/[^0-9]/', '', setting('riverwood_phone', '0290076009')) }}" class="font-bold text-slate-700">{{ setting('riverwood_phone', '02 9007 6009') }}</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Page Content -->
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Comprehensive Footer -->
    <footer class="bg-slate-900 text-slate-300 pt-16 pb-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                
                <!-- Col 1: About & Workshop Locations -->
                <div>
                    <div class="mb-5">
                        <a href="/" class="inline-flex items-center px-3.5 py-2.5 bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 transition">
                            <img src="{{ setting('site_logo', '/images/logo.png') }}" 
                                 alt="{{ setting('site_name', 'HS Creations') }}" 
                                 class="h-9 w-auto object-contain">
                        </a>
                    </div>
                    <p class="text-sm text-slate-300 mb-4 leading-relaxed">
                        {{ setting('footer_bio', 'Commercial printing, retail shop signage, 3D lettering, and vehicle wraps crafted across our two Sydney production facilities in Rockdale and Riverwood.') }}
                    </p>
                    <div class="space-y-3 text-xs text-slate-300">
                        <div class="p-3 rounded-xl bg-slate-800/90 border border-slate-700/80 shadow-sm">
                            <span class="font-bold text-brand-400 block mb-0.5">📍 {{ setting('footer_rockdale_title', 'Rockdale Workshop:') }}</span>
                            {{ setting('rockdale_address', '438 Princes Highway, Rockdale NSW 2216') }}<br>
                            Tel: <a href="tel:{{ preg_replace('/[^0-9]/', '', setting('rockdale_phone', '0280337339')) }}" class="text-white hover:text-amber-300 hover:underline font-bold">{{ setting('rockdale_phone', '(02) 8033 7339') }}</a>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-800/90 border border-slate-700/80 shadow-sm">
                            <span class="font-bold text-brand-400 block mb-0.5">📍 {{ setting('footer_riverwood_title', 'Riverwood Workshop:') }}</span>
                            {{ setting('riverwood_address', '74A Belmore Road, Riverwood NSW 2210') }}<br>
                            Tel: <a href="tel:{{ preg_replace('/[^0-9]/', '', setting('riverwood_phone', '0290076009')) }}" class="text-white hover:text-amber-300 hover:underline font-bold">{{ setting('riverwood_phone', '(02) 9007 6009') }}</a>
                        </div>
                        <div class="text-slate-400 pt-1">
                            ✉️ Email: <a href="mailto:{{ setting('contact_email', 'info@hscreations.com.au') }}" class="text-white hover:text-amber-300 hover:underline font-medium">{{ setting('contact_email', 'info@hscreations.com.au') }}</a>
                        </div>
                    </div>
                </div>

                <!-- Col 2: Services & Pillars -->
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">{{ setting('footer_services_title', 'What We Do') }}</h3>
                    <ul class="space-y-2 text-sm text-slate-300">
                        @php
                            $footerServicesLinks = setting('footer_services_links');
                            if (!is_array($footerServicesLinks) || empty($footerServicesLinks)) {
                                $footerServicesLinks = [
                                    ['label' => 'Business Cards & Stationery', 'url' => '/products/business-cards-flyers'],
                                    ['label' => 'Corflute Signs & Pull-up Banners', 'url' => '/products/banners-posters-stickers'],
                                    ['label' => 'Custom Die-Cut Vinyl Stickers', 'url' => '/products/banners-posters-stickers'],
                                    ['label' => '3D Fabricated Shopfront Signage', 'url' => '/services/shop-signage'],
                                    ['label' => 'Illuminated LED Lightboxes', 'url' => '/services/shop-signage'],
                                    ['label' => 'Commercial Vehicle Wraps & Ute Signage', 'url' => '/services/vehicle-branding'],
                                    ['label' => 'Office Window Frosting & Privacy Decals', 'url' => '/services/shop-signage'],
                                ];
                            }
                        @endphp
                        @foreach($footerServicesLinks as $link)
                            <li><a href="{{ $link['url'] ?? '#' }}" class="hover:text-white transition">{{ $link['label'] ?? '' }}</a></li>
                        @endforeach
                        @if(setting('footer_services_cta_label', 'Request Bespoke Installation Quote &rarr;'))
                            <li><a href="{{ setting('footer_services_cta_url', '/quote') }}" class="text-amber-400 hover:underline font-bold">{{ setting('footer_services_cta_label', 'Request Bespoke Installation Quote &rarr;') }}</a></li>
                        @endif
                    </ul>
                </div>

                <!-- Col 3: Hyperlocal Service Area -->
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">{{ setting('footer_areas_title', 'St George & Sydney Areas') }}</h3>
                    <p class="text-xs text-slate-400 mb-3">
                        {{ setting('footer_areas_subtitle', 'Local factory pickup, mobile installation teams, and courier delivery throughout:') }}
                    </p>
                    @php
                        $suburbs = setting('footer_areas_suburbs');
                        if (!is_array($suburbs) || empty($suburbs)) {
                            $suburbs = [
                                'Rockdale 2216', 'Riverwood 2210', 'Kogarah 2217', 'Hurstville 2220',
                                'Bexley 2207', 'Peakhurst 2210', 'Beverly Hills 2209', 'Kingsgrove 2208',
                                'Penshurst 2222', 'Carlton 2218', 'Arncliffe 2205', 'Sydney CBD'
                            ];
                        }
                    @endphp
                    <div class="flex flex-wrap gap-1.5 text-xs text-slate-300">
                        @foreach($suburbs as $suburb)
                            <span class="px-2.5 py-1 rounded-md bg-slate-800 border border-slate-700 shadow-xs">{{ is_array($suburb) ? ($suburb['name'] ?? $suburb['label'] ?? '') : $suburb }}</span>
                        @endforeach
                    </div>
                    @if(setting('footer_areas_link_label', 'View comprehensive service map & turnaround &rarr;'))
                    <div class="mt-4">
                        <a href="{{ setting('footer_areas_link_url', '/locations') }}" class="text-xs text-amber-400 hover:underline font-semibold">{{ setting('footer_areas_link_label', 'View comprehensive service map & turnaround &rarr;') }}</a>
                    </div>
                    @endif
                </div>

                <!-- Col 4: Hours, Trust & Payment -->
                <!-- Col 4: Hours, Trust & Payment -->
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">{{ setting('footer_hours_title', 'Production Hours') }}</h3>
                    <div class="text-xs text-slate-300 space-y-1 mb-4">
                        <div class="flex justify-between"><span>{{ setting('footer_hours_mon_fri_label', 'Monday – Friday:') }}</span> <span class="text-white font-semibold">{{ setting('footer_hours_mon_fri', '8:30 AM – 5:30 PM') }}</span></div>
                        <div class="flex justify-between"><span>{{ setting('footer_hours_sat_label', 'Saturday:') }}</span> <span class="text-white font-semibold">{{ setting('footer_hours_sat', '9:00 AM – 1:00 PM') }}</span></div>
                        <div class="flex justify-between"><span>{{ setting('footer_hours_sun_label', 'Sunday:') }}</span> <span class="text-slate-400">{{ setting('footer_hours_sun', 'Closed (Online open 24/7)') }}</span></div>
                    </div>

                    <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-2">{{ setting('footer_payments_title', 'Secure Payments') }}</h4>
                    <p class="text-xs text-slate-400 mb-2">{{ setting('payment_methods_text', 'Prices include Australian GST (10%). Secure checkout via Stripe.') }}</p>
                    @php
                        $paymentBadges = setting('footer_payment_badges');
                        if (!is_array($paymentBadges) || empty($paymentBadges)) {
                            $paymentBadges = ['Visa', 'Mastercard', 'AMEX', 'Apple Pay'];
                        }
                    @endphp
                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-300">
                        @foreach($paymentBadges as $badge)
                            <span class="px-2 py-1 bg-slate-800 rounded border border-slate-700 shadow-xs">{{ is_array($badge) ? ($badge['name'] ?? $badge['label'] ?? '') : $badge }}</span>
                        @endforeach
                    </div>

                    <h4 class="text-xs font-bold uppercase tracking-wider text-white mt-5 mb-2">{{ setting('footer_social_title', 'Connect With Us') }}</h4>
                    <div class="flex items-center gap-3">
                        @if(setting('social_facebook'))
                        <a href="{{ setting('social_facebook') }}" target="_blank" rel="noopener" class="w-8 h-8 rounded-lg bg-slate-800 border border-slate-700 text-slate-300 flex items-center justify-center hover:text-white hover:border-brand-500 shadow-xs transition" aria-label="Facebook">
                            f
                        </a>
                        @endif
                        @if(setting('social_instagram'))
                        <a href="{{ setting('social_instagram') }}" target="_blank" rel="noopener" class="w-8 h-8 rounded-lg bg-slate-800 border border-slate-700 text-slate-300 flex items-center justify-center hover:text-white hover:border-brand-500 shadow-xs transition" aria-label="Instagram">
                            ig
                        </a>
                        @endif
                        @if(setting('social_tiktok'))
                        <a href="{{ setting('social_tiktok') }}" target="_blank" rel="noopener" class="w-8 h-8 rounded-lg bg-slate-800 border border-slate-700 text-slate-300 flex items-center justify-center hover:text-white hover:border-brand-500 shadow-xs transition" aria-label="TikTok">
                            tt
                        </a>
                        @endif
                        @if(setting('social_linkedin'))
                        <a href="{{ setting('social_linkedin') }}" target="_blank" rel="noopener" class="w-8 h-8 rounded-lg bg-slate-800 border border-slate-700 text-slate-300 flex items-center justify-center hover:text-white hover:border-brand-500 shadow-xs transition" aria-label="LinkedIn">
                            in
                        </a>
                        @endif
                    </div>
                </div>

            </div>

            <!-- Bottom Legal Bar -->
            <div class="mt-12 pt-6 border-t border-slate-800 text-xs text-slate-400 flex flex-col sm:flex-row justify-between items-center gap-4">
                <p>{{ setting('copyright_text', '© ' . date('Y') . ' HS Creations. All rights reserved. ABN registered. Australian owned & operated.') }}</p>
                @php
                    $legalLinks = setting('footer_legal_links');
                    if (!is_array($legalLinks) || empty($legalLinks)) {
                        $legalLinks = [
                            ['label' => 'About Us', 'url' => '/about'],
                            ['label' => 'Workshops', 'url' => '/locations'],
                            ['label' => 'Custom Quotes', 'url' => '/quote'],
                            ['label' => 'llms.txt', 'url' => '/llms.txt'],
                            ['label' => 'Sitemap', 'url' => '/sitemap.xml'],
                        ];
                    }
                @endphp
                <div class="flex flex-wrap gap-4">
                    @foreach($legalLinks as $llink)
                        <a href="{{ $llink['url'] ?? '#' }}" class="hover:text-white transition">{{ $llink['label'] ?? '' }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </footer>

    @if(setting('custom_body_scripts'))
    {!! setting('custom_body_scripts') !!}
    @endif

    @livewireScripts
</body>
</html>
