<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockLog;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'action' => 'required|in:increase,decrease',
            'quantity' => 'required|integer|min:1',
        ]);

        $amount = $data['quantity'];
        $newQuantity = $product->quantity;

        if ($data['action'] === 'increase') {
            $newQuantity += $amount;
            $type = 'increase';
            $message = 'Stock increased successfully.';
        } else {
            $newQuantity = max(0, $newQuantity - $amount);
            $type = 'decrease';
            $message = 'Stock decreased successfully.';
        }

        $product->quantity = $newQuantity;
        $product->save();

        StockLog::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'type' => $type,
            'quantity' => $amount,
        ]);

        return response()->json([
            'success' => true,
            'message' => $message,
            'quantity' => $product->quantity,
            'status' => $product->status,
            'label' => $product->status_label,
        ]);
    }
}
