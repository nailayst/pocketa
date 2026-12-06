
<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold text-primary">
            Financial Dashboard
        </h2>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-8 px-6 py-8">

        <!-- Welcome Section -->
        <div class="flex flex-wrap items-center justify-between gap-4">

            <div>
                <h1 class="text-3xl font-bold text-ink">
                    Hello, {{ auth()->user()->name }}!
                </h1>

                <p class="mt-2 text-slate-500">
                    Here's your financial overview.
                </p>
            </div>

            <!-- Period Filter -->
            <form
                method="GET"
                action="{{ route('dashboard') }}"
                class="flex items-center gap-2"
            >

                <label for="period" class="sr-only">
                    Select period
                </label>

                <select
                    id="period"
                    name="period"
                    onchange="this.form.submit()"
                    class="rounded-xl border-slate-200 bg-white py-3 pl-4 pr-10 text-sm font-medium text-ink shadow-sm focus:border-primary focus:ring-primary"
                >

                    <option value="this_month"
                        @selected($period === 'this_month')>
                        This Month
                    </option>

                    <option value="last_month"
                        @selected($period === 'last_month')>
                        Last Month
                    </option>

                    <option value="this_year"
                        @selected($period === 'this_year')>
                        This Year
                    </option>

                    <option value="all_time"
                        @selected($period === 'all_time')>
                        All Time
                    </option>

                </select>

            </form>

        </div>

        <!-- Success Notification -->
        @if (session('success'))

            <div
                role="status"
                x-data="{ show: true }"
                x-show="show"
                class="flex items-center justify-between rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700"
            >

                <span>{{ session('success') }}</span>

                <button
                    type="button"
                    @click="show = false"
                    aria-label="Dismiss notification"
                    class="text-xl"
                >
                    &times;
                </button>

            </div>

        @endif

        <!-- Balance Card -->
        <div class="relative overflow-hidden rounded-3xl bg-primary p-8 text-white">

            <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/5"></div>

            <div class="absolute -bottom-24 right-24 h-64 w-64 rounded-full bg-white/5"></div>

            <div class="relative">

                <p class="text-sm font-medium text-blue-100">
                    Total Balance
                </p>

                <h2 class="mt-4 break-words text-4xl font-bold">
                    Rp {{ number_format($totalBalance, 0, ',', '.') }}
                </h2>

                <p class="mt-4 text-sm text-blue-200">
                    Your all-time financial balance
                </p>

                <div class="mt-6">

                    <x-transaction-modal
                        :categories="$categories"
                        source="dashboard"
                    />

                </div>

            </div>

        </div>

        <!-- Financial Summary -->
        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">

            <!-- Total Income -->
            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6">

                <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-2xl text-income">
                    ↙
                </div>

                <p class="text-sm text-slate-500">
                    Total Income
                </p>

                <h3 class="mt-2 break-words text-2xl font-bold text-income">
                    Rp {{ number_format($totalIncome, 0, ',', '.') }}
                </h3>

                <p class="mt-3 text-xs text-slate-400">
                    {{ $periodLabel }}
                </p>

            </div>

            <!-- Total Expense -->
            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6">

                <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-2xl text-expense">
                    ↗
                </div>

                <p class="text-sm text-slate-500">
                    Total Expense
                </p>

                <h3 class="mt-2 break-words text-2xl font-bold text-expense">
                    Rp {{ number_format($totalExpense, 0, ',', '.') }}
                </h3>

                <p class="mt-3 text-xs text-slate-400">
                    {{ $periodLabel }}
                </p>

            </div>

            <!-- Savings Rate -->
            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6">

                <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-accent text-primary">

                    <svg class="h-6 w-6"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="1.8"
                              d="M4 19L19 4M9 6a3 3 0 11-6 0 3 3 0 016 0zM21 18a3 3 0 11-6 0 3 3 0 016 0z"/>

                    </svg>

                </div>

                <p class="text-sm text-slate-500">
                    Savings Rate
                </p>

                <h3 class="mt-2 break-words text-2xl font-bold
                    {{ $savingsRate !== null && $savingsRate < 0
                        ? 'text-expense'
                        : 'text-primary' }}">

                    {{ $savingsRate !== null
                        ? number_format($savingsRate, 1, ',', '.') . '%'
                        : 'N/A' }}

                </h3>

                <p class="mt-3 text-xs text-slate-400">
                    {{ $savingsRate !== null
                        ? 'Net savings relative to income'
                        : 'No income recorded' }}
                </p>

            </div>

            <!-- Total Transactions -->
            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6">

                <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-accent text-2xl text-primary">
                    ≡
                </div>

                <p class="text-sm text-slate-500">
                    Total Transactions
                </p>

                <h3 class="mt-2 text-2xl font-bold text-primary">
                    {{ number_format($totalTransactions, 0, ',', '.') }}
                </h3>

                <p class="mt-3 text-xs text-slate-400">
                    {{ $periodLabel }}
                </p>

            </div>

        </div>

        <!-- Net Cash Flow -->
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white px-6 py-5">

            <div>

                <p class="font-semibold text-ink">
                    Net Cash Flow
                </p>

                <p class="mt-1 text-sm text-slate-500">
                    Income minus expenses · {{ $periodLabel }}
                </p>

            </div>

            <p class="break-words text-xl font-bold
                {{ $netCashFlow < 0
                    ? 'text-expense'
                    : 'text-income' }}">

                {{ $netCashFlow > 0 ? '+' : '' }}
                Rp {{ number_format($netCashFlow, 0, ',', '.') }}

            </p>

        </div>

        <!-- Analytics Section -->
        <div class="grid gap-6 xl:grid-cols-2">

            <!-- Cash Flow Chart -->
            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6">

                <div class="flex flex-wrap items-start justify-between gap-3">

                    <div>

                        <h3 class="text-lg font-semibold text-ink">
                            Cash Flow
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Monthly income and expense trends
                        </p>

                    </div>

                    <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-500">
                        Last 6 Months
                    </span>

                </div>

                @if (
                    array_sum($chartData['cashFlow']['income']) > 0 ||
                    array_sum($chartData['cashFlow']['expense']) > 0
                )

                    <div class="relative mt-6 h-72">

                        <canvas
                            id="cashFlowChart"
                            role="img"
                            aria-label="Income and expense chart for the last six months"
                        ></canvas>

                    </div>

                @else

                    <div class="flex h-72 flex-col items-center justify-center text-center">

                        <svg class="mb-4 h-14 w-14 text-slate-300"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="1.5"
                                  d="M3 3v18h18M7 14l4-4 4 4 6-7"/>

                        </svg>

                        <p class="font-medium text-slate-500">
                            No cash flow data
                        </p>

                        <p class="mt-2 text-sm text-slate-400">
                            Record transactions to see your trends.
                        </p>

                    </div>

                @endif

                <p class="mt-4 text-xs text-slate-400">
                    Shows the last six calendar months, including the current month.
                </p>

            </div>

            <!-- Expense Breakdown -->
            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6">

                <div class="flex flex-wrap items-start justify-between gap-3">

                    <div>

                        <h3 class="text-lg font-semibold text-ink">
                            Expense Breakdown
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Spending by category
                        </p>

                    </div>

                    <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-500">
                        {{ $periodLabel }}
                    </span>

                </div>

                @if ($expenseBreakdown->isNotEmpty())

                    <!-- Doughnut Chart -->
                    <div class="relative mx-auto mt-6 h-56 w-full max-w-xs">

                        <canvas
                            id="expenseBreakdownChart"
                            role="img"
                            aria-label="Expense distribution by category"
                        ></canvas>

                        <!-- Center Label -->
                        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center px-12 text-center">

                            <p class="text-xs text-slate-400">
                                Total Expense
                            </p>

                            <p class="mt-1 max-w-full break-words text-lg font-bold text-primary">
                                Rp {{ number_format($totalExpense, 0, ',', '.') }}
                            </p>

                        </div>

                    </div>

                    <!-- Category Legend -->
                    <div class="mt-6 max-h-64 space-y-4 overflow-y-auto">

                        @foreach ($expenseBreakdown as $item)

                            <div class="space-y-2">

                                <div class="flex items-center justify-between gap-3">

                                    <div class="flex min-w-0 items-center gap-2">

                                        <span
                                            class="h-3 w-3 shrink-0 rounded-sm"
                                            style="background-color: {{ $item['color'] }}"
                                        ></span>

                                        <span class="break-words text-sm font-medium text-ink">
                                            {{ $item['name'] }}
                                        </span>

                                    </div>

                                    <span class="shrink-0 text-sm font-semibold text-ink">
                                        Rp {{ number_format($item['amount'], 0, ',', '.') }}
                                    </span>

                                </div>

                                <div class="flex items-center gap-3">

                                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100">

                                        <div
                                            class="h-full rounded-full"
                                            style="
                                                width: {{ $item['percentage'] }}%;
                                                background-color: {{ $item['color'] }};
                                            "
                                        ></div>

                                    </div>

                                    <span class="w-12 text-right text-xs text-slate-500">
                                        {{ number_format($item['percentage'], 1, ',', '.') }}%
                                    </span>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="flex min-h-72 flex-col items-center justify-center text-center">

                        <div class="flex h-36 w-36 items-center justify-center rounded-full border-[18px] border-accent">

                            <div>

                                <p class="text-xs text-slate-400">
                                    Expenses
                                </p>

                                <p class="mt-1 font-bold text-primary">
                                    Rp 0
                                </p>

                            </div>

                        </div>

                        <p class="mt-5 font-medium text-slate-500">
                            No expenses recorded
                        </p>

                        <p class="mt-2 text-sm text-slate-400">
                            Expense data will appear here.
                        </p>

                    </div>

                @endif

            </div>

        </div>

        <!-- Financial Insights -->
        <div class="rounded-2xl border border-blue-100 bg-accent p-6">

            <div class="flex items-start gap-4">

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white text-primary">

                    <svg class="h-6 w-6"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="1.8"
                              d="M9 18h6M10 22h4M12 2a7 7 0 00-4 12.74V16h8v-1.26A7 7 0 0012 2z"/>

                    </svg>

                </div>

                <div class="min-w-0 flex-1">

                    <h3 class="text-lg font-semibold text-primary">
                        Financial Insights
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Understand your financial activity · {{ $periodLabel }}
                    </p>

                    <div class="mt-4 space-y-3">

                        @foreach ($insights as $insight)

                            <div class="flex items-start gap-3 rounded-xl bg-white/70 p-4">

                                <span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-primary"></span>

                                <p class="text-sm leading-relaxed text-slate-600">
                                    {{ $insight }}
                                </p>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>

        </div>

        <!-- Recent Transactions -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 p-6">

                <div>

                    <h3 class="text-lg font-semibold text-ink">
                        Recent Transactions
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Your latest financial activity · {{ $periodLabel }}
                    </p>

                </div>

                <a href="{{ route('transactions.index') }}"
                   class="rounded-lg px-3 py-2 text-sm font-semibold text-primary hover:bg-accent">

                    View All

                </a>

            </div>

            @forelse ($recentTransactions as $transaction)

                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 px-6 py-5 last:border-b-0">

                    <div class="flex min-w-0 items-center gap-4">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-xl
                            {{ $transaction->category->type === 'income'
                                ? 'bg-green-50 text-income'
                                : 'bg-red-50 text-expense' }}">

                            {{ $transaction->category->type === 'income'
                                ? '↙'
                                : '↗' }}

                        </div>

                        <div class="min-w-0">

                            <p class="break-words font-semibold text-ink">

                                {{ $transaction->description
                                    ?: $transaction->category->name }}

                            </p>

                            <p class="mt-1 text-sm text-slate-400">

                                {{ $transaction->category->name }}

                                ·

                                {{ $transaction->transaction_date->format('d M Y') }}

                            </p>

                        </div>

                    </div>

                    <p class="font-semibold
                        {{ $transaction->category->type === 'income'
                            ? 'text-income'
                            : 'text-expense' }}">

                        {{ $transaction->category->type === 'income'
                            ? '+'
                            : '-' }}

                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}

                    </p>

                </div>

            @empty

                <div class="flex flex-col items-center justify-center px-6 py-16 text-center">

                    <div class="mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-accent">

                        <svg class="h-8 w-8 text-secondary"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="1.5"
                                  d="M6 3h12v18l-3-2-3 2-3-2-3 2V3zM9 8h6M9 12h6"/>

                        </svg>

                    </div>

                    <h4 class="font-semibold text-ink">
                        No transactions for this period
                    </h4>

                    <p class="mt-2 text-sm text-slate-400">
                        Record a transaction or select another period.
                    </p>

                </div>

            @endforelse

        </div>

        <!-- Footer -->
        <p class="text-center text-xs text-slate-400">
            Pocketa &mdash; Small habits. Big goals.
        </p>

    </div>

    <!-- Chart Data -->
    <script type="application/json" id="dashboard-chart-data">
        {!! \Illuminate\Support\Js::encode($chartData) !!}
    </script>

</x-app-layout>
