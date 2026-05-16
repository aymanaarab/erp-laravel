<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        return Product::with(['category', 'brand', 'unit', 'stocks.warehouse'])->paginate(20);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|unique:products',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'unit_id' => 'required|exists:units,id',
            'buy_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'tax_percent' => 'nullable|numeric|min:0|max:100',
            'description' => 'nullable|string',
        ]);

        if (empty($validated['sku'])) {
            $validated['sku'] = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $validated['name']), 0, 3)) . '-' . strtoupper(Str::random(5));
        }

        $product = Product::create($validated);

        return response()->json($product->load(['category', 'brand', 'unit']), 201);
    }

    public function show(Product $product)
    {
        return $product->load(['category', 'brand', 'unit', 'stocks.warehouse', 'variants']);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'sku' => 'sometimes|string|unique:products,sku,' . $product->id,
            'category_id' => 'sometimes|exists:categories,id',
            'brand_id' => 'sometimes|exists:brands,id',
            'unit_id' => 'sometimes|exists:units,id',
            'buy_price' => 'sometimes|numeric|min:0',
            'sell_price' => 'sometimes|numeric|min:0',
            'tax_percent' => 'nullable|numeric|min:0|max:100',
            'description' => 'nullable|string',
        ]);

        $product->update($validated);

        return response()->json($product->load(['category', 'brand', 'unit']));
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json(null, 204);
    }
}
