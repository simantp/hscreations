<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Category;
use App\Models\Product;

class ProductCatalog extends Component
{
    public $categorySlug = null;
    public $filterType = 'all'; // all, instant, quote
    public $sort = 'featured'; // featured, price_asc, price_desc, name
    public $search = '';

    protected $queryString = [
        'categorySlug' => ['except' => null, 'as' => 'category'],
        'filterType' => ['except' => 'all', 'as' => 'type'],
        'sort' => ['except' => 'featured'],
        'search' => ['except' => ''],
    ];

    public function mount($categorySlug = null)
    {
        if ($categorySlug) {
            $category = Category::where('slug', $categorySlug)->first();
            if (!$category) {
                abort(404);
            }
            $this->categorySlug = $categorySlug;
        }
    }

    public function selectCategory($slug)
    {
        $this->categorySlug = $slug;
    }

    public function render()
    {
        $categories = Category::withCount('products')->orderBy('sort_order')->get();
        $currentCategory = $this->categorySlug ? Category::where('slug', $this->categorySlug)->first() : null;

        $query = Product::with(['category', 'images', 'variants'])
            ->where('status', 'published');

        if ($currentCategory) {
            $query->where('category_id', $currentCategory->id);
        }

        if ($this->filterType === 'instant') {
            $query->where('is_custom_quote_only', false);
        } elseif ($this->filterType === 'quote') {
            $query->where('is_custom_quote_only', true);
        }

        if (!empty($this->search)) {
            $term = '%' . $this->search . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                  ->orWhere('short_description', 'like', $term)
                  ->orWhere('description', 'like', $term);
            });
        }

        switch ($this->sort) {
            case 'price_asc':
                $query->orderBy('base_price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('base_price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->orderBy('is_custom_quote_only', 'asc')->orderBy('id', 'asc');
                break;
        }

        $products = $query->get();

        $metaTitle = $currentCategory
            ? ($currentCategory->meta_title ?? "{$currentCategory->name} | HS Creations Sydney")
            : 'Print & Signage Products Sydney | HS Creations Rockdale & Riverwood';

        $metaDescription = $currentCategory
            ? ($currentCategory->meta_description ?? "Order {$currentCategory->name} with fast local production in Rockdale & Riverwood.")
            : 'Browse custom business cards, corflute signs, banners, shopfront signage, stickers and vehicle branding. Instant online pricing and custom quotes.';

        return view('livewire.product-catalog', [
            'categories' => $categories,
            'currentCategory' => $currentCategory,
            'products' => $products,
        ])->layout('components.layouts.app', [
            'metaTitle' => $metaTitle,
            'metaDescription' => $metaDescription,
        ]);
    }
}
