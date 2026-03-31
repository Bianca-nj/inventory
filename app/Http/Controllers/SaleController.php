<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    // GET all sales
    public function index()
    {
        $sales = Sale::with('product')->paginate(10);
        return response()->json($sales);
    }

    // POST create a sale
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'     => 'required|exists:products,id',
            'quantity'       => 'required|integer|min:1',
            'payment_method' => 'sometimes|string|in:cash,mpesa,card',
        ]);

        // Check if enough stock is available
        $product = Product::find($validated['product_id']);

        if ($product->stock_quantity < $validated['quantity']) {
            return response()->json([
                'message' => 'Insufficient stock. Available: ' . $product->stock_quantity
            ], 400);
        }

        // Calculate total price automatically
        $validated['total_price'] = $product->price * $validated['quantity'];

        // Deduct stock
        $product->stock_quantity -= $validated['quantity'];
        $product->save();

        $sale = Sale::create($validated);

        return response()->json([
            'message' => 'Sale recorded successfully',
            'sale'    => $sale
        ], 201);
    }

    // GET single sale
    public function show($id)
    {
        $sale = Sale::with('product')->find($id);

        if (!$sale) {
            return response()->json(['message' => 'Sale not found'], 404);
        }

        return response()->json($sale);
    }

    // PUT update a sale
    public function update(Request $request, $id)
    {
        $sale = Sale::find($id);

        if (!$sale) {
            return response()->json(['message' => 'Sale not found'], 404);
        }

        // Prevent updating a reversed sale
        if ($sale->status === 'reversed') {
            return response()->json(['message' => 'Cannot update a reversed sale'], 400);
        }

        $validated = $request->validate([
            'quantity'       => 'sometimes|integer|min:1',
            'payment_method' => 'sometimes|string|in:cash,mpesa,card',
        ]);

        // If quantity is being updated, adjust stock accordingly
        if (isset($validated['quantity'])) {
            $product = Product::find($sale->product_id);
            $difference = $validated['quantity'] - $sale->quantity;

            if ($product->stock_quantity < $difference) {
                return response()->json([
                    'message' => 'Insufficient stock. Available: ' . $product->stock_quantity
                ], 400);
            }

            $product->stock_quantity -= $difference;
            $product->save();

            $validated['total_price'] = $product->price * $validated['quantity'];
        }

        $sale->update($validated);
        return response()->json($sale);
    }

    // POST reverse a sale
    public function reverse($id)
    {
        $sale = Sale::find($id);

        if (!$sale) {
            return response()->json(['message' => 'Sale not found'], 404);
        }

        if ($sale->status === 'reversed') {
            return response()->json(['message' => 'Sale already reversed'], 400);
        }

        // Restore stock
        $product = Product::find($sale->product_id);
        $product->stock_quantity += $sale->quantity;
        $product->save();

        // Mark as reversed
        $sale->status = 'reversed';
        $sale->save();

        return response()->json([
            'message' => 'Sale reversed successfully',
            'sale'    => $sale
        ]);
    }
}
