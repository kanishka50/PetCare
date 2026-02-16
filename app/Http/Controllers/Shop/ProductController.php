<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display the product catalog.
     */
    public function index(Request $request): View
    {
        $query = Product::where('is_active', true)
            ->inStock() // Uses scope that checks variants
            ->with(['category', 'activeVariants', 'primaryImage']);

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by price range (based on variant prices)
        if ($request->filled('min_price')) {
            $minPrice = $request->min_price;
            $query->whereHas('activeVariants', function ($q) use ($minPrice) {
                $q->where('price', '>=', $minPrice);
            });
        }
        if ($request->filled('max_price')) {
            $maxPrice = $request->max_price;
            $query->whereHas('activeVariants', function ($q) use ($maxPrice) {
                $q->where('price', '<=', $maxPrice);
            });
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                // Sort by minimum variant price
                $query->addSelect(['min_variant_price' => ProductVariant::selectRaw('MIN(price)')
                    ->whereColumn('product_id', 'products.id')
                    ->where('is_active', true)
                ])->orderBy('min_variant_price', 'asc');
                break;
            case 'price_high':
                // Sort by maximum variant price
                $query->addSelect(['max_variant_price' => ProductVariant::selectRaw('MAX(price)')
                    ->whereColumn('product_id', 'products.id')
                    ->where('is_active', true)
                ])->orderBy('max_variant_price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'popular':
                // Sort by total stock across variants
                $query->addSelect(['total_stock' => ProductVariant::selectRaw('SUM(stock_quantity)')
                    ->whereColumn('product_id', 'products.id')
                    ->where('is_active', true)
                ])->orderBy('total_stock', 'desc');
                break;
            default:
                $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();

        // Get categories for filter sidebar
        $categories = Category::where('is_active', true)
            ->withCount(['products' => function ($q) {
                $q->where('is_active', true)->inStock();
            }])
            ->orderBy('display_order')
            ->get();

        // Get price range from variants
        $priceRange = [
            'min' => ProductVariant::whereHas('product', fn($q) => $q->where('is_active', true))
                ->where('is_active', true)->min('price') ?? 0,
            'max' => ProductVariant::whereHas('product', fn($q) => $q->where('is_active', true))
                ->where('is_active', true)->max('price') ?? 10000,
        ];

        return view('shop.products.index', compact('products', 'categories', 'priceRange'));
    }

    /**
     * Display a single product.
     */
    public function show(Product $product): View
    {
        // Ensure product is active
        if (!$product->is_active) {
            abort(404);
        }

        $product->load(['category', 'brand', 'activeVariants', 'primaryImage', 'images']);

        // Get related products (same category)
        $relatedProducts = Product::where('is_active', true)
            ->inStock()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['category', 'activeVariants', 'primaryImage'])
            ->take(4)
            ->get();

        // Get product reviews (not reported)
        $reviews = $product->reviews()
            ->notReported()
            ->with('customer')
            ->latest()
            ->paginate(5);

        return view('shop.products.show', compact('product', 'relatedProducts', 'reviews'));
    }

    /**
     * Display products by category.
     */
    public function category(Category $category, Request $request): View
    {
        if (!$category->is_active) {
            abort(404);
        }

        $query = Product::where('is_active', true)
            ->inStock()
            ->where('category_id', $category->id)
            ->with(['category', 'activeVariants', 'primaryImage']);

        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->addSelect(['min_variant_price' => ProductVariant::selectRaw('MIN(price)')
                    ->whereColumn('product_id', 'products.id')
                    ->where('is_active', true)
                ])->orderBy('min_variant_price', 'asc');
                break;
            case 'price_high':
                $query->addSelect(['max_variant_price' => ProductVariant::selectRaw('MAX(price)')
                    ->whereColumn('product_id', 'products.id')
                    ->where('is_active', true)
                ])->orderBy('max_variant_price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();

        // Get all categories for sidebar
        $categories = Category::where('is_active', true)
            ->withCount(['products' => function ($q) {
                $q->where('is_active', true)->inStock();
            }])
            ->orderBy('display_order')
            ->get();

        return view('shop.products.category', compact('products', 'category', 'categories'));
    }
}
