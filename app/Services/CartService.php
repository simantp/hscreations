<?php

namespace App\Services;

use App\Models\ProductVariant;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected string $sessionKey = 'hscreations_cart';

    public function getItems(): array
    {
        return Session::get($this->sessionKey, []);
    }

    public function add(int $variantId, int $quantity = 1, array $customAttributes = [], ?string $artworkPath = null): array
    {
        $variant = ProductVariant::with('product.images')->findOrFail($variantId);
        $cart = $this->getItems();

        $cartKey = 'variant_' . $variantId;

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'variant_id' => $variant->id,
                'product_id' => $variant->product_id,
                'product_name' => $variant->product->name,
                'product_slug' => $variant->product->slug,
                'category_slug' => $variant->product->category->slug ?? 'all',
                'variant_name' => $variant->name,
                'price' => (float) $variant->price, // AUD Inc GST
                'quantity' => $quantity,
                'image' => $variant->product->primary_image,
                'attributes' => array_merge($variant->attributes ?? [], $customAttributes),
                'artwork_path' => $artworkPath,
            ];
        }

        Session::put($this->sessionKey, $cart);
        return $cart;
    }

    public function updateQuantity(string $cartKey, int $quantity): array
    {
        $cart = $this->getItems();

        if (isset($cart[$cartKey])) {
            if ($quantity <= 0) {
                unset($cart[$cartKey]);
            } else {
                $cart[$cartKey]['quantity'] = $quantity;
            }
            Session::put($this->sessionKey, $cart);
        }

        return $cart;
    }

    public function remove(string $cartKey): array
    {
        $cart = $this->getItems();

        if (isset($cart[$cartKey])) {
            unset($cart[$cartKey]);
            Session::put($this->sessionKey, $cart);
        }

        return $cart;
    }

    public function clear(): void
    {
        Session::forget($this->sessionKey);
    }

    public function count(): int
    {
        $count = 0;
        foreach ($this->getItems() as $item) {
            $count += $item['quantity'];
        }
        return $count;
    }

    /**
     * Total amount in AUD (including GST)
     */
    public function getTotal(): float
    {
        $total = 0.00;
        foreach ($this->getItems() as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return round($total, 2);
    }

    /**
     * Australian GST component included (Total / 11)
     */
    public function getGst(): float
    {
        return round($this->getTotal() / 11, 2);
    }

    /**
     * Net subtotal excluding GST
     */
    public function getSubtotalExGst(): float
    {
        return round($this->getTotal() - $this->getGst(), 2);
    }
}
