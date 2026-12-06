
<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold text-primary">
            Add Transaction
        </h2>
    </x-slot>

    <div class="mx-auto max-w-3xl px-6 py-8">

        <a href="{{ route('transactions.index') }}"
           class="text-sm font-medium text-primary">
            &larr; Back to transactions
        </a>

        <h1 class="mt-6 text-3xl font-bold text-ink">
            Add Transaction
        </h1>

        <p class="mt-2 text-slate-500">
            Record a new income or expense.
        </p>

        <form method="POST"
              action="{{ route('transactions.store') }}"
              x-data="{
                  type: @js(old('type', 'expense')),
                  category: @js((string) old('category_id', ''))
              }"
              class="mt-8 space-y-6 rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">

            @csrf

            <input type="hidden" name="type" :value="type">

            <!-- Transaction Type -->
            <div>

                <label class="mb-3 block text-sm font-semibold text-ink">
                    Transaction Type
                </label>

                <div class="grid grid-cols-2 gap-4">

                    <!-- Income -->
                    <button type="button"
                            @click="type = 'income'; category = ''"
                            :aria-pressed="type === 'income'"
                            :class="type === 'income'
                                ? 'border-green-500 bg-green-50 text-income'
                                : 'border-slate-200 bg-white text-slate-500'"
                            class="flex flex-col items-center rounded-2xl border-2 p-5 transition hover:border-green-400">

                        <svg class="mb-3 h-7 w-7"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M19 5L5 19M5 7v12h12"/>
                        </svg>

                        <span class="font-semibold">
                            Income
                        </span>

                        <span class="mt-1 text-xs">
                            Money in
                        </span>

                    </button>

                    <!-- Expense -->
                    <button type="button"
                            @click="type = 'expense'; category = ''"
                            :aria-pressed="type === 'expense'"
                            :class="type === 'expense'
                                ? 'border-red-500 bg-red-50 text-expense'
                                : 'border-slate-200 bg-white text-slate-500'"
                            class="flex flex-col items-center rounded-2xl border-2 p-5 transition hover:border-red-400">

                        <svg class="mb-3 h-7 w-7"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M5 19L19 5M7 5h12v12"/>
                        </svg>

                        <span class="font-semibold">
                            Expense
                        </span>

                        <span class="mt-1 text-xs">
                            Money out
                        </span>

                    </button>

                </div>

                @error('type')
                    <p class="mt-2 text-sm text-expense">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <!-- Amount -->
            <div>

                <label for="amount"
                       class="mb-2 block text-sm font-semibold text-ink">
                    Amount
                </label>

                <div class="flex items-center rounded-xl border border-slate-300 focus-within:border-primary">

                    <span class="pl-4 text-lg font-medium text-slate-400">
                        Rp
                    </span>

                    <input type="number"
                           id="amount"
                           name="amount"
                           min="1"
                           max="9999999999999"
                           step="1"
                           required
                           value="{{ old('amount') }}"
                           placeholder="0"
                           class="w-full rounded-xl border-0 bg-transparent px-4 py-4 text-2xl font-bold text-ink focus:ring-0">

                </div>

                @error('amount')
                    <p class="mt-2 text-sm text-expense">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <!-- Category -->
            <div>

                <label for="category_id"
                       class="mb-2 block text-sm font-semibold text-ink">
                    Category
                </label>

                <select id="category_id"
                        name="category_id"
                        x-model="category"
                        required
                        class="w-full rounded-xl border-slate-300 py-3 focus:border-primary focus:ring-primary">

                    <option value=""
                            x-text="'Select ' + type + ' category'">
                        Select a category
                    </option>

                    @foreach ($categories as $item)

                        <template x-if="type === '{{ $item->type }}'">

                            <option value="{{ $item->id }}">
                                {{ $item->name }}
                            </option>

                        </template>

                    @endforeach

                </select>

                @error('category_id')
                    <p class="mt-2 text-sm text-expense">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <!-- Transaction Date -->
            <div>

                <label for="transaction_date"
                       class="mb-2 block text-sm font-semibold text-ink">
                    Transaction Date
                </label>

                <input type="date"
                       id="transaction_date"
                       name="transaction_date"
                       value="{{ old('transaction_date', now()->toDateString()) }}"
                       max="{{ now()->toDateString() }}"
                       required
                       class="w-full rounded-xl border-slate-300 py-3 focus:border-primary focus:ring-primary">

                @error('transaction_date')
                    <p class="mt-2 text-sm text-expense">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <!-- Description -->
            <div>

                <label for="description"
                       class="mb-2 block text-sm font-semibold text-ink">
                    Description
                    <span class="font-normal text-slate-400">
                        (Optional)
                    </span>
                </label>

                <textarea id="description"
                          name="description"
                          rows="4"
                          maxlength="255"
                          placeholder="What was this transaction for?"
                          class="w-full rounded-xl border-slate-300 focus:border-primary focus:ring-primary">{{ old('description') }}</textarea>

                @error('description')
                    <p class="mt-2 text-sm text-expense">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-6">

                <a href="{{ route('transactions.index') }}"
                   class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-medium text-slate-600 hover:bg-slate-50">
                    Cancel
                </a>

                <button type="submit"
                        :class="type === 'income'
                            ? 'bg-green-600 hover:bg-green-700'
                            : 'bg-red-600 hover:bg-red-700'"
                        class="rounded-xl px-6 py-3 text-sm font-semibold text-white transition">

                    <span x-text="type === 'income'
                        ? 'Save Income'
                        : 'Save Expense'">
                        Save Transaction
                    </span>

                </button>

            </div>

        </form>

    </div>

</x-app-layout>
