<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Checkout</h1>
        <p class="text-sm text-slate-500 mt-1">Finalize your delivery method, workshop pickup, and payment details.</p>
    </div>

    <form wire:submit.prevent="placeOrder">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            <!-- Left 2 Cols: Form Fields -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- 1. Contact Details -->
                <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
                    <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-brand-600 text-white flex items-center justify-center text-xs font-bold">1</span>
                        Contact & Invoice Details
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="co-name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Full Name / Business Name *</label>
                            <input type="text" wire:model="customerName" id="co-name" placeholder="e.g. John Smith / St George Dental" class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 placeholder:text-slate-400">
                            @error('customerName') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="co-email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Email for Tax Invoice & Proofs *</label>
                            <input type="email" wire:model="customerEmail" id="co-email" placeholder="e.g. john@business.com.au" class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 placeholder:text-slate-400">
                            @error('customerEmail') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="co-phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Mobile Phone (for pickup SMS notification) *</label>
                        <input type="text" wire:model="customerPhone" id="co-phone" placeholder="e.g. 0400 000 000" class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 placeholder:text-slate-400">
                        @error('customerPhone') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- 2. Delivery or Workshop Collection -->
                <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
                    <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-brand-600 text-white flex items-center justify-center text-xs font-bold">2</span>
                        Delivery or Collection Method
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Rockdale Pickup -->
                        <label class="p-4 rounded-xl border-2 cursor-pointer transition flex flex-col justify-between shadow-xs {{ $deliveryMethod === 'pickup_rockdale' ? 'border-brand-600 bg-brand-50/60 ring-2 ring-brand-600/25' : 'border-slate-300 bg-white hover:border-slate-400 hover:bg-slate-50/60' }}">
                            <div class="flex items-start justify-between">
                                <div>
                                    <div class="font-bold text-sm text-slate-900">Free Workshop Pickup</div>
                                    <div class="text-xs text-slate-600 font-medium">Rockdale (438 Princes Hwy)</div>
                                </div>
                                <input type="radio" wire:model.live="deliveryMethod" value="pickup_rockdale" class="h-4 w-4 text-brand-600 border-2 border-slate-400 focus:ring-brand-500 mt-1">
                            </div>
                            <div class="text-xs text-emerald-600 font-bold mt-2">FREE</div>
                        </label>

                        <!-- Riverwood Pickup -->
                        <label class="p-4 rounded-xl border-2 cursor-pointer transition flex flex-col justify-between shadow-xs {{ $deliveryMethod === 'pickup_riverwood' ? 'border-brand-600 bg-brand-50/60 ring-2 ring-brand-600/25' : 'border-slate-300 bg-white hover:border-slate-400 hover:bg-slate-50/60' }}">
                            <div class="flex items-start justify-between">
                                <div>
                                    <div class="font-bold text-sm text-slate-900">Free Workshop Pickup</div>
                                    <div class="text-xs text-slate-600 font-medium">Riverwood (74A Belmore Rd)</div>
                                </div>
                                <input type="radio" wire:model.live="deliveryMethod" value="pickup_riverwood" class="h-4 w-4 text-brand-600 border-2 border-slate-400 focus:ring-brand-500 mt-1">
                            </div>
                            <div class="text-xs text-emerald-600 font-bold mt-2">FREE</div>
                        </label>

                        <!-- Standard Courier -->
                        <label class="p-4 rounded-xl border-2 cursor-pointer transition flex flex-col justify-between shadow-xs {{ $deliveryMethod === 'courier_standard' ? 'border-brand-600 bg-brand-50/60 ring-2 ring-brand-600/25' : 'border-slate-300 bg-white hover:border-slate-400 hover:bg-slate-50/60' }}">
                            <div class="flex items-start justify-between">
                                <div>
                                    <div class="font-bold text-sm text-slate-900">Sydney Standard Courier</div>
                                    <div class="text-xs text-slate-500">Tracked door-to-door (1–2 days)</div>
                                </div>
                                <input type="radio" wire:model.live="deliveryMethod" value="courier_standard" class="h-4 w-4 text-brand-600 border-2 border-slate-400 focus:ring-brand-500 mt-1">
                            </div>
                            <div class="text-xs text-slate-800 font-bold mt-2">$15.00 AUD</div>
                        </label>

                        <!-- Express Courier -->
                        <label class="p-4 rounded-xl border-2 cursor-pointer transition flex flex-col justify-between shadow-xs {{ $deliveryMethod === 'courier_express' ? 'border-brand-600 bg-brand-50/60 ring-2 ring-brand-600/25' : 'border-slate-300 bg-white hover:border-slate-400 hover:bg-slate-50/60' }}">
                            <div class="flex items-start justify-between">
                                <div>
                                    <div class="font-bold text-sm text-slate-900">Express Priority Courier</div>
                                    <div class="text-xs text-slate-500">Same-day dispatch upon print completion</div>
                                </div>
                                <input type="radio" wire:model.live="deliveryMethod" value="courier_express" class="h-4 w-4 text-brand-600 border-2 border-slate-400 focus:ring-brand-500 mt-1">
                            </div>
                            <div class="text-xs text-slate-800 font-bold mt-2">$25.00 AUD</div>
                        </label>
                    </div>

                    <!-- Delivery Address Fields (Shown only if courier chosen) -->
                    @if(in_array($deliveryMethod, ['courier_standard', 'courier_express']))
                        <div class="pt-4 border-t border-slate-100 space-y-4">
                            <h3 class="text-sm font-bold text-slate-800">Australian Delivery Address</h3>
                            
                            <div>
                                <label for="addr-line1" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Street Address *</label>
                                <input type="text" wire:model="line1" id="addr-line1" placeholder="e.g. Suite 4, 128 Railway Parade" class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 placeholder:text-slate-400">
                                @error('line1') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label for="addr-suburb" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Suburb *</label>
                                    <input type="text" wire:model="suburb" id="addr-suburb" placeholder="e.g. Kogarah" class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 placeholder:text-slate-400">
                                    @error('suburb') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label for="addr-state" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">State *</label>
                                    <select wire:model="state" id="addr-state" class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">
                                        <option value="NSW">NSW</option>
                                        <option value="VIC">VIC</option>
                                        <option value="QLD">QLD</option>
                                        <option value="WA">WA</option>
                                        <option value="SA">SA</option>
                                        <option value="TAS">TAS</option>
                                        <option value="ACT">ACT</option>
                                        <option value="NT">NT</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="addr-postcode" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Postcode *</label>
                                    <input type="text" wire:model="postcode" id="addr-postcode" placeholder="e.g. 2217" class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 placeholder:text-slate-400">
                                    @error('postcode') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- 3. Payment Method (Stripe AU) -->
                <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
                    <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-brand-600 text-white flex items-center justify-center text-xs font-bold">3</span>
                        Payment Details (Stripe AU)
                    </h2>

                    <div class="p-5 rounded-2xl border-2 border-slate-200 bg-slate-50 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                Stripe 256-bit Encrypted Card Payment
                            </span>
                            <div class="flex gap-2">
                                <span class="text-[11px] font-bold px-2 py-0.5 bg-white border border-slate-300 rounded shadow-2xs">Visa</span>
                                <span class="text-[11px] font-bold px-2 py-0.5 bg-white border border-slate-300 rounded shadow-2xs">Mastercard</span>
                                <span class="text-[11px] font-bold px-2 py-0.5 bg-white border border-slate-300 rounded shadow-2xs">AMEX</span>
                            </div>
                        </div>

                        <!-- Mock Credit Card Form for Test Simulation -->
                        <div class="bg-white p-5 rounded-xl border-2 border-slate-300 shadow-xs space-y-3.5">
                            <div>
                                <label for="card-num" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Card Number (Sandbox Test Mode)</label>
                                <input type="text" id="card-num" readonly value="•••• •••• •••• 4242" class="w-full bg-slate-50/70 text-xs font-mono font-bold rounded-lg border-2 border-slate-300 px-3.5 py-2.5 text-slate-800 shadow-2xs focus:outline-none">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="card-exp" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Expiry Date</label>
                                    <input type="text" id="card-exp" readonly value="12 / 28" class="w-full bg-slate-50/70 text-xs font-mono font-bold rounded-lg border-2 border-slate-300 px-3.5 py-2.5 text-slate-800 shadow-2xs focus:outline-none">
                                </div>
                                <div>
                                    <label for="card-cvc" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">CVC Code</label>
                                    <input type="text" id="card-cvc" readonly value="•••" class="w-full bg-slate-50/70 text-xs font-mono font-bold rounded-lg border-2 border-slate-300 px-3.5 py-2.5 text-slate-800 shadow-2xs focus:outline-none">
                                </div>
                            </div>
                        </div>
                        <p class="text-xs text-slate-600 flex items-center gap-1.5 font-medium">
                            <span class="text-emerald-600 font-bold">✓</span> Test sandbox mode active. Your transaction will process and generate an official order invoice.
                        </p>
                    </div>

                    <div>
                        <label for="co-notes" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Order Notes or PO Number (Optional)</label>
                        <textarea wire:model="customerNotes" id="co-notes" rows="2" placeholder="e.g. Attn: Marcus / Invoice PO-8832" class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 placeholder:text-slate-400"></textarea>
                    </div>
                </div>

            </div>

            <!-- Right Col: Order Summary & Place Order -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6 sticky top-28">
                    <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3">Order Items ({{ count($items) }})</h2>

                    <div class="space-y-3 max-h-72 overflow-y-auto divide-y divide-slate-100 text-xs text-slate-600 pr-1">
                        @foreach($items as $item)
                            <div class="pt-2 flex justify-between items-start">
                                <div>
                                    <strong class="text-slate-800">{{ $item['product_name'] }}</strong>
                                    <div class="text-[11px] text-slate-500">{{ $item['variant_name'] }}</div>
                                    <div class="text-[11px] text-brand-600">Qty: {{ $item['quantity'] }}</div>
                                </div>
                                <div class="font-bold text-slate-900 text-right">
                                    ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-slate-200 pt-4 space-y-2.5 text-xs text-slate-600">
                        <div class="flex justify-between">
                            <span>Subtotal (Excl. GST):</span>
                            <span class="font-medium text-slate-900">${{ number_format($grandTotal - $gst, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Australian GST (10%):</span>
                            <span class="font-medium text-slate-900">${{ number_format($gst, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Delivery / Collection:</span>
                            <span class="font-bold text-slate-900">
                                {{ $shipping > 0 ? '$' . number_format($shipping, 2) : 'FREE PICKUP' }}
                            </span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-200 flex justify-between items-baseline">
                        <span class="text-base font-bold text-slate-900">Total (AUD):</span>
                        <span class="text-2xl font-black text-slate-900">${{ number_format($grandTotal, 2) }}</span>
                    </div>

                    <button 
                        type="submit" 
                        class="w-full py-4 px-6 rounded-xl font-bold text-white bg-brand-600 hover:bg-brand-700 shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 text-sm text-center"
                    >
                        Place Order & Pay ${{ number_format($grandTotal, 2) }}
                    </button>

                    <div class="text-[11px] text-slate-400 text-center leading-relaxed">
                        By placing your order you agree to our Australian commercial print terms and artwork approval standards.
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>
