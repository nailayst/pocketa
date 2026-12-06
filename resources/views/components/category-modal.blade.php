
@props(['type'])

@php
    $isIncome = $type === 'income';
@endphp

<div
    x-data="{
        open: @js(
            $errors->any() &&
            old('form_action') === 'create' &&
            old('type') === $type
        )
    }"
    @keydown.escape.window="open = false"
>

    <!-- Add Category Button -->
    <button
        type="button"
        @click="open = true"
        class="inline-flex items-center justify-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold transition
        {{ $isIncome
            ? 'border-green-200 bg-green-50 text-green-700 hover:bg-green-100'
            : 'border-red-200 bg-red-50 text-red-700 hover:bg-red-100' }}"
    >
        <span class="text-lg">+</span>
        Add Category
    </button>

    <!-- Modal -->
    <template x-teleport="body">

        <div
            x-show="open"
            x-transition.opacity
            style="display: none;"
            class="fixed inset-0 z-[100] overflow-y-auto bg-slate-900/50 backdrop-blur-sm"
        >

            <div
                class="flex min-h-full items-center justify-center p-4"
                @click.self="open = false"
            >

                <div
                    role="dialog"
                    aria-modal="true"
                    aria-label="Add {{ ucfirst($type) }} Category"
                    class="w-full max-w-md rounded-3xl bg-white shadow-2xl"
                >

                    <!-- Header -->
                    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">

                        <div class="flex items-center gap-3">

                            <div class="flex h-11 w-11 items-center justify-center rounded-xl text-2xl
                                {{ $isIncome
                                    ? 'bg-green-50 text-green-600'
                                    : 'bg-red-50 text-red-600' }}">

                                {{ $isIncome ? '↙' : '↗' }}

                            </div>

                            <div>

                                <h2 class="text-lg font-bold text-ink">
                                    Add {{ ucfirst($type) }} Category
                                </h2>

                                <p class="mt-1 text-xs text-slate-500">
                                    Organize your financial activity.
                                </p>

                            </div>

                        </div>

                        <button
                            type="button"
                            @click="open = false"
                            aria-label="Close modal"
                            class="rounded-lg p-2 text-2xl text-slate-400 hover:bg-slate-100"
                        >
                            &times;
                        </button>

                    </div>

                    <!-- Form -->
                    <form
                        method="POST"
                        action="{{ route('categories.store') }}"
                        class="space-y-5 p-6"
                    >

                        @csrf

                        <input type="hidden" name="type" value="{{ $type }}">

                        <input type="hidden" name="form_action" value="create">

                        <!-- Category Type -->
                        <div>

                            <label class="mb-2 block text-sm font-medium text-ink">
                                Category Type
                            </label>

                            <div class="rounded-xl px-4 py-3 text-sm font-semibold
                                {{ $isIncome
                                    ? 'bg-green-50 text-green-700'
                                    : 'bg-red-50 text-red-700' }}">

                                {{ ucfirst($type) }}

                            </div>

                        </div>

                        <!-- Category Name -->
                        <div>

                            <label
                                for="category_name_{{ $type }}"
                                class="mb-2 block text-sm font-medium text-ink"
                            >
                                Category Name
                            </label>

                            <input
                                type="text"
                                id="category_name_{{ $type }}"
                                name="name"
                                required
                                maxlength="100"
                                autocomplete="off"
                                value="{{ old('form_action') === 'create' && old('type') === $type ? old('name') : '' }}"
                                placeholder="{{ $isIncome ? 'e.g. Side Hustle' : 'e.g. Entertainment' }}"
                                class="w-full rounded-xl border-slate-300 py-3 focus:border-primary focus:ring-primary"
                            >

                            @if (old('form_action') === 'create' && old('type') === $type)

                                @foreach ($errors->all() as $error)

                                    <p class="mt-2 text-sm text-red-600">
                                        {{ $error }}
                                    </p>

                                @endforeach

                            @endif

                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-3 pt-2">

                            <button
                                type="button"
                                @click="open = false"
                                class="flex-1 rounded-xl border border-slate-200 py-3.5 text-sm font-medium text-slate-600 hover:bg-slate-50"
                            >
                                Cancel
                            </button>

                            <button
                                type="submit"
                                class="flex-1 rounded-xl py-3.5 text-sm font-semibold text-white transition
                                {{ $isIncome
                                    ? 'bg-green-600 hover:bg-green-700'
                                    : 'bg-red-600 hover:bg-red-700' }}"
                            >
                                Save Category
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </template>

</div>
