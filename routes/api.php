<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;

Route::middleware('auth')->group(function () {
    Route::get('/products/lookup', function () {
        $q = request('q');
        $product = Product::with('productType')
            ->where('product_id', $q)
            ->first();

        if (!$product) {
            return response()->json(['id' => null]);
        }

        return response()->json([
            'id'     => $product->id,
            'name'   => $product->name,
            'type'   => $product->productType->name,
            'status' => ucfirst(str_replace('_', ' ', $product->status)),
        ]);
    });
});
