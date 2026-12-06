
@props(['categories', 'selectedMonth'])

<div
    x-data="{
        open: @js($errors->any() && old('form_action') === 'create_budget')
    }"
    @keydown.escape.window="open = false"
>

    <button
        type="button"
        @click="open = true"
        @disabled($categories->isEmpty())
        class="inline-flex items-center gap-2 rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-900 disabled:cursor-not-allowed disabled:opacity-50"
    >
        <span class="text-lg">+</span>
        Add Budget
    </button>

    <template x-teleport="body">

        <div
            x-show="open"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4"
            role="dialog"
            aria-modal="true"
            aria-label="Add Budget"
        >

            <div
                x-show="open"
                x-transition.opacity
                @click="open = false"
                class="absolute inset-0 bg-slate-900/50"
            ></div>

            <div
                x-show="open"
                x-transition
                class="relative max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl bg-white p-6 shadow-xl"
            >

                <div class="flex items-start justify-between gap-4">

                    <div>
                        <h3 class="text-xl font-bold text-primary">
                            Add Budget
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Set a monthly spending limit.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="open = false"
                        aria-label="Close"
                        class="text-2xl text-slate-400 hover:text-slate-700"
                    >
                        &times;
                    </button>

                </div>

                <form
                    method="POST"
                    action="{{ route('budgets.store') }}"
                    class="mt-6 space-y-5"
                >

                    @csrf

                    <input
                        type="hidden"
                        name="form_action"
                        value="create_budget"
                    >

                    <input
                        type="hidden"
                        name="month"
                        value="{{ $selectedMonth->format('Y-m') }}"
                    >

                    @if ($errors->any() && old('form_action') === 'create_budget')

                        <div class="rounded-xl bg-red-50 p-4 text-sm text-red-600">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>

                    @endif

                    <div>

                        <label
                            for="budget_category"
                            class="mb-2 block text-sm font-medium text-ink"
                        >
                            Expense Category
                        </label>

                        <select
                            id="budget_category"
                            name="category_id"
                            required
                            class="w-full rounded-xl border-slate-300 focus:border-primary focus:ring-primary"
                        >

                            <option value="">
                                Select category
                            </option>

                            @foreach ($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    @selected(
                                        old('form_action') === 'create_budget'
                                        && old('category_id') == $category->id
                                    )
                                >
                                    {{ $category->name }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div>

                        <label class="mb-2 block text-sm font-medium text-ink">
                            Budget Month
                        </label>

                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">

                            {{ $selectedMonth->format('F Y') }}

                        </div>

                    </div>

                    <div>

                        <label
                            for="budget_amount"
                            class="mb-2 block text-sm font-medium text-ink"
                        >
                            Budget Amount
                        </label>

                        <x-rupiah-input
                            id="budget_amount"
                            :value="old('form_action') === 'create_budget' ? old('amount', '') : ''"
                        />

                        <p class="mt-2 text-xs text-slate-400">
                            Maximum spending for this category.
                        </p>

                    </div>

                    <div class="rounded-xl bg-accent p-4 text-sm text-primary">

                        Your budget usage will automatically update
                        based on your recorded expenses.

                    </div>

                    <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">

                        <button
                            type="button"
                            @click="open = false"
                            class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-medium text-slate-600 hover:bg-slate-50"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white hover:bg-blue-900"
                        >
                            Save Budget
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </template>

</div>
