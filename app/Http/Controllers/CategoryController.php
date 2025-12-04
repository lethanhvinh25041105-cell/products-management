<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the categories.
     */
    public function index()
    {
        $categories = Category::active()
            ->withCount('products')
            ->orderBy('name')
            ->paginate(12);

        return view('categories.index', compact('categories'));
    }

    /**
     * Display products in a specific category.
     */
    public function show(Category $category)
    {
        $category->load(['products' => function($query) {
            $query->active()->latest();
        }]);

        return view('categories.show', compact('category'));
    }
}
