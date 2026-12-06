<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class FinancialReportService
{
    public function resolvePeriod(Request $request, User $user): array
    {
        $validated = $request->validate([
            'period' => [
                'nullable',
                Rule::in([
                    'this_month',
                    'last_month',
                    'this_year',
                    'all_time',
                    'custom',
                ]),
            ],
            'date_from' => [
                'required_if:period,custom',
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],
            'date_to' => [
                'required_if:period,custom',
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:date_from',
                'before_or_equal:today',
            ],
        ]);

        $period = $validated['period'] ?? 'this_month';

        $today = Carbon::today();

        $startDate = $today->copy()->startOfMonth();
        $endDate = $today->copy();

        switch ($period) {
            case 'last_month':
                $startDate = $today->copy()
                    ->subMonthNoOverflow()
                    ->startOfMonth();

                $endDate = $startDate->copy()->endOfMonth();
                break;

            case 'this_year':
                $startDate = $today->copy()->startOfYear();
                break;

            case 'all_time':
                $firstTransaction = $user->transactions()
                    ->min('transaction_date');

                $startDate = $firstTransaction
                    ? Carbon::parse($firstTransaction)
                    : $today->copy()->startOfMonth();

                break;

            case 'custom':
                $startDate = Carbon::parse(
                    $validated['date_from']
                );

                $endDate = Carbon::parse(
                    $validated['date_to']
                );

                break;
        }

        $labels = [
            'this_month' => 'This Month',
            'last_month' => 'Last Month',
            'this_year' => 'This Year',
            'all_time' => 'All Time',
            'custom' => 'Custom Date Range',
        ];

        return [
            'period' => $period,
            'periodLabel' => $labels[$period],
            'dateFrom' => $startDate->toDateString(),
            'dateTo' => $endDate->toDateString(),
        ];
    }

    public function transactionQuery(User $user, array $filters)
    {
        return Transaction::query()
            ->where('transactions.user_id', $user->id)
            ->whereBetween('transactions.transaction_date', [
                $filters['dateFrom'],
                $filters['dateTo'],
            ]);
    }

    public function generate(User $user, array $filters): array
    {
        $query = $this->transactionQuery($user, $filters);

        // Financial Summary
        $totalIncome = (clone $query)
            ->whereHas('category', function ($query) {
                $query->where('type', 'income');
            })
            ->sum('amount');

        $totalExpense = (clone $query)
            ->whereHas('category', function ($query) {
                $query->where('type', 'expense');
            })
            ->sum('amount');

        $netCashFlow = $totalIncome - $totalExpense;

        $totalTransactions = (clone $query)->count();

        $savingsRate = $totalIncome > 0
            ? round(($netCashFlow / $totalIncome) * 100, 1)
            : null;

        // Category Aggregation
        $categoryTotals = (clone $query)
            ->join(
                'categories',
                'transactions.category_id',
                '=',
                'categories.id'
            )
            ->selectRaw('
                categories.id as category_id,
                categories.name as category_name,
                categories.type as category_type,
                SUM(transactions.amount) as total,
                COUNT(transactions.id) as transaction_count
            ')
            ->groupBy(
                'categories.id',
                'categories.name',
                'categories.type'
            )
            ->orderByDesc('total')
            ->get();

        // Income Breakdown
        $incomeBreakdown = $categoryTotals
            ->where('category_type', 'income')
            ->values()
            ->map(function ($item) use ($totalIncome) {
                return [
                    'name' => $item->category_name,
                    'amount' => (float) $item->total,
                    'count' => (int) $item->transaction_count,
                    'percentage' => $totalIncome > 0
                        ? round(
                            ($item->total / $totalIncome) * 100,
                            1
                        )
                        : 0,
                ];
            });

        // Expense Breakdown
        $expenseBreakdown = $categoryTotals
            ->where('category_type', 'expense')
            ->values()
            ->map(function ($item) use ($totalExpense) {
                return [
                    'name' => $item->category_name,
                    'amount' => (float) $item->total,
                    'count' => (int) $item->transaction_count,
                    'percentage' => $totalExpense > 0
                        ? round(
                            ($item->total / $totalExpense) * 100,
                            1
                        )
                        : 0,
                ];
            });

        // Monthly Summary
        $monthlySummary = (clone $query)
            ->join(
                'categories',
                'transactions.category_id',
                '=',
                'categories.id'
            )
            ->selectRaw("
                DATE_FORMAT(
                    transactions.transaction_date,
                    '%Y-%m'
                ) as month_key,

                SUM(
                    CASE WHEN categories.type = 'income'
                    THEN transactions.amount ELSE 0 END
                ) as income,

                SUM(
                    CASE WHEN categories.type = 'expense'
                    THEN transactions.amount ELSE 0 END
                ) as expense,

                COUNT(transactions.id) as transaction_count
            ")
            ->groupByRaw("
                DATE_FORMAT(
                    transactions.transaction_date,
                    '%Y-%m'
                )
            ")
            ->orderBy('month_key')
            ->get()
            ->map(function ($item) {
                return [
                    'month' => Carbon::createFromFormat(
                        '!Y-m',
                        $item->month_key
                    )->format('M Y'),

                    'income' => (float) $item->income,
                    'expense' => (float) $item->expense,

                    'net' => (float) $item->income
                        - (float) $item->expense,

                    'count' => (int) $item->transaction_count,
                ];
            });

        return array_merge($filters, [
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'netCashFlow' => $netCashFlow,
            'totalTransactions' => $totalTransactions,
            'savingsRate' => $savingsRate,
            'incomeBreakdown' => $incomeBreakdown,
            'expenseBreakdown' => $expenseBreakdown,
            'monthlySummary' => $monthlySummary,
        ]);
    }
}
