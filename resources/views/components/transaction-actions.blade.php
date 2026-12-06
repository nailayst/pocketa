@props(['transaction', 'categories'])

@php
    $isEditing = (string) old('edit_transaction_id') === (string) $transaction->id;
    $type = $transaction->category->type;
@endphp

<div
    x-data="{
        editOpen: {{ $isEditing && $errors->any() ? 'true' : 'false' }},
        deleteOpen: false
    }"
    @keydown.escape.window="editOpen = false; deleteOpen = false"
>

    <!-- Action Buttons -->
    <div class="flex items-center justify-end gap-2">

        <!-- Edit -->
        <button
            type="button"
            @click="editOpen = true"
            title="Edit transaction"
            aria-label="Edit transaction"
            class="rounded-lg bg-blue-50 p-2.5 text-primary transition hover:bg-blue-100"
        >
            <svg class="h-4 w-4"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M16 4l4 4M4 20l4-1L21 6l-4-4L4 15v5z"/>

            </svg>
        </button>

        <!-- Delete -->
        <button
            type="button"
            @click="deleteOpen = true"
            title="Delete transaction"
            aria-label="Delete transaction"
            class="rounded-lg bg-red-50 p-2.5 text-red-600 transition hover:bg-red-100"
        >
            <svg class="h-4 w-4"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 10v6M14 10v6"/>

            </svg>
        </button>

    </div>

    <!-- EDIT MODAL -->
    <template x-teleport="body">

        <div
            x-show="editOpen"
            x-transition.opacity
            style="display: none;"
            class="fixed inset-0 z-[100] overflow-y-auto bg-slate-900/50 backdrop-blur-sm"
        >

            <div
                class="flex min-h-full items-center justify-center p-4"
                @click.self="editOpen = false"
            >

                <div
                    role="dialog"
                    aria-modal="true"
                    aria-label="Edit transaction"
                    class="w-full max-w-lg rounded-3xl bg-white shadow-2xl"
                >

                    <!-- Header -->
                    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">

                        <div>

                            <h2 class="text-xl font-bold text-ink">
                                Edit {{ ucfirst($type) }}
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                Update your transaction details.
                            </p>

                        </div>

                        <button
                            type="button"
                            @click="editOpen = false"
                            aria-label="Close modal"
                            class="rounded-lg p-2 text-2xl text-slate-400 hover:bg-slate-100"
                        >
                            &times;
                        </button>

                    </div>

                    <!-- Edit Form -->
                    <form
                        method="POST"
                        action="{{ route('transactions.update', $transaction->id) }}"
                        class="space-y-5 p-6"
                    >

                        @csrf
                        @method('PUT')

                        <input
                            type="hidden"
                            name="edit_transaction_id"
                            value="{{ $transaction->id }}"
                        >

                        <!-- Validation Errors -->
                        @if ($isEditing && $errors->any())

                            <div class="rounded-xl bg-red-50 p-4 text-sm text-red-600">

                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach

                            </div>

                        @endif

                        <!-- Amount -->
                        <div>

                            <label
                                for="edit_amount_{{ $transaction->id }}"
                                class="mb-2 block text-sm font-medium text-ink"
                            >
                                Amount
                            </label>

                            <x-rupiah-input
                                id="edit_amount_{{ $transaction->id }}"
                                :value="$isEditing ? old('amount') : (int) $transaction->amount"
                            />

                        </div>

                        <!-- Category -->
                        <div>

                            <label class="mb-2 block text-sm font-medium text-ink">
                                Category
                            </label>

                            <select
                                name="category_id"
                                aria-label="Category"
                                required
                                class="w-full rounded-xl border-slate-300 py-3 focus:border-primary focus:ring-primary"
                            >

                                @foreach ($categories->where('type', $type) as $category)

                                    <option
                                        value="{{ $category->id }}"
                                        @selected(
                                            ($isEditing ? old('category_id') : $transaction->category_id)
                                            == $category->id
                                        )
                                    >
                                        {{ $category->name }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <!-- Transaction Date -->
                        <div>

                            <label class="mb-2 block text-sm font-medium text-ink">
                                Transaction Date
                            </label>

                            <input
                                type="date"
                                name="transaction_date"
                                aria-label="Transaction date"
                                required
                                max="{{ now()->toDateString() }}"
                                value="{{ $isEditing ? old('transaction_date') : \Illuminate\Support\Carbon::parse($transaction->transaction_date)->format('Y-m-d') }}"
                                class="w-full rounded-xl border-slate-300 py-3 focus:border-primary focus:ring-primary"
                            >

                        </div>

                        <!-- Description -->
                        <div>

                            <label class="mb-2 block text-sm font-medium text-ink">
                                Note (Optional)
                            </label>

                            <textarea
                                name="description"
                                aria-label="Note"
                                rows="2"
                                maxlength="255"
                                placeholder="Add a note..."
                                class="w-full rounded-xl border-slate-300 focus:border-primary focus:ring-primary"
                            >{{ $isEditing ? old('description') : $transaction->description }}</textarea>

                        </div>

                        <!-- Form Buttons -->
                        <div class="flex gap-3 pt-2">

                            <button
                                type="button"
                                @click="editOpen = false"
                                class="flex-1 rounded-xl border border-slate-200 py-3.5 text-sm font-medium text-slate-600 hover:bg-slate-50"
                            >
                                Cancel
                            </button>

                            <button
                                type="submit"
                                class="flex-1 rounded-xl bg-primary py-3.5 text-sm font-semibold text-white hover:bg-blue-900"
                            >
                                Save Changes
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </template>

    <!-- DELETE MODAL -->
    <template x-teleport="body">

        <div
            x-show="deleteOpen"
            x-transition.opacity
            style="display: none;"
            class="fixed inset-0 z-[100] overflow-y-auto bg-slate-900/50 backdrop-blur-sm"
        >

            <div
                class="flex min-h-full items-center justify-center p-4"
                @click.self="deleteOpen = false"
            >

                <div
                    role="dialog"
                    aria-modal="true"
                    aria-label="Delete transaction"
                    class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl"
                >

                    <!-- Delete Icon -->
                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-red-600">

                        <svg class="h-7 w-7"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 10v6M14 10v6"/>

                        </svg>

                    </div>

                    <h2 class="text-xl font-bold text-ink">
                        Delete Transaction?
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-slate-500">
                        Are you sure you want to delete this transaction?
                        This action cannot be undone.
                    </p>

                    <!-- Transaction Summary -->
                    <div class="my-5 rounded-xl bg-slate-50 p-4">

                        <p class="text-sm text-slate-500">
                            {{ $transaction->description ?: $transaction->category->name }}
                        </p>

                        <p class="mt-1 text-xl font-bold text-ink">
                            Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            {{ ucfirst($type) }}
                        </p>

                    </div>

                    <!-- Buttons -->
                    <div class="flex flex-wrap justify-end gap-3">

                        <button
                            type="button"
                            @click="deleteOpen = false"
                            class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-medium text-slate-600 hover:bg-slate-50"
                        >
                            Cancel
                        </button>

                        <form
                            method="POST"
                            action="{{ route('transactions.destroy', $transaction->id) }}"
                        >

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="rounded-xl bg-red-600 px-5 py-3 text-sm font-semibold text-white hover:bg-red-700"
                            >
                                Delete Transaction
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </template>

</div>
