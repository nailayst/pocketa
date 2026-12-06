
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Pocketa') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-background font-sans antialiased">

    <div
        x-data="{ sidebarOpen: false }"
        @keydown.escape.window="sidebarOpen = false"
        class="min-h-screen"
    >

        <!-- Mobile Overlay -->
        <div
            x-show="sidebarOpen"
            style="display: none;"
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-black/40 lg:hidden"
        >
        </div>

        <!-- Desktop Sidebar -->
        <div class="fixed inset-y-0 left-0 z-30 hidden lg:block">

            @include('layouts.sidebar')

        </div>

        <!-- Mobile Sidebar -->
        <div
            x-show="sidebarOpen"
            x-transition
            style="display: none;"
            class="fixed inset-y-0 left-0 z-50 lg:hidden"
        >

            @include('layouts.sidebar')

        </div>

        <!-- Main Content -->
        <div class="min-h-screen lg:ml-64">

            <!-- Topbar -->
            <header class="sticky top-0 z-20 flex items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 py-4 sm:px-6 sm:py-5">

                <!-- Left Section -->
                <div class="flex min-w-0 items-center gap-2 sm:gap-4">

                    <!-- Mobile Navigation -->
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        :aria-expanded="sidebarOpen"
                        aria-label="Open navigation"
                        class="shrink-0 rounded-lg p-2 text-primary hover:bg-accent lg:hidden"
                    >

                        <svg
                            class="h-6 w-6"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"
                            />

                        </svg>

                    </button>

                    <!-- Page Title -->
                    @isset($header)

                        <div class="min-w-0 break-words">

                            {{ $header }}

                        </div>

                    @endisset

                </div>

                <!-- User Profile -->
                <a
                    href="{{ route('profile.edit') }}"
                    aria-label="Profile settings"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-accent font-bold text-primary transition hover:bg-blue-100 sm:h-10 sm:w-10"
                >

                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                </a>

            </header>

            <!-- Page Content -->
            <main>

                {{ $slot }}

            </main>

        </div>

    </div>

</body>

</html>
