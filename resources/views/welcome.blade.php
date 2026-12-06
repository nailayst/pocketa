<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pocketa — Small habits. Big goals.</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-background text-ink antialiased">

    <!-- Navbar -->
    <header class="sticky top-0 z-50 border-b border-slate-100 bg-white/95 backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">

            <a href="{{ url('/') }}" class="text-2xl font-bold tracking-tight text-primary">
                pocketa.
            </a>

            <div class="hidden items-center gap-8 text-sm font-medium md:flex">
                <a href="#features" class="hover:text-primary">
                    Features
                </a>
                <a href="#how-it-works" class="hover:text-primary">
                    How It Works
                </a>
            </div>

            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="text-sm font-semibold text-primary">
                        Log In
                    </a>

                    <a href="{{ route('register') }}"
                       class="rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-900">
                        Get Started
                    </a>
                @endauth
            </div>

        </nav>
    </header>

    <main>

        <!-- Hero Section -->
        <section class="bg-gradient-to-br from-accent via-white to-background">
            <div class="mx-auto grid max-w-7xl items-center gap-16 px-6 py-24 lg:grid-cols-2 lg:py-32">

                <div>
                    <span class="inline-block rounded-full bg-accent px-4 py-2 text-xs font-semibold uppercase tracking-wider text-primary">
                        Your personal finance companion
                    </span>

                    <h1 class="mt-6 text-5xl font-bold leading-tight tracking-tight sm:text-6xl">
                        Small habits.
                        <span class="block text-primary">
                            Big goals.
                        </span>
                    </h1>

                    <p class="mt-6 max-w-lg text-lg leading-relaxed text-slate-500">
                        Take control of your money, understand your spending,
                        and build better financial habits with Pocketa.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ auth()->check() ? route('dashboard') : route('register') }}"
                           class="rounded-xl bg-primary px-7 py-4 font-semibold text-white shadow-lg transition hover:bg-blue-900">
                            Get Started Free
                        </a>

                        <a href="#features"
                           class="rounded-xl border border-slate-200 bg-white px-7 py-4 font-semibold text-primary">
                            Explore Features
                        </a>
                    </div>

                    <p class="mt-6 text-sm text-slate-500">
                        Free to use. Simple to start. Built for you.
                    </p>
                </div>

                <!-- Dashboard Preview -->
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl">

                    <div class="mb-5 flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Welcome back!</p>
                            <h2 class="text-xl font-bold">Financial Overview</h2>
                        </div>

                        <span class="rounded-full bg-accent px-3 py-1 text-xs font-medium text-primary">
                            Preview
                        </span>
                    </div>

                    <div class="rounded-2xl bg-primary p-6 text-white">
                        <p class="text-sm text-blue-100">Total Balance</p>
                        <h3 class="mt-2 text-3xl font-bold">
                            Rp 4.250.000
                        </h3>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-4">
                        <div class="rounded-xl bg-green-50 p-4">
                            <p class="text-sm text-slate-500">Income</p>
                            <p class="mt-1 font-bold text-income">
                                Rp 6.500.000
                            </p>
                        </div>

                        <div class="rounded-xl bg-red-50 p-4">
                            <p class="text-sm text-slate-500">Expense</p>
                            <p class="mt-1 font-bold text-expense">
                                Rp 2.250.000
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 rounded-xl border border-slate-100 p-5">
                        <h3 class="font-semibold">Cash Flow</h3>
                        <p class="text-xs text-slate-400">Monthly overview</p>

                        <div class="mt-6 flex h-32 items-end justify-between gap-3">
                            @foreach ([40, 65, 48, 80, 60, 95, 75, 88, 55, 72, 85, 100] as $height)
                                <div class="w-full rounded-t-md bg-secondary"
                                     style="height: {{ $height }}%">
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-3 flex justify-between text-xs text-slate-400">
                            <span>Jan</span>
                            <span>Mar</span>
                            <span>Jun</span>
                            <span>Sep</span>
                            <span>Dec</span>
                        </div>
                    </div>

                    <p class="mt-4 text-center text-xs text-slate-400">
                        Illustrative data for demonstration purposes.
                    </p>

                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="bg-white py-24">
            <div class="mx-auto max-w-7xl px-6">

                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-sm font-semibold uppercase tracking-widest text-primary">
                        Features
                    </p>

                    <h2 class="mt-4 text-3xl font-bold sm:text-4xl">
                        Manage your money with confidence.
                    </h2>

                    <p class="mt-4 text-slate-500">
                        Everything you need to understand your personal finances
                        in one simple place.
                    </p>
                </div>

                <div class="mt-14 grid gap-6 md:grid-cols-3">

                    <div class="rounded-2xl border border-slate-200 p-8 transition hover:shadow-lg">
                        <div class="mb-5 inline-flex rounded-xl bg-accent p-4 text-xl font-bold text-primary">
                            01
                        </div>
                        <h3 class="text-xl font-bold">Track Transactions</h3>
                        <p class="mt-3 leading-relaxed text-slate-500">
                            Record your daily income and expenses to keep track
                            of where your money goes.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 p-8 transition hover:shadow-lg">
                        <div class="mb-5 inline-flex rounded-xl bg-accent p-4 text-xl font-bold text-primary">
                            02
                        </div>
                        <h3 class="text-xl font-bold">Organize Categories</h3>
                        <p class="mt-3 leading-relaxed text-slate-500">
                            Organize transactions into meaningful categories
                            that fit your lifestyle.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 p-8 transition hover:shadow-lg">
                        <div class="mb-5 inline-flex rounded-xl bg-accent p-4 text-xl font-bold text-primary">
                            03
                        </div>
                        <h3 class="text-xl font-bold">Financial Insights</h3>
                        <p class="mt-3 leading-relaxed text-slate-500">
                            Understand your spending patterns through simple
                            financial charts and reports.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section id="how-it-works" class="bg-background py-24">
            <div class="mx-auto max-w-7xl px-6 text-center">

                <p class="text-sm font-semibold uppercase tracking-widest text-primary">
                    How It Works
                </p>

                <h2 class="mt-4 text-3xl font-bold sm:text-4xl">
                    Three steps to better financial habits.
                </h2>

                <div class="mt-14 grid gap-10 md:grid-cols-3">

                    @foreach ([
                        ['Create an Account', 'Sign up for free and start your personal finance journey.'],
                        ['Record Transactions', 'Add your income and expenses whenever you need.'],
                        ['Understand Your Money', 'Explore your financial overview and spending patterns.']
                    ] as $index => $step)

                        <div>
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-primary text-xl font-bold text-white">
                                {{ $index + 1 }}
                            </div>

                            <h3 class="mt-5 text-xl font-bold">
                                {{ $step[0] }}
                            </h3>

                            <p class="mt-3 text-slate-500">
                                {{ $step[1] }}
                            </p>
                        </div>

                    @endforeach

                </div>
            </div>
        </section>

        <!-- Call To Action -->
        <section class="px-6 py-20">
            <div class="mx-auto max-w-7xl rounded-3xl bg-primary px-8 py-16 text-center text-white">

                <h2 class="text-3xl font-bold sm:text-4xl">
                    Your financial journey starts here.
                </h2>

                <p class="mx-auto mt-4 max-w-xl text-blue-100">
                    Start small, stay consistent, and build a healthier
                    relationship with your money.
                </p>

                <a href="{{ auth()->check() ? route('dashboard') : route('register') }}"
                   class="mt-8 inline-block rounded-xl bg-white px-8 py-4 font-semibold text-primary">
                    Start with Pocketa
                </a>

            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-6 py-8 md:flex-row">

            <div>
                <p class="text-xl font-bold text-primary">pocketa.</p>
                <p class="mt-1 text-xs text-slate-500">
                    Small habits. Big goals.
                </p>
            </div>

            <p class="text-sm text-slate-500">
                &copy; {{ date('Y') }} Pocketa. All rights reserved.
            </p>

        </div>
    </footer>

</body>
</html>