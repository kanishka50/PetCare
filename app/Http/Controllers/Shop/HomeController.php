<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the shop homepage.
     */
    public function index(): View
    {
        // Get products (active, in stock, random selection)
        $products = Product::where('is_active', true)
            ->inStock()
            ->with(['category', 'activeVariants'])
            ->inRandomOrder()
            ->take(12)
            ->get();

        // Get categories with product count
        $categories = Category::where('is_active', true)
            ->withCount(['products' => function ($query) {
                $query->where('is_active', true)->inStock();
            }])
            ->orderBy('display_order')
            ->take(8)
            ->get();

        // Get active brands
        $brands = Brand::where('is_active', true)
            ->orderBy('name')
            ->take(10)
            ->get();

        // Get featured veterinarians
        $veterinarians = User::where('role', 'vet')
            ->where('is_active', true)
            ->with('veterinarianProfile')
            ->take(4)
            ->get();

        return view('shop.home', compact('products', 'categories', 'brands', 'veterinarians'));
    }
}
