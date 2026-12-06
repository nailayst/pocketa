@props(['categories'])

<div class="rounded-2xl border border-slate-200 bg-white p-6">

    <!-- Header -->
    <div class="mb-5">

        <h2 class="text-lg font-bold text-ink">
            Search & Filter
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Find and organize your transactions.
        </p>

    </div>

    <!-- Filter Form -->
    <form
        method="GET"
        action="{{ route('transactions.index') }}"
        class="space-y-5"
        x-data="{
            type: @js(request('type', '') ?? ''),
            category: @js((string) request('category_id', '')),
            categories: @js($categories->map->only(['id', 'name', 'type'])->values())
        }"
    >

        <!-- Search -->
        <div>

            <label for="search"
                   class="mb-2 block text-sm font-medium text-ink">
                Search
            </label>

            <div class="relative">

                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">

                    <svg class="h-5 w-5 text-slate-400"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="1.8"
                              d="m21 21-4.35-4.35M19 11a8 8 0 1 1-16 0 8 8 0 0 1 16 0z"/>

                    </svg>

                </div>

                <input
                    type="search"
                    id="search"
                    name="search"
                    maxlength="255"
                    value="{{ request('search') }}"
                    placeholder="Search by description or category..."
                    class="w-full rounded-xl border-slate-300 py-3 pl-12 pr-4 text-sm focus:border-primary focus:ring-primary"
                >

            </div>

        </div>

        <!-- Filter Grid -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <!-- Type -->
            <div>

                <label for="filter_type"
                       class="mb-2 block text-sm font-medium text-ink">
                    Type
                </label>

                <select
                    id="filter_type"
                    name="type"
                    x-model="type"
                    @change="category = ''"
                    class="w-full rounded-xl border-slate-300 py-3 text-sm focus:border-primary focus:ring-primary"
                >

                    <option value="">All Types</option>
                    <option value="income">Income</option>
                    <option value="expense">Expense</option>

                </select>

            </div>

            <!-- Category -->
            <div>

                <label for="filter_category"
                       class="mb-2 block text-sm font-medium text-ink">
                    Category
                </label>

                <select
                    id="filter_category"
                    name="category_id"
                    x-model="category"
                    class="w-full rounded-xl border-slate-300 py-3 text-sm focus:border-primary focus:ring-primary"
                >

                    <option value="">All Categories</option>

                    <template
                        x-for="item in categories.filter(item => !type || item.type === type)"
                        :key="item.id"
                    >

                        <option
                            :value="String(item.id)"
                            x-text="item.name"
                        ></option>

                    </template>

                </select>

            </div>

            <!-- Start Date -->
            <div>

                <label for="date_from"
                       class="mb-2 block text-sm font-medium text-ink">
                    From Date
                </label>

                <input
                    type="date"
                    id="date_from"
                    name="date_from"
                    value="{{ request('date_from') }}"
                    class="w-full rounded-xl border-slate-300 py-3 text-sm focus:border-primary focus:ring-primary"
                >

            </div>

            <!-- End Date -->
            <div>

                <label for="date_to"
                       class="mb-2 block text-sm font-medium text-ink">
                    To Date
                </label>

                <input
                    type="date"
                    id="date_to"
                    name="date_to"
                    value="{{ request('date_to') }}"
                    class="w-full rounded-xl border-slate-300 py-3 text-sm focus:border-primary focus:ring-primary"
                >

            </div>

        </div>

        <!-- Filter Buttons -->
        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-5">

            <a
                href="{{ route('transactions.index') }}"
                class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-5 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50"
            >
                Reset
            </a>

            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-900"
            >

                <svg class="h-4 w-4"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 5h16l-6 7v6l-4 2v-8L4 5z"/>

                </svg>

                Apply Filters

            </button>

        </div>

    </form>

</div>