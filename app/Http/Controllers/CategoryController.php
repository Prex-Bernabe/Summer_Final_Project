<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;

class CategoryController extends Controller
{
    /**
     * GET /categories
     */
    public function index()
    {
        // Don't cache paginated results - pagination with cache can cause issues
        $categories = Category::withCount('products')
            ->orderBy('name')
            ->paginate(10);

        return view('categories.index', ['categories' => $categories]);
    }

    /**
     * GET /categories/create
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * POST /categories
     */
    public function store(StoreCategoryRequest $request)
    {
        $category = Category::create($request->validated());

        return redirect()
            ->route('categories.show', $category)
            ->with('success', "Category \"{$category->name}\" was created.");
    }

    /**
     * GET /categories/{category}
     * {category} is resolved automatically via route model binding
     * (using the slug as the route key — see Category::getRouteKeyName()).
     */
    public function show(Category $category)
    {
        $category->load(['products' => fn ($q) => $q->orderBy('name')]);

        return view('categories.show', ['category' => $category]);
    }

    /**
     * GET /categories/{category}/edit
     */
    public function edit(Category $category)
    {
        return view('categories.edit', ['category' => $category]);
    }

    /**
     * PUT/PATCH /categories/{category}
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return redirect()
            ->route('categories.show', $category)
            ->with('success', "Category \"{$category->name}\" was updated.");
    }

    /**
     * DELETE /categories/{category}
     */
    public function destroy(Category $category)
    {
        $name = $category->name;
        $productCount = $category->products()->count();

        if ($productCount > 0) {
            return redirect()
                ->route('categories.index')
                ->with('error', "Cannot delete \"{$name}\" — it still has {$productCount} product(s) assigned to it.");
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', "Category \"{$name}\" was deleted.");
    }
}
