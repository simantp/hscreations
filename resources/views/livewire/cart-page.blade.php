<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Shopping Cart</h1>
        <p class="text-sm text-slate-500 mt-1">Review your selected print specifications and quantities below.</p>
    </div>

    @if(empty($items))
        <div class="bg-white rounded-2xl border border-slate-200 p-16 text-center shadow-sm">
            <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-5 text-slate-400">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
            <h2 class="text-xl font-bold text-slate-800 mb-2">Your cart is currently empty</h2>
            <p class="text-sm text-slate-500 max-w-md mx-auto mb-6">
                Browse our range of business cards, banners, corflute signs, and stickers to get started.
            </p>
            <a href="/products" class="inline-flex items-center justify-center px-6 py-3 rounded-xl font-bold text-sm text-white bg-brand-600 hover:bg-brand-700 shadow-md transition">
                Browse All Products &rarr;
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            <!-- Items List -->
            <div class="lg:col-span-2 space-y-4">
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm divide-y divide-slate-100">
                    @foreach($items as $cartKey => $item)
                        <div class="p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5">
                            
                            <!-- Thumbnail & Title -->
                            <div class="flex items-center gap-4">
                                <img 
                                    src="{{ $item['image'] }}" 
                                    alt="{{ $item['product_name'] }}" 
                                    class="w-20 h-20 rounded-xl object-cover border border-slate-200 bg-slate-50 flex-shrink-0"
                                >
                                <div>
                                    <h3 class="font-bold text-sm sm:text-base text-slate-900">
                                        <a href="/products/{{ $item['category_slug'] }}/{{ $item['product_slug'] }}" class="hover:text-brand-600 transition">
                                            {{ $item['product_name'] }}
                                        </a>
                                    </h3>
                                    <div class="text-xs text-slate-600 mt-0.5">
                                        {{ $item['variant_name'] }}
                                    </div>
                                    @if(isset($item['attributes']['notes']))
                                        <div class="text-[11px] text-slate-500 italic mt-1">
                                            Notes: {{ $item['attributes']['notes'] }}
                                        </div>
                                    @endif
                                    <div class="text-xs text-brand-600 font-bold mt-1">
                                        ${{ number_format($item['price'], 2) }} each
                                    </div>
                                </div>
                            </div>

                            <!-- Quantity Controls & Line Total -->
                            <div class="flex items-center justify-between w-full sm:w-auto gap-6 sm:justify-end">
                                
                                <div class="flex items-center border-2 border-slate-300 rounded-lg overflow-hidden shadow-2xs">
                                    <button 
                                        type="button" 
                                        wire:click="updateQuantity('{{ $cartKey }}', {{ $item['quantity'] - 1 }})" 
                                        class="px-2.5 py-1 text-slate-600 hover:bg-slate-100 font-bold text-sm"
                                        aria-label="Decrease quantity"
                                    >
                                        -
                                    </button>
                                    <span class="w-10 text-center text-xs font-bold text-slate-900">
                                        {{ $item['quantity'] }}
                                    </span>
                                    <button 
                                        type="button" 
                                        wire:click="updateQuantity('{{ $cartKey }}', {{ $item['quantity'] + 1 }})" 
                                        class="px-2.5 py-1 text-slate-600 hover:bg-slate-100 font-bold text-sm"
                                        aria-label="Increase quantity"
                                    >
                                        +
                                    </button>
                                </div>

                                <div class="text-right">
                                    <span class="block font-black text-slate-900 text-base">
                                        ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                    </span>
                                    <button 
                                        type="button" 
                                        wire:click="removeItem('{{ $cartKey }}')" 
                                        class="text-[11px] text-red-600 hover:underline mt-0.5"
                                    >
                                        Remove
                                    </button>
                                </div>

                            </div>

                        </div>
                    @endforeach
                </div>

                <div class="flex justify-between items-center pt-2">
                    <a href="/products" class="text-xs font-bold text-brand-600 hover:underline flex items-center gap-1">
                        &larr; Continue Shopping
                    </a>
                    <button 
                        type="button" 
                        wire:click="clearCart" 
                        class="text-xs text-slate-400 hover:text-red-600 transition"
                    >
                        Empty Cart
                    </button>
                </div>
            </div>

            <!-- Order Summary Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6 sticky top-28">
                    <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3">Order Summary</h2>
                    
                    <div class="space-y-3 text-sm text-slate-600">
                        <div class="flex justify-between">
                            <span>Subtotal (Excl. GST):</span>
                            <span class="font-medium text-slate-900">${{ number_format($subtotalExGst, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Australian GST (10%):</span>
                            <span class="font-medium text-slate-900">${{ number_format($gst, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-xs text-slate-500 pt-1">
                            <span>Workshop Pickup:</span>
                            <span class="font-bold text-emerald-600">FREE</span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-200 flex justify-between items-baseline">
                        <span class="text-base font-bold text-slate-900">Total (Inc. GST):</span>
                        <span class="text-2xl font-black text-slate-900">${{ number_format($total, 2) }}</span>
                    </div>

                    <a 
                        href="/checkout" 
                        class="w-full py-4 px-6 rounded-xl font-bold text-white bg-brand-600 hover:bg-brand-700 shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 text-sm text-center"
                    >
                        Proceed to Checkout &rarr;
                    </a>

                    <!-- Local Pickup Info -->
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 space-y-1">
                        <span class="font-bold text-slate-800 block">Pick up free from:</span>
                        <div>• Rockdale (438 Princes Highway)</div>
                        <div>• Riverwood (74A Belmore Road)</div>
                    </div>
                </div>
            </div>

        </div>
    @endif
</div>
