<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductUploadAndHeroSliderTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_primary_image_resolves_local_upload_path(): void
    {
        $category = Category::create([
            'name' => 'Signage',
            'slug' => 'signage',
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Custom Shopfront Sign',
            'slug' => 'custom-shopfront-sign',
            'base_price' => 250.00,
            'status' => 'published',
        ]);

        // Add local upload product image
        ProductImage::create([
            'product_id' => $product->id,
            'path' => 'products/shopfront-test.jpg',
            'alt_text' => 'Custom Shopfront Sign Sydney',
            'sort_order' => 0,
        ]);

        $this->assertStringContainsString('uploads/products/shopfront-test.jpg', $product->primary_image);
    }

    public function test_homepage_renders_hero_slider_with_interval_and_slides(): void
    {
        Setting::set('hero_images', ['hero/hero-slide-1.jpg', 'hero/hero-slide-2.jpg'], 'hero', 'json');
        Setting::set('hero_slide_interval', 5, 'hero', 'text');

        $response = $this->get('/');
        $response->assertStatus(200);

        // Check slider elements
        $response->assertSee('hero/hero-slide-1.jpg', false);
        $response->assertSee('interval: 5000', false);
        $response->assertSee('In-House Manufacturing', false);
    }

    public function test_uploads_disk_is_properly_configured(): void
    {
        $disk = Storage::disk('uploads');
        $this->assertNotNull($disk);
        $this->assertEquals('/uploads/test.jpg', $disk->url('test.jpg'));
    }

    public function test_homepage_renders_individual_callout_badges_for_each_hero_slide(): void
    {
        Setting::set('hero_slides', [
            [
                'image' => 'hero/custom-slide-1.jpg',
                'title' => 'Custom Metal Fabrications',
                'subtitle' => 'Laser Cut Precision',
                'description' => 'Precision laser cut signs for Sydney commercial buildings.',
            ],
            [
                'image' => 'hero/custom-slide-2.jpg',
                'title' => 'Fleet Vehicle Wraps',
                'subtitle' => 'Drive-In Bay 2',
                'description' => 'High durability vinyl wraps for commercial fleets.',
            ],
        ], 'hero', 'json');

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Custom Metal Fabrications', false);
        $response->assertSee('Laser Cut Precision', false);
        $response->assertSee('Fleet Vehicle Wraps', false);
        $response->assertSee('Drive-In Bay 2', false);
    }
}
