<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\CartService;

class CartBadge extends Component
{
    protected $listeners = ['cartUpdated' => '$refresh'];

    public function render(CartService $cartService)
    {
        return view('livewire.cart-badge', [
            'count' => $cartService->count(),
            'total' => $cartService->getTotal(),
        ]);
    }
}
