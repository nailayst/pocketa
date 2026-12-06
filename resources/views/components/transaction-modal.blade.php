@props(['categories', 'source' => 'dashboard'])

<div x-data="{
    open: @js($errors->any() && old('source') === $source),
    type: @js(old('type', 'expense')),
    category: @js((string) old('category_id', '')),
    categories: @js($categories->map->only(['id', 'name', 'type'])->values()),

    showModal(value) {
        this.type = value;
        this.category = '';
        this.open = true;
    }
}"
@keydown.escape.window="open = false">

    <!-- Transaction Buttons -->
    <div class="flex flex-wrap gap-3">

        <button type="button"
                @click="showModal('income')"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-green-200 bg-green-50 px-5 py-3 text-sm font-semibold text-green-700 transition hover:bg-green-100">

            <span class="text-lg">+</span>
            Add Income

        </button>

        <button type="button"
                @click="showModal('expense')"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-sm font-semibold text-red-700 transition hover:bg-red-100">

            <span class="text-lg">−</span>
            Add Expense

        </button>

    </div>

    <!-- Modal -->
    <template x-teleport="body">

        <div x-show="open"
             x-transition.opacity
             style="display: none;"
             class="fixed inset-0 z-[100] overflow-y-auto">

            <!-- Overlay -->
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm"
                 @click="open = false">
            </div>

            <div class="relative flex min-h-full items-center justify-center p-4">

                <div role="dialog"
                     aria-modal="true"
                     aria-labelledby="transaction-modal-title"
                     @click.outside="open = false"
                     class="relative w-full max-w-lg overflow-hidden rounded-3xl bg-white shadow-2xl">

                    <!-- Header -->
                    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">

                        <div class="flex items-center gap-3">

                            <div :class="type === 'income'
                                ? 'bg-green-50 text-green-600'
                                : 'bg-red-50 text-red-600'"
                                class="flex h-11 w-11 items-center justify-center rounded-xl text-2xl">

                                <span x-text="type === 'income' ? '↙' : '↗'"></span>

                            </div>

                            <div>
                                <h2 id="transaction-modal-title"
                                    class="text-lg font-bold text-ink"
                                    x-text="type === 'income' ? 'Add Income' : 'Add Expense'">
                                </h2>

                                <p class="text-xs text-slate-400"
                                   x-text="type === 'income'
                                   ? 'Record money coming in'
                                   : 'Record money going out'">
                                </p>
                            </div>

                        </div>

                        <button type="button"
                                @click="open = false"
                                aria-label="Close modal"
                                class="rounded-lg p-2 text-xl text-slate-400 hover:bg-slate-100">
                            &times;
                        </button>

                    </div>

                    <!-- Form -->
                    <form method="POST"
                          action="{{ route('transactions.store') }}"
                          class="space-y-5 p-6">

                        @csrf

                        <input type="hidden" name="type" :value="type">

                        <input type="hidden" name="source" value="{{ $source }}">

                        @error('type')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <!-- Amount -->
                        <div>

                            <label for="modal_amount"
                                   class="mb-2 block text-sm font-medium text-slate-600">
                                Amount
                            </label>

                            <x-rupiah-input
                                id="modal_amount"
                                :value="old('amount', '')"
                            />

                            @error('amount')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <!-- Category -->
                        <div>

                            <label for="modal_category"
                                   class="mb-2 block text-sm font-medium text-ink">
                                Category
                            </label>

                            <select id="modal_category"
                                    name="category_id"
                                    x-model="category"
                                    required
                                    class="w-full rounded-xl border-slate-300 py-3 focus:border-primary focus:ring-primary">

                                <option value="">Choose category</option>

                                <template x-for="item in categories.filter(item => item.type === type)"
                                          :key="item.id">

                                    <option :value="String(item.id)"
                                            x-text="item.name">
                                    </option>

                                </template>

                            </select>

                            @error('category_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                        </div>

                        <!-- Date -->
                        <div>

                            <label for="modal_date"
                                   class="mb-2 block text-sm font-medium text-ink">
                                Date
                            </label>

                            <input type="date"
                                   id="modal_date"
                                   name="transaction_date"
                                   required
                                   max="{{ now()->toDateString() }}"
                                   value="{{ old('transaction_date', now()->toDateString()) }}"
                                   class="w-full rounded-xl border-slate-300 py-3 focus:border-primary focus:ring-primary">

                            @error('transaction_date')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                        </div>

                        <!-- Note -->
                        <div>

                            <label for="modal_description"
                                   class="mb-2 block text-sm font-medium text-ink">
                                Note
                                <span class="font-normal text-slate-400">(Optional)</span>
                            </label>

                            <textarea id="modal_description"
                                      name="description"
                                      rows="2"
                                      maxlength="255"
                                      placeholder="Add a note..."
                                      class="w-full rounded-xl border-slate-300 focus:border-primary focus:ring-primary">{{ old('description') }}</textarea>

                            @error('description')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                        </div>

                        <!-- Save -->
                        <button type="submit"
                                :class="type === 'income'
                                    ? 'bg-green-600 hover:bg-green-700'
                                    : 'bg-red-600 hover:bg-red-700'"
                                class="w-full rounded-xl py-4 text-sm font-semibold text-white transition">

                            <span x-text="type === 'income'
                                ? 'Save Income'
                                : 'Save Expense'">
                            </span>

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </template>

</div>
