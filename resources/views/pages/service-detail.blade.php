<x-layouts.app 
    :metaTitle="$service['meta_title']"
    :metaDescription="$service['meta_description']">

    <x-slot name="schema">
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "Service",
          "name": "{{ $service['title'] }}",
          "provider": {
            "@type": "PrintingService",
            "name": "HS Creations",
            "url": "https://hscreations.com.au"
          },
          "areaServed": [
            "Rockdale", "Riverwood", "Kogarah", "Hurstville", "Bexley", "Sydney"
          ],
          "description": "{{ strip_tags($service['direct_answer']) }}"
        }
        </script>
    </x-slot>

    <!-- Breadcrumb -->
    <div class="bg-white border-b border-slate-200 py-3 px-4 sm:px-6 lg:px-8 text-xs text-slate-500">
        <div class="max-w-7xl mx-auto flex items-center gap-2">
            <a href="/" class="hover:text-brand-600">Home</a>
            <span>/</span>
            <a href="/services" class="hover:text-brand-600">Services</a>
            <span>/</span>
            <span class="text-slate-800 font-semibold">{{ $service['title'] }}</span>
        </div>
    </div>

    <!-- Header -->
    <div class="bg-slate-50 text-slate-900 py-14 px-4 sm:px-6 lg:px-8 border-b border-slate-200">
        <div class="max-w-7xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-3 py-1 rounded-full border border-brand-200">
                HS Creations Sydney Service Pillar
            </span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-slate-900 mt-4 mb-3">
                {{ $service['title'] }}
            </h1>
            <p class="text-sm sm:text-base text-slate-600 max-w-3xl leading-relaxed">
                {{ $service['subtitle'] }}
            </p>
        </div>
    </div>

    <!-- Content Body -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <!-- Left 8 Cols: Direct Answer & Technical Content -->
            <div class="lg:col-span-8 space-y-10">
                
                <!-- Direct Answer Box (Optimized for AI / GEO) -->
                <div class="bg-brand-50/60 border-2 border-brand-200 rounded-3xl p-6 sm:p-8">
                    <h2 class="text-lg font-extrabold text-brand-950 mb-2">
                        {{ $service['direct_question'] }}
                    </h2>
                    <p class="text-xs sm:text-sm text-brand-900 leading-relaxed font-medium">
                        {{ $service['direct_answer'] }}
                    </p>
                </div>

                <!-- Main Overview -->
                <div class="prose prose-slate max-w-none text-sm leading-relaxed space-y-4">
                    {!! $service['body_html'] !!}
                </div>

                <!-- Workshop Availability Callout -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div>
                        <h4 class="font-bold text-slate-900 text-sm">Where can I order this service?</h4>
                        <p class="text-xs text-slate-500 mt-0.5">Manufactured locally at both Rockdale (438 Princes Hwy) and Riverwood (74A Belmore Rd).</p>
                    </div>
                    <a href="/quote?service={{ urlencode($service['title']) }}" class="px-5 py-2.5 rounded-xl font-bold text-xs bg-amber-500 hover:bg-amber-600 text-white shadow transition whitespace-nowrap">
                        Get a Free Quote &rarr;
                    </a>
                </div>

            </div>

            <!-- Right 4 Cols: Sidebar & Related Products -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Quote Box -->
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                    <h3 class="font-bold text-slate-900 text-base">Request a Free Specification & Quote</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Speak directly with an experienced signwriter or print estimator in Sydney.
                    </p>
                    <a href="/quote?service={{ urlencode($service['title']) }}" class="w-full text-center block py-3.5 px-4 rounded-xl font-bold text-xs bg-brand-600 hover:bg-brand-700 text-white shadow transition">
                        Start Custom Quote Request &rarr;
                    </a>
                    <div class="text-center text-xs text-slate-600 pt-2 border-t border-slate-100 space-y-1">
                        <div>Rockdale: <a href="tel:0280337339" class="font-bold text-slate-900">(02) 8033 7339</a></div>
                        <div>Riverwood: <a href="tel:0290076009" class="font-bold text-slate-900">(02) 9007 6009</a></div>
                    </div>
                </div>

                <!-- Other Service Pillars -->
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Other Services</h4>
                    <ul class="space-y-2 text-xs font-semibold text-slate-700">
                        <li><a href="/services/business-cards-flyers" class="hover:text-brand-600 block py-1">Business Cards & Stationery &rarr;</a></li>
                        <li><a href="/services/banners-posters-stickers" class="hover:text-brand-600 block py-1">Banners, Corflute & Stickers &rarr;</a></li>
                        <li><a href="/services/shop-signage" class="hover:text-brand-600 block py-1">Shopfront Signage & 3D Letters &rarr;</a></li>
                        <li><a href="/services/vehicle-branding" class="hover:text-brand-600 block py-1">Vehicle Wraps & Fleet Graphics &rarr;</a></li>
                        <li><a href="/services/custom-design" class="hover:text-brand-600 block py-1">Custom Design & Merchandise &rarr;</a></li>
                    </ul>
                </div>
            </div>

        </div>
    </div>

</x-layouts.app>
