<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Percepções em Jogo' }}</title>
        <meta
            name="description"
            content="Experiência educativa e reflexiva sobre vieses inconscientes, equidade racial e inclusão."
        >
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[var(--bg-soft)] text-slate-900 antialiased">
        <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
            <div class="absolute inset-x-0 top-0 h-80 bg-[radial-gradient(circle_at_top,_rgba(10,113,115,0.18),_transparent_58%)]"></div>
            <div class="absolute right-0 top-44 h-72 w-72 rounded-full bg-[rgba(198,110,58,0.10)] blur-3xl"></div>
            <div class="absolute bottom-0 left-0 h-80 w-80 rounded-full bg-[rgba(11,57,84,0.12)] blur-3xl"></div>
        </div>

        <header class="border-b border-white/60 bg-white/80 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[var(--brand-deep)] text-sm font-semibold tracking-[0.16em] text-white">
                        PJ
                    </div>
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--brand-deep)]">Percepções em Jogo</p>
                        <p class="text-xs text-slate-600">Ferramenta educativa e reflexiva</p>
                    </div>
                </a>

                <nav class="flex items-center gap-3 text-sm font-medium text-slate-700">
                    <a href="{{ route('dashboard') }}" class="rounded-full px-4 py-2 transition hover:bg-slate-100">Dashboard</a>
                </nav>
            </div>
        </header>

        @if (session('status'))
            <div class="mx-auto mt-6 max-w-5xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        <main>
            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </body>
</html>
