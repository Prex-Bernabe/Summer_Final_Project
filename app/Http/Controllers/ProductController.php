<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    /**
     * GET /products
     * Supports an optional ?category=slug filter (still route-model-bound
     * friendly since we look the category up by slug, same as the route key).
     */
    public function index(Request $request)
    {
        $categoryFilter = $request->query('category');

        // Build query with eager loading and filters
        $products = Product::with('category')
            ->when($categoryFilter, function ($query) use ($categoryFilter) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $categoryFilter));
            })
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        // Get categories directly without caching to avoid serialization issues
        $categories = Category::orderBy('name')->get();

        return view('products.index', [
            'products' => $products,
            'categories' => $categories,
            'activeCategory' => $categoryFilter,
        ]);
    }

    /**
     * GET /products/create
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('products.create', ['categories' => $categories]);
    }

    /**
     * POST /products
     */
    public function store(StoreProductRequest $request)
    {
        $product = Product::create($request->validated());

        // Clear product cache when new product is created
        Cache::forget('products_list_all_page_1');

        return redirect()
            ->route('products.show', $product)
            ->with('success', "Product \"{$product->name}\" was created.");
    }

    /**
     * GET /products/{product}
     * {product} resolved via route model binding on its slug.
     */
    public function show(Product $product)
    {
        $product->load('category');

        return view('products.show', ['product' => $product]);
    }

    /**
     * GET /products/{product}/edit
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('products.edit', ['product' => $product, 'categories' => $categories]);
    }

    /**
     * PUT/PATCH /products/{product}
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());

        // Clear product cache when product is updated
        Cache::flush();

        return redirect()
            ->route('products.show', $product)
            ->with('success', "Product \"{$product->name}\" was updated.");
    }

    /**
     * DELETE /products/{product}
     */
    public function destroy(Product $product)
    {
        $name = $product->name;
        $product->delete();

        // Clear product cache when product is deleted
        Cache::flush();

        return redirect()
            ->route('products.index')
            ->with('success', "Product \"{$name}\" was deleted.");
    }
}
