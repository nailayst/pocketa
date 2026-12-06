
<aside class="flex h-full w-64 flex-col border-r border-slate-200 bg-white">

    <!-- Branding -->
    <div class="px-6 py-8">

        <a
            href="{{ url('/') }}"
            class="text-3xl font-bold tracking-tight text-primary"
        >

            pocketa.

        </a>

        <p class="mt-1 text-xs text-slate-400">

            Small habits. Big goals.

        </p>

    </div>

    <!-- Navigation -->
    <nav class="flex-1 space-y-2 overflow-y-auto px-4">

        <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">

            {{ __('Workspace') }}

        </p>

        @foreach ([
            ['Dashboard', 'dashboard'],
            ['Transactions', 'transactions.index'],
            ['Categories', 'categories.index'],
            ['Reports', 'reports.index'],
            ['Budgets', 'budgets.index']
        ] as [$label, $route])

            <a
                href="{{ route($route) }}"
                class="block rounded-xl px-4 py-3 text-sm font-medium transition
                {{ request()->routeIs($route)
                    ? 'bg-accent text-primary'
                    : 'text-slate-600 hover:bg-slate-50' }}"
            >

                {{ __($label) }}

            </a>

        @endforeach

        <div class="my-6 border-t border-slate-100"></div>

        <!-- Account Navigation -->
        <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">

            {{ __('Account') }}

        </p>

        <a
            href="{{ route('profile.edit') }}"
            class="block rounded-xl px-4 py-3 text-sm font-medium
            {{ request()->routeIs('profile.*')
                ? 'bg-accent text-primary'
                : 'text-slate-600 hover:bg-slate-50' }}"
        >

            {{ __('Settings') }}

        </a>

        <!-- Logout -->
        <form
            method="POST"
            action="{{ route('logout') }}"
        >

            @csrf

            <button
                type="submit"
                class="w-full rounded-xl px-4 py-3 text-left text-sm font-medium text-slate-600 transition hover:bg-red-50 hover:text-expense"
            >

                {{ __('Log Out') }}

            </button>

        </form>

    </nav>

    <!-- User Profile -->
    <div class="border-t border-slate-200 p-5">

        <div class="flex items-center gap-3">

            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-accent font-bold text-primary">

                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

            </div>

            <div class="min-w-0">

                <p class="truncate text-sm font-semibold text-ink">

                    {{ auth()->user()->name }}

                </p>

                <p class="text-xs text-slate-400">

                    {{ __('Personal account') }}

                </p>

            </div>

        </div>

    </div>

</aside>
