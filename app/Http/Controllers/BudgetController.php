<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class BudgetController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'month' => [
                'nullable',
                'date_format:Y-m',
            ],
        ]);

        $selectedMonth = Carbon::createFromFormat(
            '!Y-m',
            $validated['month'] ?? now()->format('Y-m')
        )->startOfMonth();

        $startDate = $selectedMonth
            ->copy()
            ->startOfMonth()
            ->toDateString();

        $endDate = $selectedMonth
            ->copy()
            ->endOfMonth()
            ->toDateString();

        // Retrieve budgets for the selected month
        $budgets = $user->budgets()
            ->with('category')
            ->whereDate('month', $startDate)
            ->get()
            ->sortBy('category.name')
            ->values();

        // Calculate expenses grouped by category
        $expensesByCategory = Transaction::query()
            ->where('user_id', $user->id)
            ->whereBetween('transaction_date', [
                $startDate,
                $endDate,
            ])
            ->whereHas('category', function ($query) {
                $query->where('type', 'expense');
            })
            ->selectRaw('
                category_id,
                SUM(amount) as total_spent
            ')
            ->groupBy('category_id')
            ->pluck('total_spent', 'category_id');

        // Calculate budget performance
        $budgetItems = $budgets->map(
            function ($budget) use ($expensesByCategory) {

                $amount = (float) $budget->amount;

                $spent = (float) $expensesByCategory->get(
                    $budget->category_id,
                    0
                );

                $remaining = $amount - $spent;

                $percentage = $amount > 0
                    ? ($spent / $amount) * 100
                    : 0;

                if ($spent > $amount) {
                    $status = 'over_budget';
                } elseif ($spent == $amount) {
                    $status = 'limit_reached';
                } elseif ($percentage >= 80) {
                    $status = 'near_limit';
                } else {
                    $status = 'on_track';
                }

                return [
                    'budget' => $budget,
                    'amount' => $amount,
                    'spent' => $spent,
                    'remaining' => $remaining,
                    'percentage' => round($percentage, 1),
                    'status' => $status,
                ];
            }
        );

        // Monthly budget summary
        $totalBudget = $budgetItems->sum('amount');

        $totalSpent = $budgetItems->sum('spent');

        $remainingBudget = $totalBudget - $totalSpent;

        $budgetPercentage = $totalBudget > 0
            ? round(
                ($totalSpent / $totalBudget) * 100,
                1
            )
            : 0;

        $activeBudgets = $budgetItems->count();

        $needsAttention = $budgetItems
            ->whereIn('status', [
                'near_limit',
                'limit_reached',
                'over_budget',
            ])
            ->count();

        // Expenses outside budgeted categories
        $totalMonthlyExpense = $expensesByCategory->sum();

        $unbudgetedExpense = max(
            0,
            $totalMonthlyExpense - $totalSpent
        );

        // Available expense categories
        $categories = $user->categories()
            ->where('type', 'expense')
            ->orderBy('name')
            ->get();

        $availableCategories = $categories
            ->whereNotIn(
                'id',
                $budgets->pluck('category_id')
            )
            ->values();

        return view('budgets.index', compact(
            'selectedMonth',
            'budgetItems',
            'totalBudget',
            'totalSpent',
            'remainingBudget',
            'budgetPercentage',
            'activeBudgets',
            'needsAttention',
            'totalMonthlyExpense',
            'unbudgetedExpense',
            'categories',
            'availableCategories'
        ));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('user_id', $user->id)
                    ->where('type', 'expense'),
            ],

            'amount' => [
                'required',
                'integer',
                'min:1',
                'max:9999999999999',
            ],

            'month' => [
                'required',
                'date_format:Y-m',
            ],
        ]);

        $month = Carbon::createFromFormat(
            '!Y-m',
            $validated['month']
        )->startOfMonth()->toDateString();

        $exists = $user->budgets()
            ->where('category_id', $validated['category_id'])
            ->whereDate('month', $month)
            ->exists();

        if ($exists) {
            return back()
                ->withErrors([
                    'category_id' =>
                        'A budget already exists for this category and month.',
                ])
                ->withInput();
        }

        $user->budgets()->create([
            'category_id' => $validated['category_id'],
            'amount' => $validated['amount'],
            'month' => $month,
        ]);

        return redirect()
            ->route('budgets.index', [
                'month' => $validated['month'],
            ])
            ->with('success', 'Budget added successfully.');
    }

    public function update(Request $request, Budget $budget)
    {
        abort_unless(
            (int) $budget->user_id ===
            (int) $request->user()->id,
            403
        );

        $validated = $request->validate([
            'amount' => [
                'required',
                'integer',
                'min:1',
                'max:9999999999999',
            ],
        ]);

        $budget->update([
            'amount' => $validated['amount'],
        ]);

        return redirect()
            ->route('budgets.index', [
                'month' => $budget->month->format('Y-m'),
            ])
            ->with('success', 'Budget updated successfully.');
    }

    public function destroy(Request $request, Budget $budget)
    {
        abort_unless(
            (int) $budget->user_id ===
            (int) $request->user()->id,
            403
        );

        $month = $budget->month->format('Y-m');

        $budget->delete();

        return redirect()
            ->route('budgets.index', [
                'month' => $month,
            ])
            ->with('success', 'Budget deleted successfully.');
    }
}
