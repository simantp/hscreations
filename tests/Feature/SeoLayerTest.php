<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Category;
use App\Models\Product;
use App\Models\BlogPost;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SeoLayerTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_with_local_business_schema(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('HS CREATIONS', false);
        $response->assertSee('438 Princes Highway', false);
        $response->assertSee('74A Belmore Road', false);
        $response->assertSee('"@type": "PrintingService"', false);
    }

    public function test_locations_page_renders_with_st_george_suburbs(): void
    {
        $response = $this->get('/locations');
        $response->assertStatus(200);
        $response->assertSee('Rockdale Workshop', false);
        $response->assertSee('Riverwood Workshop', false);
        $response->assertSee('Kogarah', false);
        $response->assertSee('Hurstville', false);
        $response->assertSee('"@type": "FAQPage"', false);
    }

    public function test_sitemap_xml_returns_valid_xml(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml');
        $response->assertSee('<urlset', false);
        $response->assertSee('/locations</loc>', false);
        $response->assertSee('/products</loc>', false);
    }

    public function test_robots_txt_allows_ai_crawlers(): void
    {
        $robotsContent = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('User-agent: GPTBot', $robotsContent);
        $this->assertStringContainsString('User-agent: ClaudeBot', $robotsContent);
        $this->assertStringContainsString('User-agent: PerplexityBot', $robotsContent);
        $this->assertStringContainsString('Disallow: /checkout', $robotsContent);
        $this->assertStringContainsString('Disallow: /cart', $robotsContent);
    }

    public function test_llms_txt_exists_with_required_manifest(): void
    {
        $llmsContent = file_get_contents(public_path('llms.txt'));
        $this->assertStringContainsString('# HS Creations', $llmsContent);
        $this->assertStringContainsString('Rockdale', $llmsContent);
        $this->assertStringContainsString('Riverwood', $llmsContent);
        $this->assertStringContainsString('https://hscreations.com.au/products', $llmsContent);
    }
}
