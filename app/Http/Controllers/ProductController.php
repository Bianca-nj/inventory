<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // GET all products
    public function index()
    {
        $products = Product::paginate(10);
        return response()->json($products);
    }

    // POST create a product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                => 'required|string',
            'category'            => 'nullable|string',
            'price'               => 'required|numeric',
            'cost_price'          => 'required|numeric',
            'stock_quantity'      => 'required|integer',
            'minimum_stock_level' => 'nullable|integer',
        ]);

        $product = Product::create($validated);
        return response()->json($product, 201);
    }

    // GET single product
    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json($product);
    }

    // PUT update a product
    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $validated = $request->validate([
            'name'                => 'sometimes|string',
            'category'            => 'nullable|string',
            'price'               => 'sometimes|numeric',
            'cost_price'          => 'sometimes|numeric',
            'stock_quantity'      => 'sometimes|integer',
            'minimum_stock_level' => 'nullable|integer',
        ]);

        $product->update($validated);
        return response()->json($product);
    }

    // DELETE a product
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $product->delete();
        return response()->json(['message' => 'Product deleted successfully']);
    }
}
