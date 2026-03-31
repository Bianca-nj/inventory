<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Report;
use App\Models\Sale;
use App\Models\Restock;
use App\Models\Expense;
use App\Models\Product;
use Carbon\Carbon;

class GenerateDailyReport extends Command
{
    // The command signature - how you call it manually
    protected $signature = 'report:generate-daily';

    // Description of the command
    protected $description = 'Generate the daily inventory report';

    public function handle()
    {
        $date = Carbon::today()->toDateString();

        // Check if report already exists
        $exists = Report::where('report_date', $date)->first();
        if ($exists) {
            $this->info('Report already exists for today: ' . $date);
            return;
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
        Report::create([
            'report_date'          => $date,
            'total_revenue'        => $totalRevenue,
            'total_units_sold'     => $totalUnitsSold,
            'total_restock_cost'   => $totalRestockCost,
            'total_expenses'       => $totalExpenses,
            'net_profit'           => $netProfit,
            'best_selling_product' => $bestSellingProduct,
            'low_stock_items'      => $lowStockItems,
        ]);

        $this->info('Daily report generated successfully for: ' . $date);
    }
}
