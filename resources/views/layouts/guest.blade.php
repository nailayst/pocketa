<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Pocketa') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

    <div class="min-h-screen bg-background lg:grid lg:grid-cols-2">

        <!-- Branding Section -->
        <div class="relative hidden flex-col justify-between overflow-hidden bg-primary p-16 text-white lg:flex">

            <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full bg-white/5"></div>
            <div class="absolute -bottom-32 -left-32 h-96 w-96 rounded-full bg-white/5"></div>

            <a href="{{ url('/') }}"
               class="relative text-3xl font-bold tracking-tight">
                pocketa.
            </a>

            <div class="relative max-w-lg">

                <span class="rounded-full bg-white/10 px-4 py-2 text-xs font-medium uppercase tracking-wider">
                    Your personal finance companion
                </span>

                <h1 class="mt-8 text-5xl font-bold leading-tight">
                    Small habits.<br>
                    Big goals.
                </h1>

                <p class="mt-6 text-lg leading-relaxed text-blue-100">
                    Take control of your money, understand your
                    spending, and build better financial habits.
                </p>

                <div class="mt-10 space-y-5 text-sm text-blue-100">

                    <p>✓ Track your income and expenses</p>

                    <p>✓ Understand your spending patterns</p>

                    <p>✓ Build healthier financial habits</p>

                </div>

            </div>

            <p class="relative text-sm text-blue-200">
                &copy; {{ date('Y') }} Pocketa.
                All rights reserved.
            </p>

        </div>

        <!-- Authentication Section -->
        <div class="flex min-h-screen flex-col items-center justify-center px-6 py-12">

            <div class="w-full max-w-md">

                <a href="{{ url('/') }}"
                   class="mb-10 inline-block text-sm font-medium text-primary">
                    &larr; Back to home
                </a>

                <div class="mb-8">
                    <a href="{{ url('/') }}"
                       class="text-3xl font-bold tracking-tight text-primary">
                        pocketa.
                    </a>

                    <p class="mt-2 text-sm text-slate-500">
                        Your financial journey starts here.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">

                    {{ $slot }}

                </div>

                <p class="mt-8 text-center text-xs text-slate-400">
                    Small habits. Big goals.
                </p>

            </div>

        </div>

    </div>

</body>
</html>