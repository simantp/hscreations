<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Setting;
use Database\Seeders\IndustryCategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IndustryCategorySectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(IndustryCategorySeeder::class);
    }

    public function test_homepage_renders_products_by_industry_section(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Header check
        $response->assertSee('Products By Category', false);

        // Verify the 8 refined commercial sector cards
        $response->assertSee('Retail &amp; Shops', false);
        $response->assertSee('Corporate &amp; Office', false);
        $response->assertSee('Trades &amp; Construction', false);
        $response->assertSee('Real Estate', false);
        $response->assertSee('Events &amp; Expos', false);
        $response->assertSee('Fleet &amp; Transport', false);
        $response->assertSee('Schools &amp; Education', false);
        $response->assertSee('Hospitality &amp; Cafes', false);

        // Verify warm light slate theme background matching website theme
        $response->assertSee('bg-slate-100/80', false);

        // Verify chevron arrow path
        $response->assertSee('M9 5l7 7-7 7', false);
    }

    public function test_industry_category_link_resolves_to_catalog(): void
    {
        $response = $this->get('/products/real-estate-signs');
        $response->assertStatus(200);
        $response->assertSee('Real Estate Signs', false);

        $responseConstruction = $this->get('/products/construction-signs');
        $responseConstruction->assertStatus(200);
        $responseConstruction->assertSee('Construction Signs', false);
    }

    public function test_industry_section_can_be_disabled_via_settings(): void
    {
        Setting::set('industry_section_enabled', false, 'industry', 'boolean');

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertDontSee('Products By Category', false);
    }

    public function test_industry_section_supports_custom_theme_and_title(): void
    {
        Setting::set('industry_section_title', 'Sydney Signage Solutions by Sector', 'industry', 'text');
        Setting::set('industry_section_theme', 'dark', 'industry', 'text');

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Sydney Signage Solutions by Sector', false);
        $response->assertSee('bg-slate-900', false);
    }
}