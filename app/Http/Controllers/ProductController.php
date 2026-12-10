<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::withCount('transactions', 'monthlySalesRecaps')->orderBy('id')->get();
        return view('products.index', compact('products'));
    }

    public function update(Request $request, int $id)
    {
        $product = Product::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        $product->update($validated);
        ActivityLog::record('product_updated', "Data produk {$product->code} diperbarui.", [
            'product_id' => $product->id,
            'is_active' => $product->is_active,
        ]);
        return back()->with('success', "Data produk {$product->code} berhasil diperbarui.");
    }
}

