<x-layouts.app 
    metaTitle="404 - Page Not Found | HS Creations"
    metaDescription="Look like you're lost. The page you are looking for is not available. Return to HS Creations Sydney for quality printing and signage.">

    <section class="bg-white min-h-[80vh] flex items-center justify-center py-12 md:py-20 px-4 select-none">
        <div class="max-w-2xl w-full mx-auto text-center flex flex-col items-center">
            
            <!-- Large Serif 404 Headline (Matches exact repo look) -->
            <h1 class="font-serif text-8xl sm:text-9xl md:text-[140px] font-black text-slate-950 tracking-tight leading-none">
                404
            </h1>

            <!-- Seamless Animated Illustration from html_t_p_65 repo -->
            <div class="w-full max-w-[420px] sm:max-w-[480px] my-2 transition duration-500 hover:scale-[1.02]">
                <img 
                    src="{{ asset('images/404-error.gif') }}" 
                    alt="Look like you're lost - 404 Error" 
                    class="w-full h-auto mx-auto object-contain block"
                    loading="eager"
                >
            </div>

            <!-- Error Headings (Exact copy & typography style from repo) -->
            <div class="space-y-2 mt-2">
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight">
                    Look like you're lost
                </h2>
                <p class="text-sm sm:text-base text-slate-500 font-light max-w-md mx-auto">
                    The page you are looking for is not available or has been moved.
                </p>
            </div>

            <!-- Quick Product Search Bar for HS Creations -->
            <form action="/products" method="GET" class="w-full max-w-md mt-6 relative">
                <div class="relative flex items-center">
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Search business cards, signs, banners, stickers..." 
                        class="w-full pl-11 pr-24 py-3 text-sm rounded-full border border-slate-300 focus:border-brand-600 focus:ring-2 focus:ring-brand-500/20 shadow-sm transition outline-none"
                    >
                    <svg class="w-4 h-4 text-slate-400 absolute left-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <button 
                        type="submit" 
                        class="absolute right-1.5 px-4 py-2 bg-slate-900 hover:bg-brand-600 text-white text-xs font-bold rounded-full transition shadow-sm"
                    >
                        Search
                    </button>
                </div>
            </form>

            <!-- Navigation Buttons (Pill-style matching repo) -->
            <div class="flex flex-wrap items-center justify-center gap-3 mt-6">
                <a 
                    href="/" 
                    class="inline-flex items-center justify-center px-8 py-3 rounded-full font-semibold text-sm text-white bg-brand-600 hover:bg-brand-700 shadow-md hover:shadow-brand-600/30 transition transform hover:-translate-y-0.5"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Go To Home
                </a>

                <a 
                    href="/products" 
                    class="inline-flex items-center justify-center px-8 py-3 rounded-full font-semibold text-sm text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition transform hover:-translate-y-0.5"
                >
                    Browse Catalog
                </a>

                <a 
                    href="/quote" 
                    class="inline-flex items-center justify-center px-8 py-3 rounded-full font-semibold text-sm text-orange-700 bg-orange-50 hover:bg-orange-100 border border-orange-200 transition transform hover:-translate-y-0.5"
                >
                    Request a Quote &rarr;
                </a>
            </div>

            <!-- Helpful Popular Categories for Sydney Print Customers -->
            <div class="mt-10 pt-6 border-t border-slate-100 w-full max-w-lg">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">
                    Looking for something specific?
                </p>
                <div class="flex flex-wrap justify-center gap-2">
                    <a href="/products/business-cards-flyers" class="text-xs font-medium text-slate-600 hover:text-brand-600 bg-slate-50 hover:bg-slate-100 px-3 py-1.5 rounded-full border border-slate-200 transition">
                        Business Cards
                    </a>
                    <a href="/products/banners-posters-stickers" class="text-xs font-medium text-slate-600 hover:text-brand-600 bg-slate-50 hover:bg-slate-100 px-3 py-1.5 rounded-full border border-slate-200 transition">
                        Corflute & Banners
                    </a>
                    <a href="/services/shop-signage" class="text-xs font-medium text-slate-600 hover:text-brand-600 bg-slate-50 hover:bg-slate-100 px-3 py-1.5 rounded-full border border-slate-200 transition">
                        Shopfront Signage
                    </a>
                    <a href="/services/vehicle-branding" class="text-xs font-medium text-slate-600 hover:text-brand-600 bg-slate-50 hover:bg-slate-100 px-3 py-1.5 rounded-full border border-slate-200 transition">
                        Vehicle Wraps
                    </a>
                    <a href="/contact" class="text-xs font-medium text-slate-600 hover:text-brand-600 bg-slate-50 hover:bg-slate-100 px-3 py-1.5 rounded-full border border-slate-200 transition">
                        Contact Workshop
                    </a>
                </div>
            </div>

            <!-- Workshop Contacts -->
            <div class="mt-6 text-xs text-slate-400">
                HS Creations &bull; Rockdale: <a href="tel:0280337339" class="text-slate-600 font-semibold hover:text-brand-600 hover:underline">(02) 8033 7339</a> &bull; Riverwood: <a href="tel:0290076009" class="text-slate-600 font-semibold hover:text-brand-600 hover:underline">(02) 9007 6009</a>
            </div>

        </div>
    </section>

</x-layouts.app>
