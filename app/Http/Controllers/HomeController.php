<?php

namespace App\Http\Controllers;

use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch categories with related products for the homepage sections.
        $categories = Category::with('products')
            ->orderBy('name')
            ->get();

        $gasCategory = $categories->firstWhere('slug', 'gas');
        $accessoryCategory = $categories->firstWhere('slug', 'accessories');

        return view('home.index', [
            'gasCategory' => $gasCategory,
            'accessoryCategory' => $accessoryCategory,
            'categories' => $categories,
        ]);
    }
}
