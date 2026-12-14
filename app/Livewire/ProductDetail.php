<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CartService;

class ProductDetail extends Component
{
    public $productSlug;
    public $categorySlug;
    public $selectedVariantId;
    public $quantity = 1;
    public $artworkNotes = '';
    public $addedToCartMessage = false;

    public function mount($categorySlug, $productSlug)
    {
        $this->categorySlug = $categorySlug;
        $this->productSlug = $productSlug;

        $product = Product::with(['variants', 'images', 'category', 'reviews'])
            ->where('slug', $productSlug)
            ->firstOrFail();

        if ($product->category && $product->category->slug !== $categorySlug) {
            abort(404);
        }

        $firstVariant = $product->variants->first();
        if ($firstVariant) {
            $this->selectedVariantId = $firstVariant->id;
        }
    }

    public function selectVariant($variantId)
    {
        $this->selectedVariantId = $variantId;
        $this->addedToCartMessage = false;
    }

    public function addToCart(CartService $cartService)
    {
        if (!$this->selectedVariantId) {
            return;
        }

        $customAttrs = [];
        if (!empty($this->artworkNotes)) {
            $customAttrs['notes'] = $this->artworkNotes;
        }

        $cartService->add((int) $this->selectedVariantId, (int) $this->quantity, $customAttrs);

        $this->dispatch('cartUpdated');
        $this->addedToCartMessage = true;
    }

    public function render()
    {
        $product = Product::with(['variants', 'images', 'category', 'reviews'])
            ->where('slug', $this->productSlug)
            ->firstOrFail();

        $selectedVariant = $product->variants->firstWhere('id', $this->selectedVariantId) ?? $product->variants->first();

        // Calculate price and GST
        $unitPrice = $selectedVariant ? (float) $selectedVariant->price : (float) $product->base_price;
        $totalPrice = $unitPrice * $this->quantity;
        $gstAmount = round($totalPrice / 11, 2);

        // JSON-LD Product Schema
        $productSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'image' => $product->primary_image,
            'description' => strip_tags($product->short_description ?? $product->description),
            'sku' => $selectedVariant->sku ?? $product->sku ?? ('HSC-' . $product->id),
            'brand' => [
                '@type' => 'Brand',
                'name' => 'HS Creations'
            ],
            'offers' => [
                '@type' => 'Offer',
                'priceCurrency' => 'AUD',
                'price' => number_format($unitPrice, 2, '.', ''),
                'priceValidUntil' => date('Y-12-31'),
                'availability' => 'https://schema.org/InStock',
                'url' => url()->current(),
                'seller' => [
                    '@type' => 'Organization',
                    'name' => 'HS Creations'
                ]
            ]
        ];

        return view('livewire.product-detail', [
            'product' => $product,
            'selectedVariant' => $selectedVariant,
            'unitPrice' => $unitPrice,
            'totalPrice' => $totalPrice,
            'gstAmount' => $gstAmount,
            'jsonLd' => json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT),
        ])->layout('components.layouts.app', [
            'metaTitle' => $product->meta_title ?? "{$product->name} | HS Creations Sydney",
            'metaDescription' => $product->meta_description ?? $product->short_description,
            'ogImage' => $product->primary_image,
        ]);
    }
}
