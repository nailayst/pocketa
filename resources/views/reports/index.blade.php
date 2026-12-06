<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold text-primary">
            Financial Reports
        </h2>
    </x-slot>

    @php
        $reportParams = [
            'period' => $period,
        ];

        if ($period === 'custom') {
            $reportParams['date_from'] = $dateFrom;
            $reportParams['date_to'] = $dateTo;
        }
    @endphp

    <div class="mx-auto max-w-7xl space-y-8 px-6 py-8">

        <!-- Page Header -->
        <div class="flex flex-wrap items-center justify-between gap-4">

            <div>
                <h1 class="text-3xl font-bold text-ink">
                    Financial Reports
                </h1>

                <p class="mt-2 text-slate-500">
                    Analyze and export your financial activity.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">

                <a href="{{ route('reports.export', $reportParams) }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-900">

                    <svg class="h-4 w-4"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5"/>
                    </svg>

                    Export CSV

                </a>

                <a href="{{ route('reports.print', $reportParams) }}"
                   target="_blank"
                   rel="noopener"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-primary hover:bg-accent">

                    <svg class="h-4 w-4"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 9V3h12v6M6 18H3V9h18v9h-3M6 14h12v7H6z"/>
                    </svg>

                    Print Report

                </a>

            </div>

        </div>

        <!-- Validation Errors -->
        @if ($errors->any())

            <div role="alert"
                 class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-600">

                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach

            </div>

        @endif

        <!-- Report Filter -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6">

            <h3 class="text-lg font-semibold text-ink">
                Report Period
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Select the date range for your financial report.
            </p>

            <form
                method="GET"
                action="{{ route('reports.index') }}"
                x-data="{
                    selectedPeriod: @js(old('period', $period))
                }"
                class="mt-6 space-y-5"
            >

                <div class="grid gap-4 md:grid-cols-3">

                    <div>

                        <label for="period"
                               class="mb-2 block text-sm font-medium text-ink">
                            Period
                        </label>

                        <select
                            id="period"
                            name="period"
                            x-model="selectedPeriod"
                            class="w-full rounded-xl border-slate-300 py-3 focus:border-primary focus:ring-primary"
                        >

                            <option value="this_month">
                                This Month
                            </option>

                            <option value="last_month">
                                Last Month
                            </option>

                            <option value="this_year">
                                This Year
                            </option>

                            <option value="all_time">
                                All Time
                            </option>

                            <option value="custom">
                                Custom Date Range
                            </option>

                        </select>

                    </div>

                    <!-- Start Date -->
                    <div x-show="selectedPeriod === 'custom'">

                        <label for="date_from"
                               class="mb-2 block text-sm font-medium text-ink">
                            Start Date
                        </label>

                        <input
                            type="date"
                            id="date_from"
                            name="date_from"
                            value="{{ old('date_from', $dateFrom) }}"
                            max="{{ now()->toDateString() }}"
                            :required="selectedPeriod === 'custom'"
                            :disabled="selectedPeriod !== 'custom'"
                            class="w-full rounded-xl border-slate-300 py-3 focus:border-primary focus:ring-primary"
                        >

                    </div>

                    <!-- End Date -->
                    <div x-show="selectedPeriod === 'custom'">

                        <label for="date_to"
                               class="mb-2 block text-sm font-medium text-ink">
                            End Date
                        </label>

                        <input
                            type="date"
                            id="date_to"
                            name="date_to"
                            value="{{ old('date_to', $dateTo) }}"
                            max="{{ now()->toDateString() }}"
                            :required="selectedPeriod === 'custom'"
                            :disabled="selectedPeriod !== 'custom'"
                            class="w-full rounded-xl border-slate-300 py-3 focus:border-primary focus:ring-primary"
                        >

                    </div>

                </div>

                <div class="flex flex-wrap gap-3">

                    <button type="submit"
                            class="rounded-xl bg-primary px-6 py-3 text-sm font-semibold text-white hover:bg-blue-900">
                        Generate Report
                    </button>

                    <a href="{{ route('reports.index') }}"
                       class="rounded-xl border border-slate-200 px-6 py-3 text-sm font-medium text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>

                </div>

            </form>

            <div class="mt-6 rounded-xl bg-accent p-4">

                <p class="text-sm font-semibold text-primary">
                    {{ $periodLabel }}
                </p>

                <p class="mt-1 text-sm text-slate-600">

                    {{ \Illuminate\Support\Carbon::parse($dateFrom)->format('d M Y') }}

                    —

                    {{ \Illuminate\Support\Carbon::parse($dateTo)->format('d M Y') }}

                </p>

            </div>

        </div>

        <!-- Financial Summary -->
        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">

            @foreach ([
                [
                    'label' => 'Total Income',
                    'value' => 'Rp ' . number_format($totalIncome, 0, ',', '.'),
                    'color' => 'text-income',
                    'background' => 'bg-green-50',
                    'icon' => '↙',
                ],
                [
                    'label' => 'Total Expense',
                    'value' => 'Rp ' . number_format($totalExpense, 0, ',', '.'),
                    'color' => 'text-expense',
                    'background' => 'bg-red-50',
                    'icon' => '↗',
                ],
                [
                    'label' => 'Net Cash Flow',
                    'value' => 'Rp ' . number_format($netCashFlow, 0, ',', '.'),
                    'color' => $netCashFlow < 0 ? 'text-expense' : 'text-primary',
                    'background' => 'bg-accent',
                    'icon' => '≋',
                ],
                [
                    'label' => 'Savings Rate',
                    'value' => $savingsRate !== null
                        ? number_format($savingsRate, 1, ',', '.') . '%'
                        : 'N/A',
                    'color' => $savingsRate !== null && $savingsRate < 0
                        ? 'text-expense'
                        : 'text-primary',
                    'background' => 'bg-accent',
                    'icon' => '%',
                ],
            ] as $card)

                <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl text-xl font-semibold {{ $card['background'] }} {{ $card['color'] }}">
                        {{ $card['icon'] }}
                    </div>

                    <p class="text-sm text-slate-500">
                        {{ $card['label'] }}
                    </p>

                    <h3 class="mt-2 break-words text-2xl font-bold {{ $card['color'] }}">
                        {{ $card['value'] }}
                    </h3>

                    <p class="mt-3 text-xs text-slate-400">
                        {{ $periodLabel }}
                    </p>

                </div>

            @endforeach

        </div>

        <!-- Income and Expense Breakdown -->
        <div class="grid gap-6 xl:grid-cols-2">

            @foreach ([
                [
                    'title' => 'Income Breakdown',
                    'description' => 'Distribution of income sources',
                    'items' => $incomeBreakdown,
                    'total' => $totalIncome,
                    'color' => 'text-income',
                    'bar' => 'bg-green-600',
                ],
                [
                    'title' => 'Expense Breakdown',
                    'description' => 'Distribution of spending categories',
                    'items' => $expenseBreakdown,
                    'total' => $totalExpense,
                    'color' => 'text-expense',
                    'bar' => 'bg-red-600',
                ],
            ] as $group)

                <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6">

                    <h3 class="text-lg font-semibold text-ink">
                        {{ $group['title'] }}
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        {{ $group['description'] }}
                    </p>

                    <div class="mt-6 space-y-6">

                        @forelse ($group['items'] as $item)

                            <div>

                                <div class="flex flex-wrap items-center justify-between gap-2">

                                    <div>

                                        <p class="font-medium text-ink">
                                            {{ $item['name'] }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            {{ $item['count'] }}
                                            {{ $item['count'] === 1 ? 'transaction' : 'transactions' }}
                                        </p>

                                    </div>

                                    <p class="text-sm font-semibold {{ $group['color'] }}">
                                        Rp {{ number_format($item['amount'], 0, ',', '.') }}
                                    </p>

                                </div>

                                <div class="mt-3 flex items-center gap-3">

                                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100">

                                        <div class="h-full rounded-full {{ $group['bar'] }}"
                                             style="width: {{ $item['percentage'] }}%">
                                        </div>

                                    </div>

                                    <span class="w-14 text-right text-xs text-slate-500">
                                        {{ number_format($item['percentage'], 1, ',', '.') }}%
                                    </span>

                                </div>

                            </div>

                        @empty

                            <div class="py-12 text-center">

                                <p class="font-medium text-slate-500">
                                    No data available
                                </p>

                                <p class="mt-2 text-sm text-slate-400">
                                    No matching transactions for this period.
                                </p>

                            </div>

                        @endforelse

                    </div>

                    <div class="mt-6 flex items-center justify-between gap-3 border-t border-slate-100 pt-5">

                        <span class="font-medium text-slate-600">
                            Total
                        </span>

                        <span class="text-lg font-bold {{ $group['color'] }}">
                            Rp {{ number_format($group['total'], 0, ',', '.') }}
                        </span>

                    </div>

                </div>

            @endforeach

        </div>

        <!-- Monthly Summary -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">

            <div class="border-b border-slate-100 p-6">

                <h3 class="text-lg font-semibold text-ink">
                    Monthly Summary
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Financial performance grouped by month.
                </p>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full whitespace-nowrap text-left text-sm">

                    <thead class="bg-slate-50 text-slate-500">

                        <tr>
                            <th class="px-6 py-4 font-medium">Month</th>
                            <th class="px-6 py-4 text-right font-medium">Income</th>
                            <th class="px-6 py-4 text-right font-medium">Expense</th>
                            <th class="px-6 py-4 text-right font-medium">Net Cash Flow</th>
                            <th class="px-6 py-4 text-right font-medium">Transactions</th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($monthlySummary as $month)

                            <tr class="hover:bg-slate-50">

                                <td class="px-6 py-4 font-semibold text-ink">
                                    {{ $month['month'] }}
                                </td>

                                <td class="px-6 py-4 text-right text-income">
                                    Rp {{ number_format($month['income'], 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 text-right text-expense">
                                    Rp {{ number_format($month['expense'], 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 text-right font-semibold {{ $month['net'] < 0 ? 'text-expense' : 'text-primary' }}">
                                    Rp {{ number_format($month['net'], 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 text-right text-slate-600">
                                    {{ $month['count'] }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5"
                                    class="px-6 py-12 text-center text-slate-400">
                                    No monthly data available.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                    <tfoot class="border-t border-slate-200 bg-slate-50 font-semibold">

                        <tr>

                            <td class="px-6 py-4 text-ink">
                                Total
                            </td>

                            <td class="px-6 py-4 text-right text-income">
                                Rp {{ number_format($totalIncome, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 text-right text-expense">
                                Rp {{ number_format($totalExpense, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 text-right {{ $netCashFlow < 0 ? 'text-expense' : 'text-primary' }}">
                                Rp {{ number_format($netCashFlow, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 text-right text-ink">
                                {{ $totalTransactions }}
                            </td>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>

        <!-- Transaction Details -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 p-6">

                <div>

                    <h3 class="text-lg font-semibold text-ink">
                        Transaction Details
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        All transactions within the selected period.
                    </p>

                </div>

                <span class="rounded-lg bg-accent px-3 py-2 text-xs font-semibold text-primary">
                    {{ $totalTransactions }} records
                </span>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full whitespace-nowrap text-left text-sm">

                    <thead class="bg-slate-50 text-slate-500">

                        <tr>
                            <th class="px-6 py-4 font-medium">Date</th>
                            <th class="px-6 py-4 font-medium">Description</th>
                            <th class="px-6 py-4 font-medium">Category</th>
                            <th class="px-6 py-4 font-medium">Type</th>
                            <th class="px-6 py-4 text-right font-medium">Amount</th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($transactions as $transaction)

                            @php
                                $isIncome = $transaction->category->type === 'income';
                            @endphp

                            <tr class="hover:bg-slate-50">

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $transaction->transaction_date->format('d M Y') }}
                                </td>

                                <td class="max-w-xs whitespace-normal break-words px-6 py-4 font-medium text-ink">
                                    {{ $transaction->description ?: $transaction->category->name }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $transaction->category->name }}
                                </td>

                                <td class="px-6 py-4">

                                    <span class="rounded-full px-3 py-1 text-xs font-semibold
                                        {{ $isIncome
                                            ? 'bg-green-50 text-income'
                                            : 'bg-red-50 text-expense' }}">

                                        {{ $isIncome ? 'Income' : 'Expense' }}

                                    </span>

                                </td>

                                <td class="px-6 py-4 text-right font-semibold
                                    {{ $isIncome ? 'text-income' : 'text-expense' }}">

                                    {{ $isIncome ? '+' : '-' }}

                                    Rp {{ number_format($transaction->amount, 0, ',', '.') }}

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5"
                                    class="px-6 py-16 text-center text-slate-400">
                                    No transactions for this period.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            @if ($transactions->hasPages())

                <div class="border-t border-slate-100 p-6">
                    {{ $transactions->links() }}
                </div>

            @endif

        </div>

        <!-- Footer -->
        <p class="text-center text-xs text-slate-400">
            Pocketa &mdash; Small habits. Big goals.
        </p>

    </div>

</x-app-layout>
