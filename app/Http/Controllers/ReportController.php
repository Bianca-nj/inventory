<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Sale;
use App\Models\Restock;
use App\Models\Expense;
use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    // GET all reports
    public function index()
    {
        $reports = Report::orderBy('report_date', 'desc')->get();
        return response()->json($reports);
    }

    // GET single report
    public function show($id)
    {
        $report = Report::find($id);

        if (!$report) {
            return response()->json(['message' => 'Report not found'], 404);
        }

        return response()->json($report);
    }

    // GET report by date
    public function getByDate($date)
    {
        $report = Report::where('report_date', $date)->first();

        if (!$report) {
            return response()->json(['message' => 'No report found for this date'], 404);
        }

        return response()->json($report);
    }

    // Generate report for a specific date (called by cron job)
    public function generate(Request $request)
    {
        $date = $request->input('date') ?? Carbon::today()->toDateString();

        // Check first before doing anything
        $exists = Report::where('report_date', $date)->first();
        if ($exists) {
            return response()->json(['message' => 'Report already exists for this date'], 400);
        }

        // Total revenue from sales
        $totalRevenue = Sale::whereDate('created_at', $date)
            ->sum('total_price');

        // Total units sold
        $totalUnitsSold = Sale::whereDate('created_at', $date)
            ->sum('quantity');

        // Total restock cost
        $totalRestockCost = Restock::where('restock_date', $date)
            ->sum('total_cost');

        // Total expenses
        $totalExpenses = Expense::where('expense_date', $date)
            ->sum('amount');

        // Net profit
        $netProfit = $totalRevenue - $totalRestockCost - $totalExpenses;

        // Best selling product
        $bestSelling = Sale::whereDate('created_at', $date)
            ->selectRaw('product_id, SUM(quantity) as total_sold')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->with('product')
            ->first();

        $bestSellingProduct = $bestSelling ? $bestSelling->product->name : 'No sales today';

        // Low stock items
        $lowStockItems = Product::whereColumn('stock_quantity', '<=', 'minimum_stock_level')
            ->get(['id', 'name', 'stock_quantity', 'minimum_stock_level'])
            ->toArray();

        // Save report
        $report = Report::create([
            'report_date'          => $date,
            'total_revenue'        => $totalRevenue,
            'total_units_sold'     => $totalUnitsSold,
            'total_restock_cost'   => $totalRestockCost,
            'total_expenses'       => $totalExpenses,
            'net_profit'           => $netProfit,
            'best_selling_product' => $bestSellingProduct,
            'low_stock_items'      => $lowStockItems,
        ]);

        return response()->json([
            'message' => 'Report generated successfully',
            'report'  => $report
        ]);
    }}
