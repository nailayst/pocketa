<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    /**
     * Display transaction history with search and filters.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Validate search and filter parameters
        $filters = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:255',
            ],

            'type' => [
                'nullable',
                Rule::in(['income', 'expense']),
            ],

            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')
                    ->where('user_id', $user->id),
            ],

            'date_from' => [
                'nullable',
                'date_format:Y-m-d',
            ],

            'date_to' => [
                'nullable',
                'date_format:Y-m-d',
                ...($request->filled('date_from')
                    ? ['after_or_equal:date_from']
                    : []),
            ],
        ]);

        // Base query
        $query = Transaction::with('category')
            ->where('user_id', $user->id);

        // Search by description or category name
        if ($request->filled('search')) {

            $search = trim($filters['search']);

            $query->where(function ($q) use ($search) {

                $q->where(
                    'description',
                    'like',
                    '%' . $search . '%'
                )
                ->orWhereHas('category', function ($categoryQuery) use ($search) {

                    $categoryQuery->where(
                        'name',
                        'like',
                        '%' . $search . '%'
                    );

                });

            });
        }

        // Filter by transaction type
        if ($request->filled('type')) {

            $query->whereHas('category', function ($q) use ($filters) {

                $q->where('type', $filters['type']);

            });
        }

        // Filter by category
        if ($request->filled('category_id')) {

            $query->where(
                'category_id',
                $filters['category_id']
            );
        }

        // Filter by start date
        if ($request->filled('date_from')) {

            $query->whereDate(
                'transaction_date',
                '>=',
                $filters['date_from']
            );
        }

        // Filter by end date
        if ($request->filled('date_to')) {

            $query->whereDate(
                'transaction_date',
                '<=',
                $filters['date_to']
            );
        }

        // Sort and paginate transactions
        $transactions = $query
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Get user's categories
        $categories = Category::where('user_id', $user->id)
            ->orderBy('name')
            ->get();

        // Count all user transactions
        $totalTransactions = Transaction::where(
            'user_id',
            $user->id
        )->count();

        // Check whether filters are active
        $hasFilters = $request->anyFilled([
            'search',
            'type',
            'category_id',
            'date_from',
            'date_to',
        ]);

        return view('transactions.index', compact(
            'transactions',
            'categories',
            'totalTransactions',
            'hasFilters'
        ));
    }

    /**
     * Redirect to transaction page.
     */
    public function create()
    {
        return redirect()->route('transactions.index');
    }

    /**
     * Store a new transaction.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'type' => [
                'nullable',
                Rule::in(['income', 'expense']),
            ],

            'category_id' => [
                'required',
                Rule::exists('categories', 'id')
                    ->where('user_id', $user->id),
            ],

            'amount' => [
                'required',
                'integer',
                'min:1',
                'max:9999999999999',
            ],

            'transaction_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'description' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $category = Category::where('user_id', $user->id)
            ->findOrFail($validated['category_id']);

        if (
            $request->filled('type') &&
            $category->type !== $validated['type']
        ) {
            return back()
                ->withErrors([
                    'category_id' => 'Invalid transaction category.',
                ])
                ->withInput();
        }

        $transaction = new Transaction();

        $transaction->user_id = $user->id;
        $transaction->category_id = $category->id;
        $transaction->amount = $validated['amount'];
        $transaction->transaction_date = $validated['transaction_date'];
        $transaction->description = $validated['description'] ?? null;

        $transaction->save();

        $destination = $request->input('source') === 'dashboard'
            ? 'dashboard'
            : 'transactions.index';

        return redirect()
            ->route($destination)
            ->with('success', 'Transaction added successfully.');
    }

    /**
     * Update an existing transaction.
     */
    public function update(Request $request, Transaction $transaction)
    {
        $user = $request->user();

        abort_unless(
            (int) $transaction->user_id === (int) $user->id,
            403
        );

        $type = $transaction->category->type;

        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')
                    ->where('user_id', $user->id)
                    ->where('type', $type),
            ],

            'amount' => [
                'required',
                'integer',
                'min:1',
                'max:9999999999999',
            ],

            'transaction_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'description' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $transaction->category_id = $validated['category_id'];
        $transaction->amount = $validated['amount'];
        $transaction->transaction_date = $validated['transaction_date'];
        $transaction->description = $validated['description'] ?? null;

        $transaction->save();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaction updated successfully.');
    }

    /**
     * Delete an existing transaction.
     */
    public function destroy(Request $request, Transaction $transaction)
    {
        abort_unless(
            (int) $transaction->user_id === (int) $request->user()->id,
            403
        );

        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaction deleted successfully.');
    }
}