<x-layouts.app 
    :metaTitle="setting('about_meta_title', 'About HS Creations | Sydney Signage & Commercial Print Specialists')"
    :metaDescription="setting('about_meta_description', 'Learn about HS Creations: independent Sydney print & sign manufacturer operating workshops in Rockdale and Riverwood. In-house flatbed UV, wide format, and certified installers.')">

    <!-- Header -->
    <div class="bg-slate-50 text-slate-900 py-14 px-4 sm:px-6 lg:px-8 border-b border-slate-200">
        <div class="max-w-7xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-3 py-1 rounded-full border border-brand-200">
                {{ setting('about_badge', 'Independent Sydney Manufacturer') }}
            </span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-slate-900 mt-4 mb-3">
                {{ setting('about_title', 'About HS Creations') }}
            </h1>
            <p class="text-sm sm:text-base text-slate-600 max-w-3xl leading-relaxed">
                {{ setting('about_subtitle', 'Operating from two dedicated facilities on Princes Highway, Rockdale and Belmore Road, Riverwood, we provide businesses with reliable print craftsmanship and certified signage installation.') }}
            </p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-16">
        
        <!-- Story Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-4">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-600">
                    {{ setting('about_story_badge', 'Local Craftsmanship') }}
                </span>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">
                    {{ setting('about_story_heading', 'Why Having Real Sydney Workshops Matters') }}
                </h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    {{ setting('about_story_p1', 'Too many online print sites are simply drop-shippers: virtual brokers who take your payment, outsource your job to large automated interstate trade hubs, and have no ability to troubleshoot color inconsistencies, verify card thickness, or help you meet a hard deadline.') }}
                </p>
                <p class="text-sm text-slate-600 leading-relaxed">
                    {{ setting('about_story_p2', 'At HS Creations, our printing presses and signage fabrication beds are right here in Rockdale and Riverwood. You can walk in, feel physical paper stocks, inspect printed color proofs, or discuss a multi-metre illuminated shopfront sign directly with the craftsperson who will build it.') }}
                </p>
                <div class="pt-2 flex gap-4 text-xs font-semibold text-slate-800">
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl">
                        <strong class="block text-brand-600 font-bold text-sm">{{ setting('about_point1_title', '100% Sydney Made') }}</strong>
                        {{ setting('about_point1_text', 'Local jobs and direct control') }}
                    </div>
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl">
                        <strong class="block text-brand-600 font-bold text-sm">{{ setting('about_point2_title', 'Dual Locations') }}</strong>
                        {{ setting('about_point2_text', 'Rockdale & Riverwood facilities') }}
                    </div>
                </div>
            </div>

            <div class="aspect-[4/3] rounded-3xl overflow-hidden bg-slate-100 border border-slate-200 shadow-md">
                <img src="{{ setting('about_story_image', 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1000&q=80') }}" alt="HS Creations Sydney Workshop Production" class="w-full h-full object-cover">
            </div>
        </div>

        <!-- In-House Machinery & Capabilities (E-E-A-T) -->
        <div class="bg-slate-50 rounded-3xl border border-slate-200 p-8 sm:p-12">
            <div class="max-w-3xl mb-10">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-600">
                    {{ setting('about_machinery_badge', 'Production Infrastructure') }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1 mb-2">
                    {{ setting('about_machinery_heading', 'Our In-House Machinery') }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-600">
                    {{ setting('about_machinery_subtitle', 'We continually invest in modern production hardware to deliver sharp resolution, reliable color calibration, and durable outdoor lifespan.') }}
                </p>
            </div>

            @php
                $machinery = setting('about_machinery_items', [
                    [
                        'code' => 'UV',
                        'title' => 'Direct-to-Substrate Flatbed UV Press',
                        'desc' => 'Prints directly onto 5mm corflute, 3mm ACM aluminium composite, foamex, acrylic, and timber boards with instant UV LED ink curing.',
                    ],
                    [
                        'code' => 'CNC',
                        'title' => 'Digital Contour Flatbed Cutter & Router',
                        'desc' => 'Camera-guided optical registration for precision die-cutting stickers to custom shapes, cutting 3D acrylic lettering, and folding composite trays.',
                    ],
                    [
                        'code' => '3M',
                        'title' => 'Temperature-Controlled Vehicle Bays',
                        'desc' => 'Clean indoor application facilities at Riverwood and Rockdale for dust-free cast vehicle wrap installations and window privacy frosting.',
                    ],
                ]);
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs text-slate-600">
                @foreach($machinery as $item)
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-lg mb-3">
                            {{ $item['code'] ?? 'HS' }}
                        </div>
                        <h3 class="text-sm font-bold text-slate-900">{{ $item['title'] ?? '' }}</h3>
                        <p class="leading-relaxed">
                            {{ $item['desc'] ?? '' }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Contact / Quote Box -->
        <div class="bg-slate-100 rounded-3xl text-slate-900 p-8 sm:p-12 flex flex-col sm:flex-row items-center justify-between gap-6 border border-slate-200 shadow-sm">
            <div class="space-y-1">
                <h3 class="text-2xl font-black text-slate-900">Visit Our Workshops or Meet on Site</h3>
                <p class="text-xs sm:text-sm text-slate-600">Pop into Rockdale on Princes Highway or Riverwood on Belmore Road to discuss your project.</p>
            </div>
            <div class="flex gap-4 flex-shrink-0">
                <a href="/contact" class="px-6 py-3 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs rounded-xl shadow-md transition">
                    Find Us on Google Maps
                </a>
                <a href="/quote" class="px-6 py-3 bg-white hover:bg-slate-50 text-slate-800 border border-slate-200 font-bold text-xs rounded-xl transition shadow-xs">
                    Request Online Quote
                </a>
            </div>
        </div>

    </div>

</x-layouts.app>
