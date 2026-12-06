<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Period Filter
        $period = $request->query('period', 'this_month');

        $allowedPeriods = [
            'this_month',
            'last_month',
            'this_year',
            'all_time',
        ];

        if (!in_array($period, $allowedPeriods, true)) {
            $period = 'this_month';
        }

        $today = now();

        $startDate = null;
        $endDate = null;

        switch ($period) {
            case 'this_month':
                $startDate = $today->copy()->startOfMonth();
                $endDate = $today->copy()->endOfMonth();
                break;

            case 'last_month':
                $startDate = $today->copy()
                    ->subMonthNoOverflow()
                    ->startOfMonth();

                $endDate = $startDate->copy()->endOfMonth();
                break;

            case 'this_year':
                $startDate = $today->copy()->startOfYear();
                $endDate = $today->copy()->endOfYear();
                break;
        }

        $periodLabels = [
            'this_month' => 'This Month',
            'last_month' => 'Last Month',
            'this_year' => 'This Year',
            'all_time' => 'All Time',
        ];

        $periodLabel = $periodLabels[$period];

        // Base Query
        $baseQuery = $user->transactions()->getQuery();

        // All-Time Balance
        $allTimeIncome = (clone $baseQuery)
            ->whereHas('category', function ($query) {
                $query->where('type', 'income');
            })
            ->sum('amount');

        $allTimeExpense = (clone $baseQuery)
            ->whereHas('category', function ($query) {
                $query->where('type', 'expense');
            })
            ->sum('amount');

        $totalBalance = $allTimeIncome - $allTimeExpense;

        // Selected Period Query
        $periodQuery = clone $baseQuery;

        if ($startDate && $endDate) {
            $periodQuery->whereBetween('transaction_date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ]);
        }

        // Total Income
        $totalIncome = (clone $periodQuery)
            ->whereHas('category', function ($query) {
                $query->where('type', 'income');
            })
            ->sum('amount');

        // Total Expense
        $totalExpense = (clone $periodQuery)
            ->whereHas('category', function ($query) {
                $query->where('type', 'expense');
            })
            ->sum('amount');

        // Total Transactions
        $totalTransactions = (clone $periodQuery)->count();

        // Net Cash Flow
        $netCashFlow = $totalIncome - $totalExpense;

        // Savings Rate
        $savingsRate = $totalIncome > 0
            ? round(($netCashFlow / $totalIncome) * 100, 1)
            : null;

        // Cash Flow Chart - Last 6 Months
        $cashFlowStart = $today->copy()
            ->subMonthsNoOverflow(5)
            ->startOfMonth();

        $cashFlowEnd = $today->copy()->endOfMonth();

        $monthlyTotals = (clone $baseQuery)
            ->join(
                'categories',
                'transactions.category_id',
                '=',
                'categories.id'
            )
            ->whereBetween('transactions.transaction_date', [
                $cashFlowStart->toDateString(),
                $cashFlowEnd->toDateString(),
            ])
            ->selectRaw("
                DATE_FORMAT(transactions.transaction_date, '%Y-%m') as month_key,
                categories.type as category_type,
                SUM(transactions.amount) as total
            ")
            ->groupByRaw("
                DATE_FORMAT(transactions.transaction_date, '%Y-%m'),
                categories.type
            ")
            ->get()
            ->groupBy('month_key');

        $cashFlowLabels = [];
        $cashFlowIncome = [];
        $cashFlowExpense = [];

        for ($i = 0; $i < 6; $i++) {
            $month = $cashFlowStart->copy()->addMonths($i);

            $monthKey = $month->format('Y-m');

            $monthData = $monthlyTotals->get(
                $monthKey,
                collect()
            );

            $cashFlowLabels[] = $month->format('M Y');

            $cashFlowIncome[] = (float) $monthData
                ->where('category_type', 'income')
                ->sum('total');

            $cashFlowExpense[] = (float) $monthData
                ->where('category_type', 'expense')
                ->sum('total');
        }

        // Expense Breakdown
        $expenseBreakdown = (clone $periodQuery)
            ->join(
                'categories',
                'transactions.category_id',
                '=',
                'categories.id'
            )
            ->where('categories.type', 'expense')
            ->selectRaw("
                categories.id as category_id,
                categories.name as category_name,
                SUM(transactions.amount) as total
            ")
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        $chartColors = [
            '#244E85',
            '#638BC0',
            '#93B5DE',
            '#14B8A6',
            '#F59E0B',
            '#8B5CF6',
            '#EC4899',
            '#64748B',
            '#84CC16',
            '#F97316',
        ];

        $expenseBreakdown = $expenseBreakdown
            ->values()
            ->map(function ($item, $index) use (
                $totalExpense,
                $chartColors
            ) {
                return [
                    'name' => $item->category_name,
                    'amount' => (float) $item->total,

                    'percentage' => $totalExpense > 0
                        ? round(
                            ($item->total / $totalExpense) * 100,
                            1
                        )
                        : 0,

                    'color' => $chartColors[
                        $index % count($chartColors)
                    ],
                ];
            });

        // Recent Transactions
        $recentTransactions = (clone $periodQuery)
            ->with('category')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        // Categories for Transaction Modal
        $categories = $user->categories()
            ->orderBy('name')
            ->get();

        // Financial Insights
        $insights = [];

        if ($totalTransactions === 0) {
            $insights[] =
                'No transactions recorded for this period. Start recording your income and expenses to see financial insights.';
        } else {
            if ($totalIncome > 0) {
                if ($netCashFlow > 0) {
                    $insights[] =
                        'Your income exceeds your expenses. Your net savings rate is '
                        . number_format($savingsRate, 1)
                        . '%.';
                } elseif ($netCashFlow < 0) {
                    $insights[] =
                        'Your expenses exceed your income by Rp '
                        . number_format(abs($netCashFlow), 0, ',', '.')
                        . '.';
                } else {
                    $insights[] =
                        'Your income and expenses are balanced for this period.';
                }
            } else {
                $insights[] =
                    'No income has been recorded for this period. Savings rate is unavailable.';
            }

            if ($expenseBreakdown->isNotEmpty()) {
                $topExpense = $expenseBreakdown->first();

                $insights[] =
                    $topExpense['name']
                    . ' is your largest expense category, accounting for '
                    . number_format($topExpense['percentage'], 1)
                    . '% of your total expenses.';
            }

            if ($totalExpense == 0 && $totalIncome > 0) {
                $insights[] =
                    'No expenses have been recorded for this period.';
            }
        }

        // Chart Data
        $chartData = [
            'cashFlow' => [
                'labels' => $cashFlowLabels,
                'income' => $cashFlowIncome,
                'expense' => $cashFlowExpense,
            ],

            'expenseBreakdown' => [
                'labels' => $expenseBreakdown
                    ->pluck('name')
                    ->values()
                    ->all(),

                'amounts' => $expenseBreakdown
                    ->pluck('amount')
                    ->values()
                    ->all(),

                'colors' => $expenseBreakdown
                    ->pluck('color')
                    ->values()
                    ->all(),
            ],
        ];

        return view('dashboard', compact(
            'totalIncome',
            'totalExpense',
            'totalBalance',
            'totalTransactions',
            'netCashFlow',
            'savingsRate',
            'recentTransactions',
            'categories',
            'period',
            'periodLabel',
            'expenseBreakdown',
            'insights',
            'chartData'
        ));
    }
}
