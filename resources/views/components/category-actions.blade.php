
@props(['category'])

@php
    $isEditing =
        old('form_action') === 'edit' &&
        (string) old('edit_category_id') === (string) $category->id;

    $hasTransactions = $category->transactions_count > 0;

    $hasBudgets = $category->budgets_count > 0;

    $isLocked = $hasTransactions || $hasBudgets;

    $isIncome = $category->type === 'income';

    $lockReason = match (true) {
        $hasTransactions && $hasBudgets =>
            'This category contains transactions and budgets',

        $hasTransactions =>
            'This category contains transactions',

        $hasBudgets =>
            'This category is used by a budget',

        default => '',
    };
@endphp

<div
    x-data="{
        editOpen: @js($isEditing && $errors->any()),
        deleteOpen: false
    }"
    @keydown.escape.window="editOpen = false; deleteOpen = false"
>

    <!-- Action Buttons -->
    <div class="flex items-center justify-end gap-2">

        <!-- Edit Button -->
        <button
            type="button"
            @click="editOpen = true"
            title="Edit category"
            aria-label="Edit category"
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

        <!-- Delete Button -->
        @if ($isLocked)

            <button
                type="button"
                disabled
                title="{{ $lockReason }}"
                aria-label="{{ $lockReason }}"
                class="cursor-not-allowed rounded-lg bg-slate-100 p-2.5 text-slate-400"
            >

                <svg class="h-4 w-4"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M7 11V7a5 5 0 0110 0v4M5 11h14v10H5z"/>

                </svg>

            </button>

        @else

            <button
                type="button"
                @click="deleteOpen = true"
                title="Delete category"
                aria-label="Delete category"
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

        @endif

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
                    aria-label="Edit category"
                    class="w-full max-w-md rounded-3xl bg-white shadow-2xl"
                >

                    <!-- Header -->
                    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">

                        <div>

                            <h2 class="text-xl font-bold text-ink">
                                Edit Category
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                Update your category name.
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

                    <!-- Form -->
                    <form
                        method="POST"
                        action="{{ route('categories.update', $category->id) }}"
                        class="space-y-5 p-6"
                    >

                        @csrf
                        @method('PUT')

                        <input
                            type="hidden"
                            name="form_action"
                            value="edit"
                        >

                        <input
                            type="hidden"
                            name="edit_category_id"
                            value="{{ $category->id }}"
                        >

                        <!-- Category Type -->
                        <div>

                            <label class="mb-2 block text-sm font-medium text-ink">
                                Category Type
                            </label>

                            <div class="rounded-xl px-4 py-3 text-sm font-semibold
                                {{ $isIncome
                                    ? 'bg-green-50 text-green-700'
                                    : 'bg-red-50 text-red-700' }}">

                                {{ ucfirst($category->type) }}

                            </div>

                            <p class="mt-2 text-xs text-slate-400">
                                Category type cannot be changed.
                            </p>

                        </div>

                        <!-- Category Name -->
                        <div>

                            <label
                                for="edit_category_name_{{ $category->id }}"
                                class="mb-2 block text-sm font-medium text-ink"
                            >
                                Category Name
                            </label>

                            <input
                                type="text"
                                id="edit_category_name_{{ $category->id }}"
                                name="name"
                                required
                                maxlength="100"
                                autocomplete="off"
                                value="{{ $isEditing ? old('name') : $category->name }}"
                                class="w-full rounded-xl border-slate-300 py-3 focus:border-primary focus:ring-primary"
                            >

                            @if ($isEditing)

                                @foreach ($errors->all() as $error)

                                    <p class="mt-2 text-sm text-red-600">
                                        {{ $error }}
                                    </p>

                                @endforeach

                            @endif

                        </div>

                        <!-- Category Usage Information -->
                        @if ($isLocked)

                            <div class="rounded-xl bg-accent p-4 text-xs leading-relaxed text-primary">

                                This category is currently used by

                                {{ $category->transactions_count }}

                                {{ \Illuminate\Support\Str::plural('transaction', $category->transactions_count) }}

                                and

                                {{ $category->budgets_count }}

                                {{ \Illuminate\Support\Str::plural('budget', $category->budgets_count) }}.

                                You can rename it, but you cannot delete it while it is in use.

                            </div>

                        @endif

                        <!-- Buttons -->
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
    @unless ($isLocked)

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
                        aria-label="Delete category"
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
                            Delete Category?
                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-slate-500">
                            Are you sure you want to delete this category?
                            This action cannot be undone.
                        </p>

                        <!-- Category Summary -->
                        <div class="my-5 rounded-xl bg-slate-50 p-4">

                            <p class="break-words text-lg font-semibold text-ink">

                                {{ $category->name }}

                            </p>

                            <p class="mt-1 text-sm
                                {{ $isIncome
                                    ? 'text-green-600'
                                    : 'text-red-600' }}">

                                {{ ucfirst($category->type) }}

                            </p>

                            <p class="mt-2 text-xs text-slate-400">

                                0 transactions &middot; 0 budgets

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
                                action="{{ route('categories.destroy', $category->id) }}"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="rounded-xl bg-red-600 px-5 py-3 text-sm font-semibold text-white hover:bg-red-700"
                                >
                                    Delete Category
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </template>

    @endunless

</div>
