<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CartService;
use Livewire\Livewire;
use App\Livewire\CheckoutPage;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_place_order_and_redirect_to_confirmation(): void
    {
        $category = Category::create([
            'name' => 'Stickers',
            'slug' => 'stickers',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Custom Die-Cut Stickers',
            'slug' => 'custom-die-cut-stickers',
            'base_price' => 45.00,
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'name' => '100 Pack 50mm',
            'sku' => 'STK-50',
            'price' => 45.00,
        ]);

        $cartService = new CartService();
        $cartService->add($variant->id, 2); // $90 total inc GST

        Livewire::test(CheckoutPage::class)
            ->set('customerName', 'Sarah Connor')
            ->set('customerEmail', 'sarah@example.com')
            ->set('customerPhone', '0412345678')
            ->set('deliveryMethod', 'pickup_riverwood')
            ->call('placeOrder')
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Sarah Connor',
            'customer_email' => 'sarah@example.com',
            'delivery_method' => 'pickup_riverwood',
            'total' => 90.00,
            'payment_status' => 'paid_stripe_test',
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_name' => 'Custom Die-Cut Stickers',
            'quantity' => 2,
            'unit_price' => 45.00,
        ]);

        $this->assertEquals(0, $cartService->count());
    }
}
