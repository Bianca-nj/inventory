<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    // GET all expenses
    public function index()
    {
        $expenses = Expense::paginate(10);
        return response()->json($expenses);
    }

    // POST create an expense
    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_name' => 'required|string',
            'category'     => 'nullable|string',
            'amount'       => 'required|numeric',
            'expense_date' => 'required|date',
            'notes'        => 'nullable|string',
        ]);

        $expense = Expense::create($validated);

        return response()->json([
            'message' => 'Expense recorded successfully',
            'expense' => $expense
        ], 201);
    }

    // GET single expense
    public function show($id)
    {
        $expense = Expense::find($id);

        if (!$expense) {
            return response()->json(['message' => 'Expense not found'], 404);
        }

        return response()->json($expense);
    }

    // PUT update an expense
    public function update(Request $request, $id)
    {
        $expense = Expense::find($id);

        if (!$expense) {
            return response()->json(['message' => 'Expense not found'], 404);
        }

        $validated = $request->validate([
            'expense_name' => 'sometimes|string',
            'category'     => 'nullable|string',
            'amount'       => 'sometimes|numeric',
            'expense_date' => 'sometimes|date',
            'notes'        => 'nullable|string',
        ]);

        $expense->update($validated);
        return response()->json($expense);
    }

    // DELETE an expense
    public function destroy($id)
    {
        $expense = Expense::find($id);

        if (!$expense) {
            return response()->json(['message' => 'Expense not found'], 404);
        }

        $expense->delete();
        return response()->json(['message' => 'Expense deleted successfully']);
    }
}
