<?php

namespace App\Http\Controllers;

use App\Models\Restock;
use App\Models\Product;
use Illuminate\Http\Request;

class RestockController extends Controller
{
    // GET all restocks
    public function index()
    {
        $restocks = Restock::with('product')->paginate(10);
        return response()->json($restocks);
    }

    // POST create a restock
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'    => 'required|exists:products,id',
            'quantity_added' => 'required|integer|min:1',
            'cost_per_unit' => 'required|numeric',
            'restock_date'  => 'required|date',
            'notes'         => 'nullable|string',
        ]);

        // Calculate total cost automatically
        $validated['total_cost'] = $validated['quantity_added'] * $validated['cost_per_unit'];

        // Add stock to product
        $product = Product::find($validated['product_id']);
        $product->stock_quantity += $validated['quantity_added'];
        $product->save();

        $restock = Restock::create($validated);

        return response()->json([
            'message' => 'Restock recorded successfully',
            'restock' => $restock
        ], 201);
    }

    // GET single restock
    public function show($id)
    {
        $restock = Restock::with('product')->find($id);

        if (!$restock) {
            return response()->json(['message' => 'Restock not found'], 404);
        }

        return response()->json($restock);
    }

    // PUT update a restock
    public function update(Request $request, $id)
    {
        $restock = Restock::find($id);

        if (!$restock) {
            return response()->json(['message' => 'Restock not found'], 404);
        }

        $validated = $request->validate([
            'quantity_added' => 'sometimes|integer|min:1',
            'cost_per_unit'  => 'sometimes|numeric',
            'restock_date'   => 'sometimes|date',
            'notes'          => 'nullable|string',
        ]);

        // If quantity is being updated, adjust stock accordingly
        if (isset($validated['quantity_added'])) {
            $product = Product::find($restock->product_id);
            $difference = $validated['quantity_added'] - $restock->quantity_added;
            $product->stock_quantity += $difference;
            $product->save();
        }

        // Recalculate total cost if quantity or cost_per_unit changes
        $newQuantity = $validated['quantity_added'] ?? $restock->quantity_added;
        $newCost = $validated['cost_per_unit'] ?? $restock->cost_per_unit;
        $validated['total_cost'] = $newQuantity * $newCost;

        $restock->update($validated);
        return response()->json($restock);
    }

    // DELETE a restock
    public function destroy($id)
    {
        $restock = Restock::find($id);

        if (!$restock) {
            return response()->json(['message' => 'Restock not found'], 404);
        }

        // Deduct stock when restock is deleted
        $product = Product::find($restock->product_id);
        $product->stock_quantity -= $restock->quantity_added;
        $product->save();

        $restock->delete();
        return response()->json(['message' => 'Restock deleted successfully']);
    }
}
