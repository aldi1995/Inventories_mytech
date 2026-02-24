<?php

namespace App\Http\Controllers;

use App\Models\{Sale, Purchase};
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function profitLoss(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth();
        $endDate = $request->end_date ?? now()->endOfMonth();

        // Hitung Total Penjualan (Revenue)
        $totalRevenue = Sale::whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_amount');

        // Hitung Total Pembelian (Expenses)
        $totalExpenses = Purchase::whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_amount');

        return Inertia::render('Reports/ProfitLoss', [
            'report' => [
                'revenue' => $totalRevenue,
                'expenses' => $totalExpenses,
                'profit' => $totalRevenue - $totalExpenses,
                'period' => [
                    'start' => $startDate,
                    'end' => $endDate
                ]
            ]
        ]);
    }
}