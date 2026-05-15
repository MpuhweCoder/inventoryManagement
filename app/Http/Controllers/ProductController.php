<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($search = $request->query('search')) {
            $query->search($search);
        }

        if ($stock = $request->query('stock')) {
            if ($stock === 'low') {
                $query->lowStock();
            } elseif ($stock === 'out') {
                $query->outOfStock();
            } elseif ($stock === 'in') {
                $query->inStock();
            }
        }

        $products = $query->orderBy('updated_at', 'desc')->paginate(12)->withQueryString();

        if ($request->ajax()) {
            return view('products.rows', compact('products'));
        }

        return view('products.index', compact('products')); 
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'sku' => 'required|string|max:60|unique:products,sku',
            'description' => 'nullable|string|max:1000',
            'category' => 'nullable|string|max:80',
            'brand' => 'nullable|string|max:80',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
        ]);

        $data['user_id'] = auth()->id();

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Product added successfully.');
    }

    public function show(Product $product)
    {
        $stockLogs = $product->stockLogs()->latest()->limit(12)->get();
        return view('products.show', compact('product', 'stockLogs'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'sku' => 'required|string|max:60|unique:products,sku,' . $product->id,
            'description' => 'nullable|string|max:1000',
            'category' => 'nullable|string|max:80',
            'brand' => 'nullable|string|max:80',
            'price' => 'required|numeric|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
        ]);

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->stockLogs()->delete();
        $product->delete();

        return response()->json(['success' => true, 'message' => 'Product deleted successfully.']);
    }
}
