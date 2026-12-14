<x-layouts.app 
    :metaTitle="setting('portfolio_meta_title', 'Recent Completed Signage & Print Projects Sydney | HS Creations Portfolio')"
    :metaDescription="setting('portfolio_meta_description', 'Explore recent vehicle wraps, 3D shopfront signs, lightboxes, banners, and print projects delivered across Rockdale, Riverwood, Hurstville and Sydney.')">

    <!-- Header -->
    <div class="bg-slate-50 text-slate-900 py-14 px-4 sm:px-6 lg:px-8 border-b border-slate-200">
        <div class="max-w-7xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-3 py-1 rounded-full border border-brand-200">
                {{ setting('portfolio_badge', 'Sydney Work Showcase') }}
            </span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-slate-900 mt-4 mb-3">
                {{ setting('portfolio_title', 'Completed Print & Signage Projects') }}
            </h1>
            <p class="text-sm sm:text-base text-slate-600 max-w-3xl leading-relaxed">
                {{ setting('portfolio_subtitle', 'Take a look through our recent installations and finished commercial print jobs delivered across Rockdale, Riverwood, St George, and Greater Sydney.') }}
            </p>
        </div>
    </div>

    <!-- Portfolio Gallery with Alpine Filter -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16" x-data="{ tab: 'all' }">
        
        <!-- Filter Tabs -->
        <div class="flex flex-wrap items-center justify-center gap-2 mb-12">
            <button @click="tab = 'all'" :class="tab === 'all' ? 'bg-brand-600 text-white font-bold' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50'" class="px-5 py-2 rounded-xl text-xs transition shadow-sm">
                All Projects
            </button>
            <button @click="tab = 'shopfront'" :class="tab === 'shopfront' ? 'bg-brand-600 text-white font-bold' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50'" class="px-5 py-2 rounded-xl text-xs transition shadow-sm">
                Shopfront & Lightboxes
            </button>
            <button @click="tab = 'vehicles'" :class="tab === 'vehicles' ? 'bg-brand-600 text-white font-bold' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50'" class="px-5 py-2 rounded-xl text-xs transition shadow-sm">
                Vehicle Wraps & Fleets
            </button>
            <button @click="tab = 'banners'" :class="tab === 'banners' ? 'bg-brand-600 text-white font-bold' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50'" class="px-5 py-2 rounded-xl text-xs transition shadow-sm">
                Banners & Corflute
            </button>
            <button @click="tab = 'stationery'" :class="tab === 'stationery' ? 'bg-brand-600 text-white font-bold' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50'" class="px-5 py-2 rounded-xl text-xs transition shadow-sm">
                Cards & Stationery
            </button>
        </div>

        <!-- Projects Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            @php
                $projects = setting('portfolio_projects', [
                    [
                        'category' => 'shopfront',
                        'title' => '3D Fabricated Illuminated Retail Storefront',
                        'suburb' => 'Kogarah NSW',
                        'materials' => '3D Acrylic Letters, Samsung LED Halo Backlit, 3mm ACM Fascia',
                        'desc' => 'Complete storefront renovation including removal of old plywood sign, installation of 6-metre anthracite grey composite panels, and energy-efficient 3D warm-white LED letters.',
                        'image' => 'https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'category' => 'vehicles',
                        'title' => 'Electrical Fleet Van Graphics & One-Way Vision',
                        'suburb' => 'Riverwood NSW',
                        'materials' => 'Avery Dennison Cast Vinyl, UV Gloss Laminate, Perforated Rear Vision',
                        'desc' => 'Branding for three commercial trade vans. Precision applied at our Riverwood workshop with zero seams and bubble-free installation.',
                        'image' => 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'category' => 'banners',
                        'title' => 'Site Safety & Builder Corflute Campaign',
                        'suburb' => 'Rockdale NSW',
                        'materials' => '5mm Fluted Polypropylene, UV Outdoor Inks, Brass Corner Eyelets',
                        'desc' => 'Batch of 150 site safety signs and builder marketing boards for a multi-dwelling construction site on Princes Highway.',
                        'image' => 'https://images.unsplash.com/photo-1541888946425-d0fbb186c5f7?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'category' => 'shopfront',
                        'title' => 'Medical Clinic Window Frosting & Privacy Manifestation',
                        'suburb' => 'Hurstville NSW',
                        'materials' => 'Dusted Crystal Etched Film, AS 1428 Safety Band',
                        'desc' => 'Fitted across 12 consultation rooms and reception partition glass for privacy compliance, computer-cut with the clinic logo.',
                        'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'category' => 'banners',
                        'title' => 'Convention Centre Retractable Roll-Up Banners',
                        'suburb' => 'Sydney ICC / Darling Harbour',
                        'materials' => '850x2000mm Anti-Curl Satin Blockout, Teardrop Chrome Base',
                        'desc' => 'Exhibition presentation banners manufactured with vivid colour fidelity, packed in padded carry bags with 24-hour turnaround.',
                        'image' => 'https://images.unsplash.com/photo-1542744094-3a31f272c490?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'category' => 'stationery',
                        'title' => 'Luxury Velvet Matte Business Cards with Spot UV',
                        'suburb' => 'Sydney CBD & St George',
                        'materials' => '450gsm Deluxe Artboard, Velvet Cello, Raised Gloss UV Varnish',
                        'desc' => 'Corporate rebrand stationery package with heavy tactile contrast between the soft matte velvet base and the high-gloss raised logo.',
                        'image' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=800&q=80',
                    ],
                ]);
            @endphp

            @foreach($projects as $item)
                <div 
                    x-show="tab === 'all' || tab === '{{ $item['category'] ?? 'shopfront' }}'" 
                    class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col group"
                >
                    <div class="aspect-[4/3] bg-slate-100 overflow-hidden relative">
                        <img src="{{ $item['image'] ?? '' }}" alt="{{ $item['title'] ?? '' }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-3 left-3 px-2.5 py-1 text-[11px] font-bold rounded-md bg-white/90 backdrop-blur text-slate-800 border border-slate-200/80 shadow-sm">
                            📍 {{ $item['suburb'] ?? 'Sydney' }}
                        </span>
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-brand-600 block">{{ $item['materials'] ?? '' }}</span>
                            <h3 class="font-bold text-base text-slate-900 mt-1">{{ $item['title'] ?? '' }}</h3>
                            <p class="text-xs text-slate-600 leading-relaxed mt-2">{{ $item['desc'] ?? '' }}</p>
                        </div>
                        <div class="pt-3 border-t border-slate-100">
                            <a href="/quote" class="text-xs font-bold text-brand-600 hover:text-brand-700 hover:underline">
                                Request similar signage &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        <!-- Custom Quote CTA -->
        <div class="mt-16 bg-slate-100 text-slate-900 rounded-3xl p-8 sm:p-12 text-center max-w-3xl mx-auto border border-slate-200 shadow-sm">
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mb-3">Have a Similar Project in Mind?</h2>
            <p class="text-sm text-slate-600 mb-6">
                Our Sydney estimators provide free site surveys, material samples, and transparent itemized pricing.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="/quote" class="px-8 py-3.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm rounded-xl shadow-md transition">
                    Request Custom Quote Online
                </a>
                <a href="tel:0280337339" class="px-8 py-3.5 bg-white hover:bg-slate-50 text-slate-800 border border-slate-200 font-bold text-sm rounded-xl transition shadow-xs">
                    Call (02) 8033 7339
                </a>
            </div>
        </div>

    </div>

</x-layouts.app>
