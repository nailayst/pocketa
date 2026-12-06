<x-app-layout>

    <x-slot name="header">

        <h2 class="text-xl font-semibold text-primary">
            Transactions
        </h2>

    </x-slot>

    <div class="space-y-6 px-6 py-8">

        <!-- Page Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h1 class="text-3xl font-bold text-ink">
                    Transactions
                </h1>

                <p class="mt-2 text-slate-500">
                    Manage your income and expenses.
                </p>

            </div>

            <!-- Add Income & Expense -->
            <x-transaction-modal
                :categories="$categories"
                source="transactions"
            />

        </div>

        <!-- Success Notification -->
        @if (session('success'))

            <div
                role="status"
                x-data="{ show: true }"
                x-show="show"
                class="flex items-center justify-between rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700"
            >

                <span>
                    {{ session('success') }}
                </span>

                <button
                    type="button"
                    @click="show = false"
                    aria-label="Dismiss notification"
                    class="text-xl text-green-600"
                >
                    &times;
                </button>

            </div>

        @endif

        <!-- Validation Notification -->
        @if ($errors->any() && !old('edit_transaction_id'))

            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-600">

                @foreach ($errors->all() as $error)

                    <p>{{ $error }}</p>

                @endforeach

            </div>

        @endif

        <!-- Search & Filter -->
        <x-transaction-filters
            :categories="$categories"
        />

        <!-- Transaction History -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">

            <!-- Table Header -->
            <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-6 sm:flex-row sm:items-center sm:justify-between">

                <div>

                    <h2 class="text-lg font-bold text-ink">
                        Transaction History
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">

                        @if ($hasFilters)

                            {{ $transactions->total() }}
                            matching transactions found.

                        @else

                            View your recorded financial activity.

                        @endif

                    </p>

                </div>

                <!-- Transaction Count -->
                <div class="rounded-lg bg-slate-50 px-4 py-2 text-xs font-medium text-slate-500">

                    {{ $transactions->total() }}
                    of
                    {{ $totalTransactions }}
                    transactions

                </div>

            </div>

            @if ($transactions->count() > 0)

                <div class="overflow-x-auto">

                    <table class="w-full whitespace-nowrap text-left text-sm">

                        <thead class="bg-slate-50 text-slate-500">

                            <tr>

                                <th class="px-6 py-4 font-medium">
                                    Description
                                </th>

                                <th class="px-6 py-4 font-medium">
                                    Category
                                </th>

                                <th class="px-6 py-4 font-medium">
                                    Date
                                </th>

                                <th class="px-6 py-4 font-medium">
                                    Type
                                </th>

                                <th class="px-6 py-4 text-right font-medium">
                                    Amount
                                </th>

                                <th class="px-6 py-4 text-right font-medium">
                                    Actions
                                </th>

                            </tr>

                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @foreach ($transactions as $transaction)

                                <tr class="transition hover:bg-slate-50">

                                    <!-- Description -->
                                    <td class="px-6 py-5 font-medium text-ink">

                                        {{ $transaction->description ?: $transaction->category->name }}

                                    </td>

                                    <!-- Category -->
                                    <td class="px-6 py-5 text-slate-600">

                                        {{ $transaction->category->name }}

                                    </td>

                                    <!-- Date -->
                                    <td class="px-6 py-5 text-slate-500">

                                        {{ \Illuminate\Support\Carbon::parse($transaction->transaction_date)->format('d M Y') }}

                                    </td>

                                    <!-- Type -->
                                    <td class="px-6 py-5">

                                        @if ($transaction->category->type === 'income')

                                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-600">
                                                Income
                                            </span>

                                        @else

                                            <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-600">
                                                Expense
                                            </span>

                                        @endif

                                    </td>

                                    <!-- Amount -->
                                    <td class="px-6 py-5 text-right font-semibold">

                                        @if ($transaction->category->type === 'income')

                                            <span class="text-green-600">
                                                + Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                            </span>

                                        @else

                                            <span class="text-red-600">
                                                - Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                            </span>

                                        @endif

                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-5">

                                        <x-transaction-actions
                                            :transaction="$transaction"
                                            :categories="$categories"
                                        />

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <!-- Pagination -->
                @if ($transactions->hasPages())

                    <div class="border-t border-slate-100 px-6 py-4">

                        {{ $transactions->links() }}

                    </div>

                @endif

            @else

                <!-- Empty State -->
                <div class="flex flex-col items-center px-6 py-16 text-center">

                    <div class="mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-primary">

                        @if ($hasFilters)

                            <svg class="h-8 w-8"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="1.5"
                                      d="m21 21-4.35-4.35M19 11a8 8 0 1 1-16 0 8 8 0 0 1 16 0z"/>

                            </svg>

                        @else

                            <svg class="h-8 w-8"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="1.5"
                                      d="M4 7h16M4 12h16M4 17h10"/>

                            </svg>

                        @endif

                    </div>

                    @if ($hasFilters)

                        <h3 class="text-lg font-semibold text-ink">
                            No matching transactions
                        </h3>

                        <p class="mt-2 max-w-sm text-sm text-slate-500">
                            We couldn't find any transactions matching
                            your search or selected filters.
                        </p>

                        <a
                            href="{{ route('transactions.index') }}"
                            class="mt-5 rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-900"
                        >
                            Clear Filters
                        </a>

                    @elseif ($totalTransactions > 0)

                        <h3 class="text-lg font-semibold text-ink">
                            No transactions on this page
                        </h3>

                        <a
                            href="{{ route('transactions.index') }}"
                            class="mt-5 rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white"
                        >
                            Back to Transactions
                        </a>

                    @else

                        <h3 class="text-lg font-semibold text-ink">
                            No transactions yet
                        </h3>

                        <p class="mt-2 max-w-sm text-sm text-slate-500">
                            Start recording your income and expenses
                            to track your financial activity.
                        </p>

                    @endif

                </div>

            @endif

        </div>

        <!-- Footer -->
        <p class="text-center text-xs text-slate-400">
            Pocketa &mdash; Small habits. Big goals.
        </p>

    </div>

</x-app-layout>