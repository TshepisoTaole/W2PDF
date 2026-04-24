<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? config('app.name', 'W2PDF Converter') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700|work-sans:400,500,600" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="min-h-full antialiased">
        <div class="relative isolate min-h-screen overflow-hidden pb-14">
            <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top,_rgba(40,111,166,0.22)_0%,_transparent_42%),radial-gradient(circle_at_85%_12%,_rgba(7,150,130,0.18)_0%,_transparent_36%)]"></div>
            <div class="pointer-events-none absolute -left-24 top-64 -z-10 h-56 w-56 rounded-full bg-[rgba(7,150,130,0.15)] blur-3xl"></div>
            <div class="pointer-events-none absolute -right-14 top-20 -z-10 h-56 w-56 rounded-full bg-[rgba(42,111,166,0.17)] blur-3xl"></div>

            <header class="mx-auto max-w-6xl px-6 pt-6 sm:px-8 sm:pt-8">
                <div class="surface-panel flex flex-wrap items-center justify-between gap-4 rounded-3xl px-5 py-4 sm:px-6">
                    <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-4">
                        <div class="flex size-12 items-center justify-center rounded-2xl bg-[var(--ink)] text-sm font-bold tracking-[0.2em] text-white">
                            W2
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[var(--accent)]">
                                Converter
                            </p>
                            <p class="text-lg font-semibold tracking-tight text-slate-950">
                                {{ config('app.name', 'W2PDF Converter') }}
                            </p>
                        </div>
                    </a>

                    <div class="rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-[0.12em] text-slate-600">
                        Laravel + Livewire
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-6xl px-6 pb-16 pt-7 sm:px-8 sm:pb-20 sm:pt-10">
                {{ $slot }}
            </main>
        </div>

        @livewireScripts
    </body>
</html>
