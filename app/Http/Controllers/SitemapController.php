<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\BlogPost;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $products = Product::where('status', 'published')->with('category')->get();
        $categories = Category::all();
        $posts = BlogPost::published()->get();

        $staticPages = [
            ['url' => url('/'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['url' => url('/products'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['url' => url('/services'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => url('/services/business-cards-flyers'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => url('/services/banners-posters-stickers'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => url('/services/shop-signage'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => url('/services/vehicle-branding'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => url('/services/custom-design'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => url('/locations'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['url' => url('/portfolio'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['url' => url('/blog'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['url' => url('/quote'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => url('/about'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['url' => url('/contact'), 'priority' => '0.8', 'changefreq' => 'monthly'],
        ];

        $xml = view('sitemap', compact('products', 'categories', 'posts', 'staticPages'))->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml',
        ]);
    }
}
