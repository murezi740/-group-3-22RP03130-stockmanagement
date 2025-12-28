<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_categories' => Category::count(),
            'total_items' => Item::count(),
            'recent_items' => Item::with('category')->latest()->take(5)->get()
        ];

        return view('dashboard', compact('stats'));
    }
}
