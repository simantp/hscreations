<x-layouts.app 
    :metaTitle="'Track Order Status | Customer Portal | HS Creations Sydney'"
    :metaDescription="'Track your commercial print and signage order status, delivery tracking, and invoice details.'">

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center max-w-xl mx-auto mb-10">
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Order Tracking & Customer Portal</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">
                Enter your order reference number (e.g. HSC-202609-XXXX) and the email address used during checkout.
            </p>
        </div>

        <!-- Search Box -->
        <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm max-w-xl mx-auto mb-10">
            <form action="/account/orders" method="GET" class="space-y-4">
                <div>
                    <label for="track-order-num" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Order Number *</label>
                    <input 
                        type="text" 
                        id="track-order-num"
                        name="order_number" 
                        value="{{ request('order_number') }}" 
                        placeholder="e.g. HSC-20260914-XXXX" 
                        required 
                        class="w-full text-sm font-mono rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20"
                    >
                </div>
                <div>
                    <label for="track-email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Email Address *</label>
                    <input 
                        type="email" 
                        id="track-email"
                        name="email" 
                        value="{{ request('email') }}" 
                        placeholder="e.g. your@email.com.au" 
                        required 
                        class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20"
                    >
                </div>
                <button type="submit" class="w-full py-3.5 px-6 rounded-xl font-bold text-sm text-white bg-brand-600 hover:bg-brand-700 shadow transition">
                    Lookup Order Status &rarr;
                </button>
            </form>
        </div>

        @if(isset($order) && $order)
            <!-- Order Status Card -->
            <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm space-y-6">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-slate-100 gap-4">
                    <div>
                        <span class="text-xs text-slate-400">Order Reference</span>
                        <h2 class="text-xl font-black text-slate-900 font-mono">{{ $order->order_number }}</h2>
                        <span class="text-xs text-slate-500">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</span>
                    </div>
                    <div>
                        <span class="px-4 py-1.5 rounded-full text-xs font-bold uppercase {{ $order->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' }}">
                            Status: {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs text-slate-600">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <strong class="text-slate-900 block mb-1">Customer:</strong>
                        <div>{{ $order->customer_name }}</div>
                        <div>{{ $order->customer_email }}</div>
                        <div>{{ $order->customer_phone }}</div>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <strong class="text-slate-900 block mb-1">Delivery / Pickup:</strong>
                        <div class="font-bold text-brand-600">{{ ucwords(str_replace('_', ' ', $order->delivery_method)) }}</div>
                        <div>Total: <strong>${{ number_format($order->total, 2) }} AUD</strong> (Paid)</div>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold text-sm text-slate-900 mb-3">Order Items</h3>
                    <ul class="divide-y divide-slate-100 text-xs text-slate-700">
                        @foreach($order->items as $item)
                            <li class="py-2.5 flex justify-between">
                                <div>
                                    <strong class="text-slate-900">{{ $item->product_name }}</strong>
                                    <span class="text-slate-500 block text-[11px]">{{ $item->variant_name }} (Qty: {{ $item->quantity }})</span>
                                </div>
                                <span class="font-bold text-slate-900">${{ number_format($item->line_total, 2) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-between items-center text-xs">
                    <a href="/order-confirmation/{{ $order->order_number }}" class="text-brand-600 font-bold hover:underline">
                        View Printable Tax Invoice &rarr;
                    </a>
                </div>
            </div>
        @elseif(request()->has('order_number'))
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 text-center text-xs text-amber-800 max-w-xl mx-auto">
                No matching order found for <strong>{{ request('order_number') }}</strong> and email <strong>{{ request('email') }}</strong>. Please verify your details or contact us at info@hscreations.com.au.
            </div>
        @endif
    </div>

</x-layouts.app>
