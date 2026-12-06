
<x-app-layout>

    <x-slot name="header">

        <h2 class="text-xl font-semibold text-primary">
            Categories
        </h2>

    </x-slot>

    <div class="space-y-6 px-6 py-8">

        <!-- Page Header -->
        <div>

            <h1 class="text-3xl font-bold text-ink">
                Categories
            </h1>

            <p class="mt-2 text-slate-500">
                Organize your income and expenses with personalized categories.
            </p>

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
                    class="text-xl text-green-600"
                >
                    &times;
                </button>

            </div>

        @endif

        <!-- Error Notification -->
        @if (session('error'))

            <div
                role="alert"
                x-data="{ show: true }"
                x-show="show"
                class="flex items-center justify-between rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-600"
            >

                <span>{{ session('error') }}</span>

                <button
                    type="button"
                    @click="show = false"
                    aria-label="Dismiss notification"
                    class="text-xl text-red-600"
                >
                    &times;
                </button>

            </div>

        @endif

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

            <!-- Total Categories -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6">

                <div class="flex items-center justify-between">

                    <p class="text-sm font-medium text-slate-500">
                        Total Categories
                    </p>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-primary">

                        <svg class="h-5 w-5"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z"/>

                        </svg>

                    </div>

                </div>

                <p class="mt-4 text-3xl font-bold text-ink">

                    {{ $incomeCategories->count() + $expenseCategories->count() }}

                </p>

                <p class="mt-2 text-xs text-slate-400">
                    All your financial categories
                </p>

            </div>

            <!-- Income Categories -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6">

                <div class="flex items-center justify-between">

                    <p class="text-sm font-medium text-slate-500">
                        Income Categories
                    </p>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-2xl text-green-600">
                        ↙
                    </div>

                </div>

                <p class="mt-4 text-3xl font-bold text-green-600">
                    {{ $incomeCategories->count() }}
                </p>

                <p class="mt-2 text-xs text-slate-400">
                    Categories for money coming in
                </p>

            </div>

            <!-- Expense Categories -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6">

                <div class="flex items-center justify-between">

                    <p class="text-sm font-medium text-slate-500">
                        Expense Categories
                    </p>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-2xl text-red-600">
                        ↗
                    </div>

                </div>

                <p class="mt-4 text-3xl font-bold text-red-600">
                    {{ $expenseCategories->count() }}
                </p>

                <p class="mt-2 text-xs text-slate-400">
                    Categories for money going out
                </p>

            </div>

        </div>

        <!-- Category Groups -->
        @foreach ([
            [
                'type' => 'income',
                'title' => 'Income Categories',
                'description' => 'Manage categories for your sources of income.',
                'categories' => $incomeCategories,
            ],
            [
                'type' => 'expense',
                'title' => 'Expense Categories',
                'description' => 'Manage categories for your daily expenses.',
                'categories' => $expenseCategories,
            ],
        ] as $group)

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">

                <!-- Group Header -->
                <div class="flex flex-col gap-4 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">

                    <div class="flex items-center gap-3">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-2xl
                            {{ $group['type'] === 'income'
                                ? 'bg-green-50 text-green-600'
                                : 'bg-red-50 text-red-600' }}">

                            {{ $group['type'] === 'income' ? '↙' : '↗' }}

                        </div>

                        <div>

                            <h2 class="text-lg font-bold text-ink">
                                {{ $group['title'] }}
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ $group['description'] }}
                            </p>

                        </div>

                    </div>

                    <x-category-modal :type="$group['type']" />

                </div>

                <!-- Category List -->
                @if ($group['categories']->isNotEmpty())

                    <div class="divide-y divide-slate-100">

                        @foreach ($group['categories'] as $category)

                            <div class="flex items-center justify-between gap-4 px-6 py-4 transition hover:bg-slate-50">

                                <div class="flex min-w-0 items-center gap-4">

                                    <!-- Category Icon -->
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl
                                        {{ $category->type === 'income'
                                            ? 'bg-green-50 text-green-600'
                                            : 'bg-red-50 text-red-600' }}">

                                        <svg class="h-5 w-5"
                                             fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="1.8"
                                                  d="M3 3h8l10 10-8 8L3 11V3zM7.5 7.5h.01"/>

                                        </svg>

                                    </div>

                                    <!-- Category Information -->
                                    <div class="min-w-0">

                                        <p class="break-words text-sm font-semibold text-ink">
                                            {{ $category->name }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">

                                            {{ $category->transactions_count }}

                                            {{ $category->transactions_count === 1
                                                ? 'transaction'
                                                : 'transactions' }}

                                        </p>

                                    </div>

                                </div>

                                <!-- Actions -->
                                <div class="shrink-0">

                                    <x-category-actions :category="$category" />

                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <!-- Empty State -->
                    <div class="flex flex-col items-center px-6 py-12 text-center">

                        <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">

                            <svg class="h-7 w-7"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="1.5"
                                      d="M3 3h8l10 10-8 8L3 11V3zM7.5 7.5h.01"/>

                            </svg>

                        </div>

                        <h3 class="font-semibold text-ink">
                            No {{ $group['type'] }} categories yet
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            Add a category to organize your transactions.
                        </p>

                    </div>

                @endif

            </div>

        @endforeach

        <!-- Information -->
        <div class="flex items-start gap-3 rounded-2xl border border-blue-100 bg-blue-50 p-5">

            <svg class="mt-0.5 h-5 w-5 shrink-0 text-primary"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.8"
                      d="M12 11v5M12 7h.01M22 12a10 10 0 11-20 0 10 10 0 0120 0z"/>

            </svg>

            <div>

                <p class="text-sm font-semibold text-primary">
                    About Categories
                </p>

                <p class="mt-1 text-sm leading-relaxed text-slate-600">
                    Categories containing transactions cannot be deleted.
                    You can still rename them without affecting your transaction amounts.
                </p>

            </div>

        </div>

        <!-- Footer -->
        <p class="text-center text-xs text-slate-400">
            Pocketa &mdash; Small habits. Big goals.
        </p>

    </div>

</x-app-layout>
