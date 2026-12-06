
@props(['budget'])

@php
    $isEditing = old('form_action') === 'edit_budget'
        && (string) old('edit_budget_id') === (string) $budget->id;
@endphp

<div
    x-data="{
        editOpen: @js($errors->any() && $isEditing),
        deleteOpen: false
    }"
    @keydown.escape.window="editOpen = false; deleteOpen = false"
    class="flex items-center gap-2"
>

    <!-- Edit Button -->
    <button
        type="button"
        @click="editOpen = true"
        title="Edit Budget"
        aria-label="Edit Budget"
        class="rounded-lg bg-blue-50 p-2 text-primary hover:bg-blue-100"
    >

        <svg
            class="h-4 w-4"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1.8"
                d="m16 3 5 5M4 20l4-1L21 6l-4-4L4 15v5z"
            />
        </svg>

    </button>

    <!-- Delete Button -->
    <button
        type="button"
        @click="deleteOpen = true"
        title="Delete Budget"
        aria-label="Delete Budget"
        class="rounded-lg bg-red-50 p-2 text-expense hover:bg-red-100"
    >

        <svg
            class="h-4 w-4"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1.8"
                d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"
            />
        </svg>

    </button>

    <template x-teleport="body">

        <div
            x-show="editOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4"
            role="dialog"
            aria-modal="true"
            aria-label="Edit Budget"
        >

            <div
                @click="editOpen = false"
                class="absolute inset-0 bg-slate-900/50"
            ></div>

            <div
                x-show="editOpen"
                x-transition
                class="relative max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl bg-white p-6 shadow-xl"
            >

                <h3 class="text-xl font-bold text-primary">
                    Edit Budget
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Update your monthly spending limit.
                </p>

                <form
                    method="POST"
                    action="{{ route('budgets.update', $budget) }}"
                    class="mt-6 space-y-5"
                >

                    @csrf
                    @method('PUT')

                    <input
                        type="hidden"
                        name="form_action"
                        value="edit_budget"
                    >

                    <input
                        type="hidden"
                        name="edit_budget_id"
                        value="{{ $budget->id }}"
                    >

                    @if ($errors->any() && $isEditing)

                        <div class="rounded-xl bg-red-50 p-4 text-sm text-red-600">

                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach

                        </div>

                    @endif

                    <div class="space-y-2 rounded-xl bg-slate-50 p-4">

                        <p class="text-xs text-slate-500">
                            Expense Category
                        </p>

                        <p class="font-semibold text-ink">
                            {{ $budget->category->name }}
                        </p>

                        <p class="text-xs text-slate-500">
                            Budget Month
                        </p>

                        <p class="font-semibold text-ink">
                            {{ $budget->month->format('F Y') }}
                        </p>

                    </div>

                    <div>

                        <label
                            for="edit_budget_amount_{{ $budget->id }}"
                            class="mb-2 block text-sm font-medium text-ink"
                        >
                            Budget Amount
                        </label>

                        <x-rupiah-input
                            id="edit_budget_amount_{{ $budget->id }}"
                            :value="$isEditing ? old('amount') : (int) $budget->amount"
                        />

                    </div>

                    <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">

                        <button
                            type="button"
                            @click="editOpen = false"
                            class="rounded-xl border border-slate-200 px-5 py-3 text-sm text-slate-600 hover:bg-slate-50"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white hover:bg-blue-900"
                        >
                            Save Changes
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </template>

    <!-- Delete Confirmation -->
    <template x-teleport="body">

        <div
            x-show="deleteOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-label="Delete Budget"
        >

            <div
                @click="deleteOpen = false"
                class="absolute inset-0 bg-slate-900/50"
            ></div>

            <div
                x-show="deleteOpen"
                x-transition
                class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-xl"
            >

                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-xl text-expense">
                    !
                </div>

                <h3 class="text-xl font-bold text-ink">
                    Delete Budget?
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    This will permanently remove the selected budget.
                    Your recorded transactions will not be deleted.
                </p>

                <div class="mt-5 rounded-xl bg-slate-50 p-4">

                    <p class="font-semibold text-ink">
                        {{ $budget->category->name }}
                    </p>

                    <p class="mt-1 text-sm text-slate-500">
                        {{ $budget->month->format('F Y') }}
                    </p>

                    <p class="mt-2 font-bold text-primary">
                        Rp {{ number_format($budget->amount, 0, ',', '.') }}
                    </p>

                </div>

                <form
                    method="POST"
                    action="{{ route('budgets.destroy', $budget) }}"
                    class="mt-6 flex justify-end gap-3"
                >

                    @csrf
                    @method('DELETE')

                    <button
                        type="button"
                        @click="deleteOpen = false"
                        class="rounded-xl border border-slate-200 px-5 py-3 text-sm text-slate-600"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="rounded-xl bg-red-600 px-5 py-3 text-sm font-semibold text-white hover:bg-red-700"
                    >
                        Delete Budget
                    </button>

                </form>

            </div>

        </div>

    </template>

</div>
