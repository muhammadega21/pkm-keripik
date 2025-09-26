<?php

use App\Http\Controllers\OrderController;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/products/search', function (Request $request) {
    $q = $request->get('q');

    $products = Product::query()
        ->where('sku', 'like', "%{$q}%")
        ->orWhere('barcode_number', 'like', "%{$q}")
        ->orWhere('name', 'like', "%{$q}%")
        ->limit(10)
        ->get(['id', 'sku', 'barcode_number', 'name', 'price']);

    return response()->json($products);
});

Route::get('/order/scan/{code}', [OrderController::class, 'scan']);
