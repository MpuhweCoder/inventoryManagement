<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $stats = [
            'total_products' => Product::count(),
            'total_stock' => Product::sum('quantity'),
            'low_stock' => Product::lowStock()->count(),
            'categories' => Product::distinct('category')->count('category'),
        ];

        $lowStockProducts = Product::lowStock()->orderBy('quantity', 'asc')->limit(5)->get();
        $recentProducts = Product::orderBy('updated_at', 'desc')->limit(6)->get();

        if ($user->isStaff()) {
            return view('dashboard.index', [
                'stats' => $stats,
                'lowStockProducts' => $lowStockProducts,
                'recentProducts' => $recentProducts,
                'isStaff' => true,
            ]);
        }

        return view('dashboard.index', [
            'stats' => $stats,
            'lowStockProducts' => $lowStockProducts,
            'recentProducts' => $recentProducts,
            'isStaff' => false,
        ]);
    }
}
