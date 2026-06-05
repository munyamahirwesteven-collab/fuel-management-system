<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Fuel Management System') }}</title>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @fluxAppearance
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-950 antialiased">
        <header class="bg-blue-600">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
                <div class="flex items-center gap-2 font-semibold text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 42" class="size-7 fill-current text-white">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M17.2 5.633 8.6.855 0 5.633v26.51l16.2 9 16.2-9v-8.442l7.6-4.223V9.856l-8.6-4.777-8.6 4.777V18.3l-5.6 3.111V5.633ZM38 18.301l-5.6 3.11v-6.157l5.6-3.11V18.3Zm-1.06-7.856-5.54 3.078-5.54-3.079 5.54-3.078 5.54 3.079ZM24.8 18.3v-6.157l5.6 3.111v6.158L24.8 18.3Zm-1 1.732 5.54 3.078-13.14 7.302-5.54-3.078 13.14-7.3v-.002Zm-16.2 7.89 7.6 4.222V38.3L2 30.966V7.92l5.6 3.111v16.892ZM8.6 9.3 3.06 6.222 8.6 3.143l5.54 3.08L8.6 9.3Zm21.8 15.51-13.2 7.334V38.3l13.2-7.334v-6.156ZM9.6 11.034l5.6-3.11v14.6l-5.6 3.11v-14.6Z"/>
                    </svg>
                    {{ config('app.name', 'Fuel Management') }}
                </div>

                <nav class="flex items-center gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-medium text-blue-700 hover:bg-blue-50 transition-colors">
                                {{ __('Dashboard') }}
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium text-blue-100 hover:text-white transition-colors">
                                {{ __('Log in') }}
                            </a>
                            <a href="{{ route('register') }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-medium text-blue-700 hover:bg-blue-50 transition-colors">
                                {{ __('Register') }}
                            </a>
                        @endauth
                    @endif
                </nav>
            </div>
        </header>

        <main>
            <section class="bg-gradient-to-br from-blue-600 to-blue-800 relative overflow-hidden">
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute inset-0" style="background-image: radial-gradient(circle at 25% 25%, white 1px, transparent 1px); background-size: 40px 40px;"></div>
                </div>
                <div class="mx-auto max-w-7xl px-6 py-24 sm:py-32 lg:px-8 relative">
                    <div class="mx-auto max-w-2xl text-center">
                        <div class="inline-flex items-center rounded-full border border-blue-300 bg-blue-500/30 px-4 py-1.5 text-sm font-medium text-white mb-8 backdrop-blur-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-4 mr-1.5">
                                <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z" clip-rule="evenodd"/>
                            </svg>
                            {{ __('Enterprise Fuel Management') }}
                        </div>
                        <h1 class="text-4xl font-bold tracking-tight text-white sm:text-6xl">
                            {{ __('Track, Manage & Optimize') }}
                            <span class="text-blue-200">{{ __('Fuel Operations') }}</span>
                        </h1>
                        <p class="mt-6 text-lg leading-8 text-blue-100">
                            {{ __('Comprehensive fuel management platform for fleet operations. Monitor consumption, track inventory, manage refill requests, and generate detailed reports — all in one place.') }}
                        </p>
                        <div class="mt-10 flex items-center justify-center gap-4">
                            @auth
                                <a href="{{ route('dashboard') }}" class="rounded-lg bg-white px-6 py-3 text-sm font-semibold text-blue-700 shadow-sm hover:bg-blue-50 transition-colors">
                                    {{ __('Go to Dashboard') }}
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="rounded-lg bg-white px-6 py-3 text-sm font-semibold text-blue-700 shadow-sm hover:bg-blue-50 transition-colors">
                                    {{ __('Get Started') }}
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                                <a href="{{ route('login') }}" class="rounded-lg px-6 py-3 text-sm font-semibold text-white ring-1 ring-white/30 hover:ring-white/50 transition-colors">
                                    {{ __('Sign In') }}
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-white dark:from-zinc-950 to-transparent"></div>
            </section>

            <section class="bg-gray-50 dark:bg-zinc-900">
                <div class="mx-auto max-w-7xl px-6 py-24 sm:py-32 lg:px-8">
                    <div class="mx-auto max-w-2xl text-center mb-16">
                        <h2 class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-white">
                            {{ __('Everything you need to manage fuel') }}
                        </h2>
                        <p class="mt-4 text-lg text-zinc-600 dark:text-zinc-400">
                            {{ __('Powerful tools for fleet fuel management, from purchase to consumption.') }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 p-6">
                            <div class="flex size-12 items-center justify-center rounded-lg bg-blue-600">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-6 text-white">
                                    <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h3 class="mt-4 text-lg font-semibold text-zinc-900 dark:text-white">{{ __('Fuel Stock Management') }}</h3>
                            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">{{ __('Real-time tracking of fuel stock levels across multiple stations with low-stock alerts and automated reorder points.') }}</p>
                        </div>

                        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 p-6">
                            <div class="flex size-12 items-center justify-center rounded-lg bg-blue-600">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-6 text-white">
                                    <path d="M10.362 1.093a.75.75 0 0 0-.724 0L2.523 5.018 10 9.143l7.477-4.125-7.115-3.925ZM18 6.443l-7.25 4v8.25l6.862-3.786A.75.75 0 0 0 18 14.25V6.443ZM9.25 18.693v-8.25l-7.25-4v7.807a.75.75 0 0 0 .388.657l6.862 3.786Z"/>
                                </svg>
                            </div>
                            <h3 class="mt-4 text-lg font-semibold text-zinc-900 dark:text-white">{{ __('Fuel Distribution') }}</h3>
                            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">{{ __('Streamlined fuel issuance to vehicles and drivers with approval workflows, consumption tracking, and cost allocation.') }}</p>
                        </div>

                        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 p-6">
                            <div class="flex size-12 items-center justify-center rounded-lg bg-blue-600">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-6 text-white">
                                    <path fill-rule="evenodd" d="M3 4.25A2.25 2.25 0 0 1 5.25 2h5.5A2.25 2.25 0 0 1 13 4.25v2a.75.75 0 0 1-1.5 0v-2a.75.75 0 0 0-.75-.75h-5.5a.75.75 0 0 0-.75.75v11.5c0 .414.336.75.75.75h5.5a.75.75 0 0 0 .75-.75v-2a.75.75 0 0 1 1.5 0v2A2.25 2.25 0 0 1 10.75 18h-5.5A2.25 2.25 0 0 1 3 15.75V4.25Z" clip-rule="evenodd"/>
                                    <path fill-rule="evenodd" d="M6 10a.75.75 0 0 1 .75-.75h9.546l-1.048-.943a.75.75 0 1 1 1.004-1.114l2.5 2.25a.75.75 0 0 1 0 1.114l-2.5 2.25a.75.75 0 1 1-1.004-1.114l1.048-.943H6.75A.75.75 0 0 1 6 10Z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h3 class="mt-4 text-lg font-semibold text-zinc-900 dark:text-white">{{ __('Refill Requests') }}</h3>
                            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">{{ __('Drivers can submit refill requests with multi-level approval, automated stock deduction, and real-time request tracking.') }}</p>
                        </div>

                        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 p-6">
                            <div class="flex size-12 items-center justify-center rounded-lg bg-blue-600">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-6 text-white">
                                    <path d="M12 9a1 1 0 0 1-1-1V3c0-.552.45-1.007.997-.93a7.004 7.004 0 0 1 5.933 5.933c.078.547-.378.997-.93.997h-4Z"/>
                                    <path d="M8.053 6.21A.5.5 0 0 1 8.5 6h3a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-3a.5.5 0 0 1 .447-.79Z"/>
                                    <path d="M3.002 11.25A7.007 7.007 0 0 0 10 18c1.892 0 3.63-.734 4.93-1.936a.75.75 0 0 0-.19-1.175 6.5 6.5 0 0 1-2.378-2.545.75.75 0 0 0-1.28.109 5.003 5.003 0 0 1-.95 1.325A4.985 4.985 0 0 1 10 14.5a5 5 0 0 1-4.255-7.406.75.75 0 0 0-.133-.836A7 7 0 0 0 3.002 11.25Z"/>
                                    <path d="M6.27 6.935a.75.75 0 0 0-.966.397 5.5 5.5 0 0 0-.518 1.805.75.75 0 0 0 1.485.222 4 4 0 0 1 .377-1.313.75.75 0 0 0-.378-1.11Z"/>
                                </svg>
                            </div>
                            <h3 class="mt-4 text-lg font-semibold text-zinc-900 dark:text-white">{{ __('Analytics & Reports') }}</h3>
                            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">{{ __('Comprehensive reporting with daily consumption, monthly trends, vehicle performance, cost analysis, and stock reports.') }}</p>
                        </div>

                        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 p-6">
                            <div class="flex size-12 items-center justify-center rounded-lg bg-blue-600">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-6 text-white">
                                    <path d="M4 4a2 2 0 0 0-2 2v1h16V6a2 2 0 0 0-2-2H4Z"/>
                                    <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9ZM4 13a1 1 0 0 1 1-1h1a1 1 0 0 1 1 1v1a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-1Zm5-1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-1a1 1 0 0 0-1-1H9Z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h3 class="mt-4 text-lg font-semibold text-zinc-900 dark:text-white">{{ __('Fleet Management') }}</h3>
                            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">{{ __('Manage vehicles, drivers, and maintenance schedules with fuel consumption tracking per vehicle and driver assignment.') }}</p>
                        </div>

                        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 p-6">
                            <div class="flex size-12 items-center justify-center rounded-lg bg-blue-600">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-6 text-white">
                                    <path fill-rule="evenodd" d="M15.312 11.424a5.5 5.5 0 0 0-2.948-.679.75.75 0 0 1-.857-.676 5.488 5.488 0 0 0-2.899-3.767.75.75 0 0 1-.272-1.12 7.008 7.008 0 0 1 2.26-1.6.75.75 0 0 1 .622 1.363 5.516 5.516 0 0 0-.655.317.75.75 0 0 1 .717 1.262 5.466 5.466 0 0 0 1.16.674.75.75 0 0 1 .02 1.342 3.99 3.99 0 0 1 .546.198.75.75 0 0 1-.377 1.392 5.54 5.54 0 0 0-.957-.006.75.75 0 0 1-.838-.71 5.49 5.49 0 0 0-1.431-2.988.75.75 0 0 1 .578-1.23 5.488 5.488 0 0 0 3.144 1.14.75.75 0 0 1 .702 1.09 5.497 5.497 0 0 1 .87 2.65.75.75 0 0 1-.55.793Z" clip-rule="evenodd"/>
                                    <path d="M3.872 14.995a5.495 5.495 0 0 0 5.967.49.75.75 0 0 1 .745 1.293 6.997 6.997 0 0 1-7.22-.272.75.75 0 0 1 .508-1.511Z"/>
                                </svg>
                            </div>
                            <h3 class="mt-4 text-lg font-semibold text-zinc-900 dark:text-white">{{ __('Multi-User Roles') }}</h3>
                            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">{{ __('Role-based access control with admin, manager, operator, and driver roles. Granular permissions for every feature.') }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-blue-700">
                <div class="mx-auto max-w-7xl px-6 py-24 sm:py-32 lg:px-8">
                    <div class="mx-auto max-w-2xl text-center">
                        <h2 class="text-3xl font-bold tracking-tight text-white">
                            {{ __('Ready to optimize your fuel management?') }}
                        </h2>
                        <p class="mt-4 text-lg text-blue-100">
                            {{ __('Get started today and take control of your fleet fuel operations.') }}
                        </p>
                        <div class="mt-8 flex items-center justify-center gap-4">
                            @auth
                                <a href="{{ route('dashboard') }}" class="rounded-lg bg-white px-6 py-3 text-sm font-semibold text-blue-700 shadow-sm hover:bg-blue-50 transition-colors">
                                    {{ __('Go to Dashboard') }}
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="rounded-lg bg-white px-6 py-3 text-sm font-semibold text-blue-700 shadow-sm hover:bg-blue-50 transition-colors">
                                    {{ __('Get Started') }}
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="bg-blue-900">
            <div class="mx-auto max-w-7xl px-6 py-8">
                <p class="text-center text-sm text-blue-200">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Fuel Management System') }}. {{ __('All rights reserved.') }}
                </p>
            </div>
        </footer>
    </body>
</html>
