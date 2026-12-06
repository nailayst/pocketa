
<x-app-layout>

    <x-slot name="header">

        <h2 class="text-xl font-semibold text-primary">
            Budget Management
        </h2>

    </x-slot>

    <div class="mx-auto max-w-7xl space-y-8 px-6 py-8">

        <!-- Page Header -->
        <div class="flex flex-wrap items-center justify-between gap-4">

            <div>

                <h1 class="text-3xl font-bold text-ink">
                    Your Budgets
                </h1>

                <p class="mt-2 text-slate-500">
                    Plan your spending and stay on track.
                </p>

            </div>

            <x-budget-modal
                :categories="$availableCategories"
                :selected-month="$selectedMonth"
            />

        </div>

        <!-- Success Message -->
        @if (session('success'))

            <div
                x-data="{ show: true }"
                x-show="show"
                role="status"
                class="flex items-center justify-between rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700"
            >

                {{ session('success') }}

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

        <!-- Error Message -->
        @if (session('error'))

            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-600">

                {{ session('error') }}

            </div>

        @endif

        @if ($errors->any() && !in_array(old('form_action'), ['create_budget', 'edit_budget']))

            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-600">

                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach

            </div>

        @endif

        <!-- Month Filter -->
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5">

            <div>

                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">
                    Budget Period
                </p>

                <h3 class="mt-1 text-xl font-bold text-primary">
                    {{ $selectedMonth->format('F Y') }}
                </h3>

            </div>

            <div class="flex flex-wrap items-center gap-2">

                <a
                    href="{{ route('budgets.index', [
                        'month' => $selectedMonth->copy()->subMonthNoOverflow()->format('Y-m')
                    ]) }}"
                    aria-label="Previous month"
                    class="rounded-xl border border-slate-200 px-4 py-2 text-lg text-primary hover:bg-accent"
                >
                    &lsaquo;
                </a>

                <form
                    method="GET"
                    action="{{ route('budgets.index') }}"
                    class="flex flex-wrap items-center gap-2"
                >

                    <input
                        type="month"
                        name="month"
                        aria-label="Select budget month"
                        value="{{ $selectedMonth->format('Y-m') }}"
                        required
                        class="rounded-xl border-slate-300 text-sm focus:border-primary focus:ring-primary"
                    >

                    <button
                        type="submit"
                        class="rounded-xl bg-primary px-4 py-3 text-sm font-semibold text-white hover:bg-blue-900"
                    >
                        Apply
                    </button>

                </form>

                <a
                    href="{{ route('budgets.index', [
                        'month' => $selectedMonth->copy()->addMonthNoOverflow()->format('Y-m')
                    ]) }}"
                    aria-label="Next month"
                    class="rounded-xl border border-slate-200 px-4 py-2 text-lg text-primary hover:bg-accent"
                >
                    &rsaquo;
                </a>

                <a
                    href="{{ route('budgets.index') }}"
                    class="rounded-xl bg-accent px-4 py-3 text-sm font-medium text-primary"
                >
                    This Month
                </a>

            </div>

        </div>

        <!-- Total Monthly Budget -->
        <div class="relative overflow-hidden rounded-3xl bg-primary p-8 text-white">

            <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/5"></div>

            <div class="absolute -bottom-24 right-24 h-64 w-64 rounded-full bg-white/5"></div>

            <div class="relative">

                <p class="text-sm font-medium text-blue-100">
                    Total Monthly Budget
                </p>

                <h2 class="mt-4 break-words text-4xl font-bold">

                    Rp {{ number_format($totalBudget, 0, ',', '.') }}

                </h2>

                <div class="mt-8 flex flex-wrap items-center justify-between gap-2 text-sm">

                    <span class="text-blue-100">

                        Rp {{ number_format($totalSpent, 0, ',', '.') }} spent

                    </span>

                    <span class="font-semibold">

                        {{ number_format($budgetPercentage, 1, ',', '.') }}%

                    </span>

                </div>

                <div class="mt-3 h-3 overflow-hidden rounded-full bg-white/20">

                    <div
                        class="h-full rounded-full {{ $budgetPercentage > 100 ? 'bg-red-400' : 'bg-white' }}"
                        style="width: {{ min($budgetPercentage, 100) }}%"
                    ></div>

                </div>

                <p class="mt-4 text-sm text-blue-100">

                    Rp {{ number_format(abs($remainingBudget), 0, ',', '.') }}

                    {{ $remainingBudget < 0 ? 'over budget' : 'remaining' }}

                </p>

            </div>

        </div>

        <!-- Summary Cards -->
        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">

            @foreach ([
                [
                    'label' => 'Budgeted Expenses',
                    'value' => 'Rp ' . number_format($totalSpent, 0, ',', '.'),
                    'color' => 'text-expense',
                    'background' => 'bg-red-50',
                    'icon' => '↗',
                    'description' => 'Spending in budgeted categories',
                ],
                [
                    'label' => 'Remaining Budget',
                    'value' => 'Rp ' . number_format($remainingBudget, 0, ',', '.'),
                    'color' => $remainingBudget < 0 ? 'text-expense' : 'text-income',
                    'background' => $remainingBudget < 0 ? 'bg-red-50' : 'bg-green-50',
                    'icon' => '≋',
                    'description' => 'Budget minus actual expenses',
                ],
                [
                    'label' => 'Active Budgets',
                    'value' => $activeBudgets,
                    'color' => 'text-primary',
                    'background' => 'bg-accent',
                    'icon' => '≡',
                    'description' => 'Budgeted expense categories',
                ],
                [
                    'label' => 'Needs Attention',
                    'value' => $needsAttention,
                    'color' => 'text-amber-600',
                    'background' => 'bg-amber-50',
                    'icon' => '!',
                    'description' => 'Budgets at or above 80%',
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

                        {{ $card['description'] }}

                    </p>

                </div>

            @endforeach

        </div>

        <!-- Spending Coverage -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6">

            <h3 class="text-lg font-semibold text-ink">
                Monthly Spending Overview
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Compare budgeted and unbudgeted expenses.
            </p>

            <div class="mt-6 grid gap-4 md:grid-cols-3">

                <div class="rounded-xl bg-slate-50 p-4">

                    <p class="text-xs text-slate-500">
                        Total Monthly Expense
                    </p>

                    <p class="mt-2 break-words text-lg font-bold text-ink">

                        Rp {{ number_format($totalMonthlyExpense, 0, ',', '.') }}

                    </p>

                </div>

                <div class="rounded-xl bg-accent p-4">

                    <p class="text-xs text-primary">
                        Budgeted Expenses
                    </p>

                    <p class="mt-2 break-words text-lg font-bold text-primary">

                        Rp {{ number_format($totalSpent, 0, ',', '.') }}

                    </p>

                </div>

                <div class="rounded-xl bg-amber-50 p-4">

                    <p class="text-xs text-amber-700">
                        Unbudgeted Expenses
                    </p>

                    <p class="mt-2 break-words text-lg font-bold text-amber-700">

                        Rp {{ number_format($unbudgetedExpense, 0, ',', '.') }}

                    </p>

                </div>

            </div>

            @if ($unbudgetedExpense > 0)

                <p class="mt-4 text-sm text-amber-700">

                    Some of your expenses are not covered by a budget.
                    Consider creating budgets for those categories.

                </p>

            @endif

        </div>

        <!-- Category Budgets -->
        <div class="space-y-5">

            <div>

                <h3 class="text-xl font-bold text-ink">
                    Category Budgets
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Monitor your spending limits by category.
                </p>

            </div>

            <div class="grid gap-5 xl:grid-cols-2">

                @forelse ($budgetItems as $item)

                    @php

                        $status = match ($item['status']) {

                            'over_budget' => [
                                'label' => 'Over Budget',
                                'color' => 'text-red-600',
                                'background' => 'bg-red-50',
                                'bar' => 'bg-red-600',
                            ],

                            'limit_reached' => [
                                'label' => 'Limit Reached',
                                'color' => 'text-amber-600',
                                'background' => 'bg-amber-50',
                                'bar' => 'bg-amber-500',
                            ],

                            'near_limit' => [
                                'label' => 'Near Limit',
                                'color' => 'text-amber-600',
                                'background' => 'bg-amber-50',
                                'bar' => 'bg-amber-500',
                            ],

                            default => [
                                'label' => 'On Track',
                                'color' => 'text-green-600',
                                'background' => 'bg-green-50',
                                'bar' => 'bg-green-600',
                            ],

                        };

                    @endphp

                    <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6">

                        <div class="flex flex-wrap items-start justify-between gap-3">

                            <div class="flex min-w-0 items-center gap-3">

                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-accent text-primary">

                                    <svg
                                        class="h-6 w-6"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.8"
                                            d="M3 5h18v14H3zM16 10h5v4h-5z"
                                        />
                                    </svg>

                                </div>

                                <div class="min-w-0">

                                    <h4 class="break-words font-semibold text-ink">

                                        {{ $item['budget']->category->name }}

                                    </h4>

                                    <span class="mt-1 inline-block rounded-full px-3 py-1 text-xs font-medium {{ $status['color'] }} {{ $status['background'] }}">

                                        {{ $status['label'] }}

                                    </span>

                                </div>

                            </div>

                            <x-budget-actions :budget="$item['budget']" />

                        </div>

                        <!-- Amount -->
                        <div class="mt-6 flex flex-wrap items-end justify-between gap-2">

                            <div>

                                <p class="text-xs text-slate-400">
                                    Amount Spent
                                </p>

                                <p class="mt-1 text-xl font-bold text-ink">

                                    Rp {{ number_format($item['spent'], 0, ',', '.') }}

                                </p>

                                <p class="mt-1 text-sm text-slate-500">

                                    of Rp {{ number_format($item['amount'], 0, ',', '.') }}

                                </p>

                            </div>

                            <p class="text-xl font-bold {{ $status['color'] }}">

                                {{ number_format($item['percentage'], 1, ',', '.') }}%

                            </p>

                        </div>

                        <!-- Progress Bar -->
                        <div
                            role="progressbar"
                            aria-label="Budget usage"
                            aria-valuemin="0"
                            aria-valuemax="100"
                            aria-valuenow="{{ min($item['percentage'], 100) }}"
                            class="mt-4 h-3 overflow-hidden rounded-full bg-slate-100"
                        >

                            <div
                                class="h-full rounded-full {{ $status['bar'] }}"
                                style="width: {{ min($item['percentage'], 100) }}%"
                            ></div>

                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-2">

                            <p class="text-sm font-medium {{ $status['color'] }}">

                                Rp {{ number_format(abs($item['remaining']), 0, ',', '.') }}

                                {{ $item['remaining'] < 0 ? 'over budget' : 'remaining' }}

                            </p>

                            <p class="text-xs text-slate-400">

                                {{ $selectedMonth->format('M Y') }}

                            </p>

                        </div>

                    </div>

                @empty

                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center xl:col-span-2">

                        <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-accent text-primary">

                            <svg
                                class="h-8 w-8"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.5"
                                    d="M3 5h18v14H3zM16 10h5v4h-5z"
                                />
                            </svg>

                        </div>

                        <h4 class="text-lg font-semibold text-ink">
                            No budgets yet
                        </h4>

                        <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">

                            Create your first budget for
                            {{ $selectedMonth->format('F Y') }}
                            and start managing your spending.

                        </p>

                    </div>

                @endforelse

            </div>

        </div>

        <!-- Category Availability -->
        @if ($availableCategories->isEmpty())

            <div class="rounded-xl bg-accent p-4 text-sm text-primary">

                @if ($categories->isEmpty())

                    You need at least one expense category before creating a budget.

                    <a
                        href="{{ route('categories.index') }}"
                        class="font-semibold underline"
                    >
                        Manage Categories
                    </a>

                @else

                    All expense categories already have a budget for this month.

                @endif

            </div>

        @endif

        <!-- Budget Status Guide -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6">

            <h3 class="font-semibold text-ink">
                Understanding Your Budget Status
            </h3>

            <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

                @foreach ([
                    ['On Track', 'Below 80%', 'bg-green-500'],
                    ['Near Limit', '80% to below 100%', 'bg-amber-500'],
                    ['Limit Reached', 'Exactly 100%', 'bg-amber-500'],
                    ['Over Budget', 'Above 100%', 'bg-red-500'],
                ] as [$label, $description, $color])

                    <div class="flex items-start gap-3">

                        <span class="mt-1 h-3 w-3 shrink-0 rounded-full {{ $color }}"></span>

                        <div>

                            <p class="text-sm font-medium text-ink">
                                {{ $label }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ $description }}
                            </p>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

        <!-- Footer -->
        <p class="text-center text-xs text-slate-400">
            Pocketa &mdash; Small habits. Big goals.
        </p>

    </div>

</x-app-layout>
