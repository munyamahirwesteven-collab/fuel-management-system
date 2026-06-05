<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-zinc-100 antialiased dark:bg-zinc-900">
        <div class="flex min-h-svh flex-col items-center justify-center p-6 md:p-10">
            <div class="flex w-full max-w-sm flex-col gap-4">
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-2" wire:navigate>
                    <span class="flex size-10 items-center justify-center rounded-xl bg-blue-600 text-white">
                        <x-app-logo-icon class="size-6 fill-current" />
                    </span>
                    <span class="text-sm font-semibold text-zinc-700 dark:text-zinc-300">{{ config('app.name', 'Fuel Management') }}</span>
                </a>

                <flux:card>
                    {{ $slot }}
                </flux:card>

                <p class="text-center text-xs text-zinc-400 dark:text-zinc-500">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Fuel Management') }}. All rights reserved.
                </p>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
