<div>
    <!-- Hero / Category Header -->
    <div class="bg-slate-50 text-slate-900 py-12 px-4 sm:px-6 lg:px-8 border-b border-slate-200">
        <div class="max-w-7xl mx-auto">
            <!-- Breadcrumbs -->
            <nav class="flex items-center gap-2 text-xs text-slate-500 mb-4" aria-label="Breadcrumb">
                <a href="/" class="hover:text-brand-600 transition">Home</a>
                <span>/</span>
                @if($currentCategory)
                    <a href="/products" class="hover:text-brand-600 transition">Products</a>
                    <span>/</span>
                    <span class="text-brand-700 font-semibold">{{ $currentCategory->name }}</span>
                @else
                    <span class="text-brand-700 font-semibold">All Products</span>
                @endif
            </nav>

            <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-slate-900 mb-3">
                {{ $currentCategory ? $currentCategory->name : setting('catalog_title', 'Commercial Print & Signage Catalog') }}
            </h1>
            <p class="text-base text-slate-600 max-w-3xl leading-relaxed">
                {{ $currentCategory ? $currentCategory->description : setting('catalog_subtitle', 'High-impact business stationery, corflute site signs, retractable banners, shopfront fascias, and commercial vehicle graphics manufactured locally in Rockdale & Riverwood.') }}
            </p>
            
            <div class="mt-4 flex flex-wrap items-center gap-3 text-xs text-slate-700">
                <span class="inline-flex items-center gap-1.5 bg-white px-3 py-1.5 rounded-full border border-slate-200 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> 2 Sydney Workshops (Rockdale & Riverwood)
                </span>
                <span class="inline-flex items-center gap-1.5 bg-white px-3 py-1.5 rounded-full border border-slate-200 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span> Instant Online Pricing + Custom Sign Quotes
                </span>
                <span class="inline-flex items-center gap-1.5 bg-white px-3 py-1.5 rounded-full border border-slate-200 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> Standard 24–48h Turnaround Available
                </span>
            </div>
        </div>
    </div>

    <!-- Main Catalog Body -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            
            <!-- Sidebar Filters -->
            <aside class="space-y-6">
                <!-- Search Box -->
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <label for="catalog-search" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Search Catalog</label>
                    <div class="relative">
                        <input 
                            wire:model.live.debounce.300ms="search" 
                            id="catalog-search"
                            type="text" 
                            placeholder="e.g. corflute, matte, banner..." 
                            class="w-full pl-9 pr-3 py-2.5 text-sm rounded-lg border-2 border-slate-300 bg-white text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20"
                        >
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>

                <!-- Category Navigation -->
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Categories</h3>
                    <ul class="space-y-1.5 text-sm">
                        <li>
                            <button 
                                wire:click="selectCategory('')" 
                                class="w-full text-left px-3 py-2 rounded-lg font-medium transition flex items-center justify-between {{ empty($categorySlug) ? 'bg-brand-50 text-brand-700 font-bold' : 'text-slate-600 hover:bg-slate-50' }}"
                            >
                                <span>All Products</span>
                                <span class="text-xs text-slate-400">{{ $categories->sum('products_count') }}</span>
                            </button>
                        </li>
                        @foreach($categories as $cat)
                            <li>
                                <button 
                                    wire:click="selectCategory('{{ $cat->slug }}')" 
                                    class="w-full text-left px-3 py-2 rounded-lg font-medium transition flex items-center justify-between {{ $categorySlug === $cat->slug ? 'bg-brand-50 text-brand-700 font-bold' : 'text-slate-600 hover:bg-slate-50' }}"
                                >
                                    <span class="truncate">{{ $cat->name }}</span>
                                    <span class="text-xs text-slate-400">{{ $cat->products_count }}</span>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Product Type Filter -->
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Order Type</h3>
                    <div class="space-y-2 text-sm text-slate-700">
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="radio" wire:model.live="filterType" value="all" class="text-brand-600 focus:ring-brand-500">
                            <span>All items</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="radio" wire:model.live="filterType" value="instant" class="text-brand-600 focus:ring-brand-500">
                            <span>Instant online order</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="radio" wire:model.live="filterType" value="quote" class="text-brand-600 focus:ring-brand-500">
                            <span>Bespoke signage (custom quote)</span>
                        </label>
                    </div>
                </div>

                <!-- Workshop Quick Info Callout -->
                <div class="bg-amber-50 p-5 rounded-xl border border-amber-200 text-slate-800">
                    <h4 class="font-bold text-sm text-slate-900 mb-1 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-amber-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                        Local Pickup Available
                    </h4>
                    <p class="text-xs text-slate-600 leading-relaxed mb-3">
                        Collect your completed jobs free of charge directly from our Rockdale or Riverwood workshops.
                    </p>
                    <a href="/locations" class="text-xs font-bold text-amber-700 hover:text-amber-800 hover:underline">
                        Workshop opening hours & directions &rarr;
                    </a>
                </div>
            </aside>

            <!-- Product Grid Section -->
            <div class="lg:col-span-3 space-y-6">
                <!-- Sorting and Counter Bar -->
                <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-slate-600">
                    <div>
                        Showing <strong class="text-slate-900">{{ $products->count() }}</strong> products
                        @if($currentCategory)
                            in <span class="font-bold text-brand-600">{{ $currentCategory->name }}</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                        <label for="catalog-sort" class="text-xs text-slate-500 font-semibold whitespace-nowrap">Sort by:</label>
                        <select wire:model.live="sort" id="catalog-sort" class="text-sm rounded-lg border-slate-300 py-1.5 pl-3 pr-8 focus:border-brand-500 focus:ring-brand-500">
                            <option value="featured">Featured & Recommended</option>
                            <option value="price_asc">Price: Low to High</option>
                            <option value="price_desc">Price: High to Low</option>
                            <option value="name">Product Name (A-Z)</option>
                        </select>
                    </div>
                </div>

                <!-- Products Grid -->
                @if($products->isEmpty())
                    <div class="bg-white rounded-xl border border-slate-200 p-12 text-center">
                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800 mb-1">No products found</h3>
                        <p class="text-sm text-slate-500 mb-4">Try adjusting your category filter or search keywords.</p>
                        <button wire:click="selectCategory('')" class="inline-flex items-center px-4 py-2 text-sm font-semibold rounded-lg text-white bg-brand-600 hover:bg-brand-700">
                            View All Products
                        </button>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col group">
                                <!-- Image Container -->
                                <a href="/products/{{ $product->category->slug }}/{{ $product->slug }}" class="relative aspect-[4/3] bg-slate-100 overflow-hidden block">
                                    <img 
                                        src="{{ $product->primary_image }}" 
                                        alt="{{ $product->name }}" 
                                        loading="lazy" 
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                    >
                                    <!-- Badges -->
                                    <div class="absolute top-3 left-3 flex flex-col gap-1.5">
                                        @if($product->is_custom_quote_only)
                                            <span class="px-2.5 py-1 text-xs font-bold rounded-md bg-amber-500 text-white shadow">
                                                Custom Signage Quote
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 text-xs font-bold rounded-md bg-brand-600 text-white shadow">
                                                Instant Pricing
                                            </span>
                                        @endif
                                    </div>
                                </a>

                                <!-- Content -->
                                <div class="p-5 flex-1 flex flex-col justify-between">
                                    <div>
                                        <div class="text-xs font-semibold uppercase tracking-wider text-brand-600 mb-1">
                                            {{ $product->category->name }}
                                        </div>
                                        <h3 class="text-base font-bold text-slate-900 group-hover:text-brand-600 transition mb-2 line-clamp-2">
                                            <a href="/products/{{ $product->category->slug }}/{{ $product->slug }}">
                                                {{ $product->name }}
                                            </a>
                                        </h3>
                                        <p class="text-xs text-slate-500 leading-relaxed line-clamp-2 mb-4">
                                            {{ $product->short_description }}
                                        </p>
                                    </div>

                                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                                        <div>
                                            @if($product->is_custom_quote_only)
                                                <span class="text-xs text-slate-500 block">Site measure & quote</span>
                                                <span class="text-base font-extrabold text-amber-600">Custom Quote</span>
                                            @else
                                                <span class="text-xs text-slate-500 block">From (inc GST)</span>
                                                <span class="text-lg font-black text-slate-900">${{ number_format($product->base_price, 2) }}</span>
                                            @endif
                                        </div>

                                        <a 
                                            href="/products/{{ $product->category->slug }}/{{ $product->slug }}" 
                                            class="inline-flex items-center justify-center px-4 py-2 rounded-lg text-xs font-bold transition {{ $product->is_custom_quote_only ? 'bg-amber-50 text-amber-800 hover:bg-amber-100 border border-amber-200' : 'bg-brand-600 hover:bg-brand-700 text-white' }}"
                                        >
                                            {{ $product->is_custom_quote_only ? 'Request Quote' : 'Configure & Buy' }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
