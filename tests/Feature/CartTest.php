<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_add_item_to_cart_and_calculate_australian_gst(): void
    {
        $category = Category::create([
            'name' => 'Business Cards',
            'slug' => 'business-cards',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Premium Matte Cards',
            'slug' => 'premium-matte-cards',
            'base_price' => 49.00,
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'name' => '500 Cards',
            'sku' => 'BC-500',
            'price' => 69.00,
            'attributes' => ['quantity' => '500'],
        ]);

        $cartService = new CartService();
        $cartService->add($variant->id, 2);

        $this->assertEquals(2, $cartService->count());
        $this->assertEquals(138.00, $cartService->getTotal());
        
        // In Australia, 10% GST is included: $138 / 11 = $12.55
        $this->assertEquals(12.55, $cartService->getGst());
        $this->assertEquals(125.45, $cartService->getSubtotalExGst());
    }

    public function test_can_update_quantity_and_remove_from_cart(): void
    {
        $category = Category::create([
            'name' => 'Banners',
            'slug' => 'banners',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Pull Up Banner',
            'slug' => 'pull-up-banner',
            'base_price' => 129.00,
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'name' => 'Standard Base',
            'sku' => 'PUB-STD',
            'price' => 129.00,
        ]);

        $cartService = new CartService();
        $cartService->add($variant->id, 1);

        $cartKey = 'variant_' . $variant->id;
        $cartService->updateQuantity($cartKey, 3);
        $this->assertEquals(3, $cartService->count());
        $this->assertEquals(387.00, $cartService->getTotal());

        $cartService->remove($cartKey);
        $this->assertEquals(0, $cartService->count());
        $this->assertEquals(0.00, $cartService->getTotal());
    }
}
