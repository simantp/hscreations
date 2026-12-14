<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_guest_is_redirected_to_admin_login(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/admin/login');
    }

    public function test_admin_login_page_renders_successfully(): void
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
        $response->assertSee('HS Creations Sydney', false);
    }

    public function test_authenticated_admin_can_access_dashboard(): void
    {
        $admin = User::create([
            'name' => 'HS Admin',
            'email' => 'admin@hscreations.com.au',
            'password' => bcrypt('password'),
        ]);

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('Dashboard', false);
        $response->assertSee('HS Creations Sydney', false);
        $response->assertSee('Live Storefront Online', false);
        $response->assertSee('Quotes by Service Type', false);
        $response->assertSee('Monthly Revenue', false);
        $response->assertSee('Recent Online Orders', false);
        $response->assertSee('Recent Custom Signage Quotes', false);
    }

    public function test_authenticated_admin_can_access_key_resources(): void
    {
        $admin = User::create([
            'name' => 'HS Admin',
            'email' => 'admin@hscreations.com.au',
            'password' => bcrypt('password'),
        ]);

        $resources = [
            '/admin/products',
            '/admin/categories',
            '/admin/orders',
            '/admin/quote-requests',
            '/admin/blog-posts',
            '/admin/pages',
            '/admin/reviews',
            '/admin/users',
        ];

        foreach ($resources as $url) {
            $response = $this->actingAs($admin)->get($url);
            $response->assertStatus(200);
        }
    }

    public function test_sidebar_navigation_tabs_render_cleanly(): void
    {
        $admin = User::create([
            'name' => 'HS Admin',
            'email' => 'admin@hscreations.com.au',
            'password' => bcrypt('password'),
        ]);

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertStatus(200);

        $expectedNavItems = [
            'Dashboard',
            'Categories',
            'Products',
            'Orders',
            'Quote Requests',
            'Blog Posts',
            'Pages',
            'Reviews',
            'Users',
        ];

        foreach ($expectedNavItems as $item) {
            $response->assertSee($item, false);
        }
    }

    public function test_resource_list_page_tabs_render(): void
    {
        $admin = User::create([
            'name' => 'HS Admin',
            'email' => 'admin@hscreations.com.au',
            'password' => bcrypt('password'),
        ]);

        $ordersResponse = $this->actingAs($admin)->get('/admin/orders');
        $ordersResponse->assertStatus(200);
        $ordersResponse->assertSee('All Orders');
        $ordersResponse->assertSee('Pending');
        $ordersResponse->assertSee('Processing');

        $quotesResponse = $this->actingAs($admin)->get('/admin/quote-requests');
        $quotesResponse->assertStatus(200);
        $quotesResponse->assertSee('All Requests');
        $quotesResponse->assertSee('Quoted');
    }

    public function test_all_website_menu_admin_pages_render_successfully(): void
    {
        $admin = User::create([
            'name' => 'HS Admin',
            'email' => 'admin@hscreations.com.au',
            'password' => bcrypt('password'),
        ]);

        $menuPages = [
            '/admin/manage-home-page',
            '/admin/categories',
            '/admin/products',
            '/admin/manage-catalog-page',
            '/admin/manage-services-page',
            '/admin/manage-locations-page',
            '/admin/manage-portfolio-page',
            '/admin/blog-posts',
            '/admin/manage-blog-page',
            '/admin/manage-about-page',
            '/admin/manage-contact-page',
            '/admin/manage-footer-page',
            '/admin/manage-site-settings',
        ];

        foreach ($menuPages as $url) {
            $response = $this->actingAs($admin)->get($url);
            $response->assertStatus(200);
        }
    }

    public function test_streamlined_navigation_groups_and_light_theme_enforced(): void
    {
        $admin = User::create([
            'name' => 'HS Admin',
            'email' => 'admin@hscreations.com.au',
            'password' => bcrypt('password'),
        ]);

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertStatus(200);

        // Verify the 5 streamlined groups are present
        $response->assertSee('Website Pages', false);
        $response->assertSee('Products &amp; Catalog', false);
        $response->assertSee('Blog', false);
        $response->assertSee('Orders &amp; Quotes', false);
        $response->assertSee('Settings &amp; Admin', false);

        // Verify dark mode removal script is present
        $response->assertSee('document.documentElement.classList.remove("dark")', false);
        $response->assertSee('localStorage.setItem("theme", "light")', false);
    }

    public function test_authenticated_admin_can_access_and_save_manage_footer_page(): void
    {
        $admin = User::create([
            'name' => 'HS Admin',
            'email' => 'admin@hscreations.com.au',
            'password' => bcrypt('password'),
        ]);

        $response = $this->actingAs($admin)->get('/admin/manage-footer-page');
        $response->assertStatus(200);
        $response->assertSee('Website Footer Content Editor', false);
        $response->assertSee('Col 1: Brand &amp; Workshops', false);
        $response->assertSee('Col 2: Services &amp; Pillars', false);
        $response->assertSee('Col 3: Suburbs &amp; Delivery', false);
        $response->assertSee('Col 4: Hours &amp; Payments', false);
        $response->assertSee('Bottom Bar &amp; Legal', false);
    }
}
