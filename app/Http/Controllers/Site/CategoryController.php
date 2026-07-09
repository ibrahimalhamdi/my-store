<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
class CategoryController extends Controller
{
    public function show($slug)
    {
        // جلب القسم مع منتجاته
        $category = Category::where('slug', $slug)
            ->with([
                'products' => function ($query) {
                    $query->latest()->take(12); // آخر 12 منتج
                }
            ])
            ->firstOrFail();

        return view('site.categories.show', compact('category'));
    }
}