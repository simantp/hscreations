<x-layouts.app :metaTitle="'Order Confirmation ' . $order->order_number . ' | HS Creations'">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        
        <!-- Header Banner -->
        <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-10 shadow-sm mb-8 text-center">
            <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-2">Order Confirmed & Paid!</h1>
            <p class="text-sm text-slate-600 max-w-lg mx-auto">
                Thank you for your order, <strong>{{ $order->customer_name }}</strong>. Your print production has been queued at our Sydney facilities.
            </p>
            <div class="mt-4 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 font-mono font-bold text-sm text-brand-700">
                <span>Order No:</span> {{ $order->order_number }}
            </div>
        </div>

        <!-- Tax Invoice Details -->
        <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-10 shadow-sm space-y-8 print:border-none print:shadow-none">
            
            <!-- Invoice Meta Header -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-slate-200 gap-4">
                <div>
                    <h2 class="text-xl font-black text-slate-900">Tax Invoice & Order Details</h2>
                    <span class="text-xs text-slate-500">Date: {{ $order->created_at->format('d M Y, h:i A') }}</span>
                </div>
                <div class="flex gap-3">
                    <button onclick="window.print()" class="px-4 py-2 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        Print Tax Invoice
                    </button>
                </div>
            </div>

            <!-- 2-Column Info Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs text-slate-600">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 space-y-1">
                    <strong class="text-slate-900 block text-sm mb-1">Customer / Invoiced To:</strong>
                    <div>{{ $order->customer_name }}</div>
                    <div>{{ $order->customer_email }}</div>
                    <div>{{ $order->customer_phone }}</div>
                </div>

                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 space-y-1">
                    <strong class="text-slate-900 block text-sm mb-1">Collection / Delivery:</strong>
                    @if($order->delivery_method === 'pickup_rockdale')
                        <div class="text-brand-700 font-bold">Free Workshop Pickup — Rockdale</div>
                        <div class="text-slate-500">438 Princes Highway, Rockdale NSW 2216</div>
                        <div class="text-[11px] text-slate-400">Tel: (02) 8033 7339</div>
                    @elseif($order->delivery_method === 'pickup_riverwood')
                        <div class="text-brand-700 font-bold">Free Workshop Pickup — Riverwood</div>
                        <div class="text-slate-500">74A Belmore Road, Riverwood NSW 2210</div>
                        <div class="text-[11px] text-slate-400">Tel: (02) 9007 6009</div>
                    @else
                        <div class="text-brand-700 font-bold">Courier Delivery:</div>
                        @if($order->shippingAddress)
                            <div>{{ $order->shippingAddress->full_address }}</div>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Items Table -->
            <div>
                <h3 class="text-sm font-bold text-slate-900 mb-3">Line Items</h3>
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                            <tr>
                                <th class="p-3 font-bold">Item Description</th>
                                <th class="p-3 font-bold text-center">Qty</th>
                                <th class="p-3 font-bold text-right">Unit Price</th>
                                <th class="p-3 font-bold text-right">Total (AUD)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="p-3">
                                        <strong class="text-slate-900">{{ $item->product_name }}</strong>
                                        <span class="block text-slate-500 text-[11px]">{{ $item->variant_name }}</span>
                                    </td>
                                    <td class="p-3 text-center text-slate-700">{{ $item->quantity }}</td>
                                    <td class="p-3 text-right text-slate-700">${{ number_format($item->unit_price, 2) }}</td>
                                    <td class="p-3 text-right font-bold text-slate-900">${{ number_format($item->line_total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Financials Breakdown -->
            <div class="flex justify-end pt-4">
                <div class="w-full sm:w-72 space-y-2 text-xs text-slate-600">
                    <div class="flex justify-between">
                        <span>Subtotal (Excl. GST):</span>
                        <span class="font-medium text-slate-900">${{ number_format($order->total - $order->gst, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Australian GST (10%):</span>
                        <span class="font-medium text-slate-900">${{ number_format($order->gst, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Shipping / Collection:</span>
                        <span class="font-bold text-slate-900">
                            {{ $order->shipping_amount > 0 ? '$' . number_format($order->shipping_amount, 2) : 'FREE' }}
                        </span>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-slate-200 text-sm font-black text-slate-900">
                        <span>Total Paid (AUD):</span>
                        <span class="text-brand-700">${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-200 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-4">
                <div>
                    Payment Status: <span class="font-bold text-emerald-600 uppercase">Paid (Stripe AU)</span>
                </div>
                <a href="/products" class="px-5 py-2.5 rounded-lg text-white font-bold bg-brand-600 hover:bg-brand-700 transition">
                    Continue Browsing Products &rarr;
                </a>
            </div>

        </div>

    </div>
</x-layouts.app>
