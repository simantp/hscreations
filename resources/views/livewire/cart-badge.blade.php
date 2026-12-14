<div>
    <a href="/cart" class="relative inline-flex items-center gap-2 p-2.5 rounded-lg text-slate-700 hover:text-brand-600 hover:bg-slate-100 transition group" aria-label="View Shopping Cart">
        <svg class="w-6 h-6 text-slate-700 group-hover:text-brand-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
        </svg>
        @if($count > 0)
            <span 
                wire:key="cart-badge-{{ $count }}" 
                class="animate-badge-pop absolute -top-1 -right-1 bg-brand-600 text-white text-xs font-black rounded-full h-5 w-5 flex items-center justify-center shadow"
            >
                {{ $count }}
            </span>
            <span class="hidden md:inline font-bold text-sm text-slate-900 group-hover:text-brand-600 transition-colors">
                ${{ number_format($total, 2) }}
            </span>
        @endif
    </a>
</div>
