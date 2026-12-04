<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            $stats = [
                'products' => Product::count(),
                'categories' => Category::count(),
                'available' => Product::where('is_available', true)->count(),
            ];

            return view('dashboard.admin', compact('stats'));
        }

        return view('dashboard.customer');
    }
}
