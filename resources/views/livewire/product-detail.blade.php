<div>
    <x-slot name="schema">
        <script type="application/ld+json">
        {!! $jsonLd !!}
        </script>
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "BreadcrumbList",
          "itemListElement": [
            {
              "@type": "ListItem",
              "position": 1,
              "name": "Home",
              "item": "{{ url('/') }}"
            },
            {
              "@type": "ListItem",
              "position": 2,
              "name": "{{ $product->category->name }}",
              "item": "{{ url('/products/' . $product->category->slug) }}"
            },
            {
              "@type": "ListItem",
              "position": 3,
              "name": "{{ $product->name }}",
              "item": "{{ url()->current() }}"
            }
          ]
        }
        </script>
    </x-slot>

    <!-- Breadcrumb Bar -->
    <div class="bg-white border-b border-slate-200 py-3 px-4 sm:px-6 lg:px-8 text-xs text-slate-500">
        <div class="max-w-7xl mx-auto flex items-center gap-2">
            <a href="/" class="hover:text-brand-600">Home</a>
            <span>/</span>
            <a href="/products" class="hover:text-brand-600">Products</a>
            <span>/</span>
            <a href="/products/{{ $product->category->slug }}" class="hover:text-brand-600">{{ $product->category->name }}</a>
            <span>/</span>
            <span class="text-slate-800 font-semibold truncate">{{ $product->name }}</span>
        </div>
    </div>

    <!-- Product Configuration Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            
            <!-- Product Gallery & Trust Badges -->
            <div class="space-y-6">
                <div class="aspect-[4/3] bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm relative">
                    <img 
                        src="{{ $product->primary_image }}" 
                        alt="{{ $product->name }}" 
                        class="w-full h-full object-cover"
                    >
                    @if($product->is_custom_quote_only)
                        <span class="absolute top-4 left-4 px-3 py-1.5 rounded-lg text-xs font-bold bg-amber-500 text-white shadow">
                            Custom Signage Fabrication
                        </span>
                    @else
                        <span class="absolute top-4 left-4 px-3 py-1.5 rounded-lg text-xs font-bold bg-brand-600 text-white shadow">
                            Commercial Print Quality
                        </span>
                    @endif
                </div>

                <!-- Workshop Trust Panel -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-brand-100 text-brand-700 flex items-center justify-center flex-shrink-0 font-black text-sm">
                            2x
                        </div>
                        <div class="text-xs">
                            <span class="font-bold text-slate-900 block mb-0.5">Sydney Workshops</span>
                            <span class="text-slate-500">Pickup free at Rockdale or Riverwood.</span>
                        </div>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0 font-bold text-sm">
                            ✓
                        </div>
                        <div class="text-xs">
                            <span class="font-bold text-slate-900 block mb-0.5">Australian Standard</span>
                            <span class="text-slate-500">UV stabilized inks & premium stocks.</span>
                        </div>
                    </div>
                </div>

                <!-- Artwork Specifications Box -->
                <div class="bg-blue-50/70 border border-blue-200 rounded-xl p-5 text-slate-800">
                    <h4 class="font-bold text-sm text-blue-950 mb-2 flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Artwork Submission Guidelines
                    </h4>
                    <ul class="text-xs text-blue-900 space-y-1 list-disc list-inside">
                        <li>Supply high-res PDF with fonts converted to outlines / curves.</li>
                        <li>Standard <strong>3mm bleed</strong> required on all edges with trim crop marks.</li>
                        <li>Colour profile: <strong>CMYK</strong> (convert RGB/Pantone for accurate color).</li>
                        <li>Minimum image resolution: <strong>300 DPI</strong> at 100% scale.</li>
                    </ul>
                </div>
            </div>

            <!-- Product Details & Interactive Variant Configurator -->
            <div class="space-y-6">
                <div>
                    <div class="inline-block text-xs font-bold uppercase tracking-wider text-brand-600 bg-brand-50 px-2.5 py-1 rounded-md mb-2">
                        {{ $product->category->name }}
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mb-3">
                        {{ $product->name }}
                    </h1>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        {{ $product->short_description }}
                    </p>
                </div>

                @if($product->is_custom_quote_only)
                    <!-- Custom Quote Banner for Bespoke Products -->
                    <div class="p-6 rounded-2xl bg-amber-50 border-2 border-amber-200 space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-amber-500 text-white flex items-center justify-center font-bold text-lg">
                                !
                            </div>
                            <div>
                                <h3 class="font-bold text-amber-900 text-base">Custom Fabrication & Installation Required</h3>
                                <p class="text-xs text-amber-800">
                                    Every shopfront and vehicle branding project requires custom measurements, materials, and on-site fitting.
                                </p>
                            </div>
                        </div>
                        <p class="text-xs text-slate-700 leading-relaxed">
                            Our team provides complimentary site measurement and quote visits across Rockdale, Riverwood, Hurstville, Kogarah, and Greater Sydney.
                        </p>
                        <a 
                            href="/quote?service={{ urlencode($product->name) }}" 
                            class="w-full flex items-center justify-center gap-2 py-3.5 px-6 rounded-xl font-bold text-white bg-amber-500 hover:bg-amber-600 shadow-md hover:shadow-lg transition text-sm"
                        >
                            Request Free Measure & Quote Online &rarr;
                        </a>
                        <div class="text-center text-xs text-slate-500">
                            Or call directly: <a href="tel:0280337339" class="font-bold text-slate-800">(02) 8033 7339</a>
                        </div>
                    </div>
                @else
                    <!-- Variant Selector & Live Pricing Box -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6">
                        
                        <!-- Variant Radio Pills -->
                        @if($product->variants->isNotEmpty())
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">
                                    Select Option / Quantity:
                                </label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach($product->variants as $variant)
                                        <button 
                                            type="button"
                                            wire:click="selectVariant({{ $variant->id }})"
                                            class="text-left p-3.5 rounded-xl border-2 transition relative flex flex-col justify-between {{ $selectedVariantId == $variant->id ? 'border-brand-600 bg-brand-50/60 ring-2 ring-brand-600/25 shadow-xs' : 'border-slate-300 hover:border-slate-400 bg-white hover:bg-slate-50/50 shadow-2xs' }}"
                                        >
                                            <div class="font-bold text-sm text-slate-900 mb-1">
                                                {{ $variant->name }}
                                            </div>
                                            @if($variant->attributes)
                                                <div class="text-xs text-slate-500 mb-2">
                                                    @foreach($variant->attributes as $key => $val)
                                                        <span class="inline-block mr-2">{{ ucfirst($key) }}: <strong class="text-slate-700">{{ $val }}</strong></span>
                                                    @endforeach
                                                </div>
                                            @endif
                                            <div class="text-sm font-extrabold text-brand-700">
                                                ${{ number_format($variant->price, 2) }} <span class="text-[10px] text-slate-500 font-normal">inc GST</span>
                                            </div>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Quantity Selector -->
                        <div class="flex items-center gap-4 pt-2">
                            <label for="product-qty" class="text-xs font-bold uppercase tracking-wider text-slate-500">Order Sets:</label>
                            <div class="flex items-center border-2 border-slate-300 rounded-lg overflow-hidden bg-white shadow-2xs">
                                <button 
                                    type="button" 
                                    wire:click="$set('quantity', {{ max(1, $quantity - 1) }})" 
                                    class="px-3 py-1.5 text-slate-600 hover:bg-slate-100 font-bold text-sm"
                                >
                                    -
                                </button>
                                <input 
                                    type="number" 
                                    id="product-qty"
                                    wire:model.live="quantity" 
                                    min="1" 
                                    class="w-14 text-center border-0 p-1 text-sm font-bold text-slate-900 focus:ring-0"
                                >
                                <button 
                                    type="button" 
                                    wire:click="$set('quantity', {{ $quantity + 1 }})" 
                                    class="px-3 py-1.5 text-slate-600 hover:bg-slate-100 font-bold text-sm"
                                >
                                    +
                                </button>
                            </div>
                        </div>

                        <!-- Artwork / Notes Input -->
                        <div>
                            <label for="artwork-notes" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                                Artwork Instructions or Notes (Optional):
                            </label>
                            <textarea 
                                wire:model="artworkNotes" 
                                id="artwork-notes"
                                rows="2" 
                                placeholder="e.g. Please check logo resolution; artwork emailed to info@hscreations.com.au" 
                                class="w-full text-xs rounded-lg border-2 border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20"
                            ></textarea>
                        </div>

                        <!-- Live Price Calculation & Add to Cart -->
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <div class="flex justify-between items-baseline mb-1">
                                <span class="text-sm font-medium text-slate-600">Total Price:</span>
                                <span class="text-2xl font-black text-slate-900">
                                    ${{ number_format($totalPrice, 2) }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center text-xs text-slate-500 mb-4">
                                <span>Includes Australian GST (10%):</span>
                                <span class="font-medium">${{ number_format($gstAmount, 2) }}</span>
                            </div>

                            <button 
                                type="button" 
                                wire:click="addToCart" 
                                class="btn-tactile w-full py-3.5 px-6 rounded-xl font-bold text-white bg-brand-600 hover:bg-brand-700 shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 text-sm"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                Add to Cart — ${{ number_format($totalPrice, 2) }}
                            </button>

                            @if($addedToCartMessage)
                                <div 
                                    wire:key="added-msg-{{ time() }}" 
                                    class="step-entrance mt-3 p-3 bg-emerald-50 border border-emerald-200 rounded-lg text-emerald-800 text-xs flex items-center justify-between shadow-xs"
                                >
                                    <span class="flex items-center gap-1.5 font-medium">
                                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Added to cart successfully!
                                    </span>
                                    <a href="/cart" class="font-bold underline hover:text-emerald-950 transition-colors">View Cart &rarr;</a>
                                </div>
                            @endif
                        </div>

                    </div>
                @endif

                <!-- Turnaround Info -->
                <div class="border-t border-slate-200 pt-6 space-y-3 text-xs text-slate-600">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-slate-800">Dispatch / Pickup:</span>
                        <span>2–4 business days standard. Express same-day/next-day turnaround available on request.</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-slate-800">Collection Points:</span>
                        <span>Rockdale (438 Princes Hwy) or Riverwood (74A Belmore Rd).</span>
                    </div>
                </div>

            </div>

        </div>

        <!-- Long Description / SEO Content Section -->
        <div class="mt-16 bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900 mb-4">Product Specifications & Overview</h2>
            <div class="prose prose-slate max-w-none text-sm leading-relaxed">
                <p>{{ $product->description }}</p>
            </div>
        </div>

        <!-- Customer Reviews for this Product / Location -->
        @if($product->reviews->isNotEmpty())
            <div class="mt-12">
                <h3 class="text-xl font-bold text-slate-900 mb-6 flex items-center gap-2">
                    <span>Verified Customer Feedback</span>
                    <span class="text-xs bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full font-bold">5.0 ★ Google Reviews</span>
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($product->reviews as $rev)
                        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-sm text-slate-900">{{ $rev->customer_name }}</span>
                                <span class="text-xs text-amber-500 font-bold">★★★★★</span>
                            </div>
                            <span class="text-xs text-slate-400 block">{{ $rev->suburb }}</span>
                            <p class="text-xs text-slate-600 leading-relaxed italic">
                                "{{ $rev->body }}"
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>
