<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_settings_helper_and_model_can_get_and_set_values(): void
    {
        Setting::set('test_brand', 'HS Creations Australia');
        $this->assertEquals('HS Creations Australia', setting('test_brand'));

        // Default fallback
        $this->assertEquals('Default Fallback', setting('unregistered_key', 'Default Fallback'));

        // Updating setting
        Setting::set('test_brand', 'HS Creations Sydney');
        $this->assertEquals('HS Creations Sydney', setting('test_brand'));
    }

    public function test_guest_is_redirected_from_manage_site_settings(): void
    {
        $response = $this->get('/admin/manage-site-settings');
        $response->assertRedirect('/admin/login');
    }

    public function test_authenticated_admin_can_access_manage_site_settings_page(): void
    {
        $admin = User::create([
            'name' => 'HS Admin',
            'email' => 'admin@hscreations.com.au',
            'password' => bcrypt('password'),
        ]);

        $response = $this->actingAs($admin)->get('/admin/manage-site-settings');
        $response->assertStatus(200);
        $response->assertSee('Site Settings &amp; SEO', false);
    }

    public function test_storefront_renders_dynamic_hero_and_announcement_bar(): void
    {
        Setting::set('announcement_enabled', '1');
        Setting::set('announcement_text', '🚀 Same-Day Sydney Signage Pickup Available');
        Setting::set('hero_heading', 'Bespoke Architectural Signage for Sydney');
        Setting::set('hero_subheading', 'St George Local Workshop Custom Fast Printing');

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Same-Day Sydney Signage Pickup Available');
        $response->assertSee('Bespoke Architectural Signage for Sydney');
        $response->assertSee('St George Local Workshop Custom Fast Printing');
    }

    public function test_announcement_bar_can_be_disabled(): void
    {
        Setting::set('announcement_enabled', '0');
        Setting::set('announcement_text', 'This Notice Must Be Hidden');

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertDontSee('This Notice Must Be Hidden');
    }

    public function test_global_seo_meta_tags_and_gsc_verification_render_from_settings(): void
    {
        Setting::set('seo_default_title', 'Custom SEO Title Sydney | HS Creations');
        Setting::set('seo_default_description', 'Custom meta description for testing Sydney print and signage.');
        Setting::set('seo_google_verification', 'google-site-verification-token-998877');

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Custom SEO Title Sydney | HS Creations');
        $response->assertSee('Custom meta description for testing Sydney print and signage.');
        $response->assertSee('google-site-verification-token-998877');
    }

    public function test_analytics_scripts_inject_when_configured(): void
    {
        Setting::set('analytics_ga4_id', 'G-TEST998877');
        Setting::set('custom_head_scripts', '<meta name="custom-test-tag" content="active">');

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('G-TEST998877');
        $response->assertSee('<meta name="custom-test-tag" content="active">', false);
    }

    public function test_robots_txt_and_llms_txt_render_from_settings(): void
    {
        Setting::set('robots_txt_custom', "User-agent: TestBot\nDisallow: /private-test\nAllow: /");
        Setting::set('llms_txt_custom', "# Test AI Manifesto\n> HS Creations Sydney Print & Signage.");

        $robots = $this->get('/robots.txt');
        $robots->assertStatus(200);
        $robots->assertHeader('Content-Type', 'text/plain; charset=utf-8');
        $robots->assertSee('User-agent: TestBot');
        $robots->assertSee('Disallow: /private-test');

        $llms = $this->get('/llms.txt');
        $llms->assertStatus(200);
        $llms->assertHeader('Content-Type', 'text/plain; charset=utf-8');
        $llms->assertSee('# Test AI Manifesto');
    }

    public function test_mid_page_promo_banner_can_be_toggled(): void
    {
        Setting::set('promo_banner_enabled', '1');
        Setting::set('promo_banner_title', 'Super Exclusive Builder Signage Deal');

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Super Exclusive Builder Signage Deal');

        Setting::set('promo_banner_enabled', '0');
        $response2 = $this->get('/');
        $response2->assertStatus(200);
        $response2->assertDontSee('Super Exclusive Builder Signage Deal');
    }

    public function test_footer_contents_are_fully_dynamic_and_configurable_from_settings(): void
    {
        Setting::set('footer_bio', 'Custom footer bio text for HS Creations testing.');
        Setting::set('footer_services_title', 'Custom Capabilities Hub');
        Setting::set('footer_services_links', [
            ['label' => 'Custom Fleet Decals', 'url' => '/custom-fleet'],
            ['label' => 'Gold Leaf Signage', 'url' => '/gold-leaf'],
        ]);
        Setting::set('footer_areas_title', 'Greater Sydney Express Coverage');
        Setting::set('footer_areas_suburbs', ['Botany 2019', 'Marrickville 2204', 'Mascot 2020']);
        Setting::set('footer_hours_title', 'Sydney Production Schedule');
        Setting::set('footer_hours_mon_fri', '7:00 AM – 6:00 PM');
        Setting::set('footer_payment_badges', ['EFTPOS', 'Direct Deposit', 'Bitcoin']);
        Setting::set('copyright_text', '© 2026 HS Creations Test Footer Rights Reserved.');
        Setting::set('footer_legal_links', [
            ['label' => 'Privacy Policy', 'url' => '/privacy'],
            ['label' => 'Terms of Trade', 'url' => '/terms'],
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);

        // Col 1
        $response->assertSee('Custom footer bio text for HS Creations testing.');

        // Col 2
        $response->assertSee('Custom Capabilities Hub');
        $response->assertSee('Custom Fleet Decals');
        $response->assertSee('/custom-fleet');
        $response->assertSee('Gold Leaf Signage');
        $response->assertSee('/gold-leaf');

        // Col 3
        $response->assertSee('Greater Sydney Express Coverage');
        $response->assertSee('Botany 2019');
        $response->assertSee('Marrickville 2204');
        $response->assertSee('Mascot 2020');

        // Col 4
        $response->assertSee('Sydney Production Schedule');
        $response->assertSee('7:00 AM – 6:00 PM');
        $response->assertSee('EFTPOS');
        $response->assertSee('Direct Deposit');
        $response->assertSee('Bitcoin');

        // Bottom Legal Bar
        $response->assertSee('© 2026 HS Creations Test Footer Rights Reserved.');
        $response->assertSee('Privacy Policy');
        $response->assertSee('/privacy');
        $response->assertSee('Terms of Trade');
        $response->assertSee('/terms');
    }
}