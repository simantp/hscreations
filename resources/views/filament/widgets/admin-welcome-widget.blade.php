<x-filament-widgets::widget>
    <div class="relative overflow-hidden rounded-2xl bg-white text-slate-900 border border-slate-200/80 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] transition-all duration-300 hover:shadow-[0_8px_30px_-4px_rgba(0,0,0,0.08)]">
        {{-- Subtle Brand Accent Gradient Borderline --}}
        <div class="h-1 w-full bg-gradient-to-r from-[#C8102E] via-red-500 to-[#f37021]"></div>

        <div class="p-6 sm:p-7">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                {{-- Left: Greeting & Operational Status --}}
                <div class="space-y-3.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50/80 border border-emerald-200/70 px-3 py-1 text-xs font-semibold text-emerald-700 shadow-2xs">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                            </span>
                            Live Storefront Online
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-50 border border-slate-200/70 px-3 py-1 text-xs font-medium text-slate-600 shadow-2xs">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Sydney AEST: <span class="font-semibold text-slate-700">{{ $sydneyTime }}</span>
                        </span>
                    </div>

                    <div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 flex items-center gap-2">
                            <span>{{ $greeting }},</span>
                            <span class="text-[#C8102E] font-black">{{ $userName }}</span>
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl leading-relaxed">
                            Commercial Print, Signage & Vehicle Wrap Command Center • Rockdale & Riverwood Production Units
                        </p>
                    </div>

                    {{-- Dynamic Quick Stats Badges with micro-hover physics --}}
                    <div class="flex flex-wrap items-center gap-2.5 pt-1">
                        <a href="/admin/quote-requests" class="group inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-amber-50/90 hover:bg-amber-100/90 border border-amber-200/80 text-amber-900 text-xs font-semibold transition-all duration-150 hover:shadow-2xs active:scale-95">
                            <span class="flex h-2 w-2 rounded-full bg-amber-500"></span>
                            <span>{{ $pendingQuotes }} Pending Estimates</span>
                            <svg class="w-3 h-3 text-amber-600 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                        <a href="/admin/orders" class="group inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-sky-50/90 hover:bg-sky-100/90 border border-sky-200/80 text-sky-900 text-xs font-semibold transition-all duration-150 hover:shadow-2xs active:scale-95">
                            <span class="flex h-2 w-2 rounded-full bg-sky-500"></span>
                            <span>{{ $activeOrders }} Active Production Orders</span>
                            <svg class="w-3 h-3 text-sky-600 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>

                {{-- Right: Interactive Quick Actions Launchpad --}}
                <div class="flex flex-col sm:flex-row lg:flex-col xl:flex-row gap-2 shrink-0">
                    <a href="/admin/quote-requests/create" 
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#C8102E] hover:bg-[#a60c23] px-4 py-2.5 text-xs font-bold text-white shadow-xs transition-all duration-150 hover:shadow-md hover:-translate-y-0.5 active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        New Quote
                    </a>

                    <a href="/admin/products/create" 
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-white hover:bg-slate-50 px-4 py-2.5 text-xs font-bold text-slate-800 border border-slate-200/90 hover:border-slate-300 shadow-2xs transition-all duration-150 hover:shadow-xs hover:-translate-y-0.5 active:scale-95">
                        <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        Add Product
                    </a>

                    <a href="/admin/manage-site-settings" 
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-white hover:bg-slate-50 px-4 py-2.5 text-xs font-bold text-slate-700 border border-slate-200/90 hover:border-slate-300 shadow-2xs transition-all duration-150 hover:shadow-xs hover:-translate-y-0.5 active:scale-95">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Site Settings
                    </a>

                    <a href="/" target="_blank" 
                       class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-slate-50 hover:bg-slate-100 px-3.5 py-2.5 text-xs font-semibold text-slate-700 border border-slate-200/90 hover:text-slate-900 transition-all duration-150 active:scale-95">
                        <span>Live Site</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
