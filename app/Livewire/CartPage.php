<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\CartService;

class CartPage extends Component
{
    public function updateQuantity(string $cartKey, int $qty, CartService $cartService)
    {
        $cartService->updateQuantity($cartKey, $qty);
        $this->dispatch('cartUpdated');
    }

    public function removeItem(string $cartKey, CartService $cartService)
    {
        $cartService->remove($cartKey);
        $this->dispatch('cartUpdated');
    }

    public function clearCart(CartService $cartService)
    {
        $cartService->clear();
        $this->dispatch('cartUpdated');
    }

    public function render(CartService $cartService)
    {
        return view('livewire.cart-page', [
            'items' => $cartService->getItems(),
            'total' => $cartService->getTotal(),
            'gst' => $cartService->getGst(),
            'subtotalExGst' => $cartService->getSubtotalExGst(),
            'itemCount' => $cartService->count(),
        ])->layout('components.layouts.app', [
            'metaTitle' => 'Your Shopping Cart | HS Creations Sydney',
            'metaDescription' => 'Review your order items, customize quantities, and proceed to checkout for fast Sydney pickup or delivery.',
        ]);
    }
}
