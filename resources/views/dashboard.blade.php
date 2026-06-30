@extends('layouts.app', ['title' => 'Dashboard | Percepções em Jogo'])

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
            <div class="panel space-y-6">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.22em] text-[var(--brand-warm)]">Dashboard do usuário</p>
                        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950">Olá, {{ $user->name }}</h1>
                        <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600">
                            A jornada foi pensada para ampliar percepção institucional, apoiar boas condutas e fortalecer práticas de inclusão.
                        </p>
                    </div>
                    <div class="rounded-3xl border border-[var(--line)] bg-[var(--card-soft)] px-5 py-4">
                        <p class="text-sm text-slate-500">Nível atual</p>
                        <p class="mt-2 text-xl font-semibold text-slate-950">{{ $level['name'] }}</p>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <article class="metric-card">
                        <p class="text-sm text-slate-500">Pontuação total</p>
                        <p class="mt-3 text-4xl font-semibold text-slate-950">{{ $totalScore }}</p>
                        <p class="mt-2 text-sm text-slate-600">Pontos acumulados por conteúdos, quizzes e estudos de caso.</p>
                    </article>
                    <article class="metric-card">
                        <p class="text-sm text-slate-500">Progresso geral</p>
                        <p class="mt-3 text-4xl font-semibold text-slate-950">{{ $progressPercentage }}%</p>
                        <div class="mt-4 h-2.5 rounded-full bg-slate-200">
                            <div class="h-2.5 rounded-full bg-[var(--brand-deep)]" style="width: {{ $progressPercentage }}%"></div>
                        </div>
                    </article>
                    <article class="metric-card">
                        <p class="text-sm text-slate-500">Próximo marco</p>
                        <p class="mt-3 text-2xl font-semibold text-slate-950">{{ $nextLevel['name'] ?? 'Jornada completa' }}</p>
                        <p class="mt-2 text-sm text-slate-600">
                            @if ($nextLevel)
                                Faltam {{ max(0, $nextLevel['min'] - $totalScore) }} pontos para avançar.
                            @else
                                Todos os níveis pedagógicos foram alcançados.
                            @endif
                        </p>
                    </article>
                </div>
            </div>

            <aside class="panel">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.22em] text-[var(--brand-warm)]">Emblemas conquistados</p>
                        <h2 class="mt-2 text-xl font-semibold text-slate-950">Reconhecimentos da jornada</h2>
                    </div>
                    <span class="rounded-full bg-[var(--card-soft)] px-3 py-1 text-sm font-medium text-slate-600">{{ $user->badges->count() }}</span>
                </div>

                <div class="mt-6 grid gap-3">
                    @forelse ($user->badges as $badge)
                        <article class="rounded-3xl border border-[var(--line)] bg-[var(--card-soft)] px-4 py-4">
                            <p class="text-sm font-semibold text-slate-900">{{ $badge->name }}</p>
                            <p class="mt-2 text-sm leading-6 text-slate-600">{{ $badge->description }}</p>
                        </article>
                    @empty
                        <div class="rounded-3xl border border-dashed border-[var(--line-strong)] bg-white px-4 py-5 text-sm leading-6 text-slate-600">
                            Os emblemas aparecerão conforme você concluir conteúdos e situações reflexivas.
                        </div>
                    @endforelse
                </div>
            </aside>
        </div>

        <section class="mt-8">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.22em] text-[var(--brand-warm)]">Módulos disponíveis e bloqueados</p>
                    <h2 class="mt-2 text-2xl font-semibold text-slate-950">Trilhas temáticas</h2>
                </div>
            </div>

            <div class="mt-6 grid gap-5 lg:grid-cols-2">
                @foreach ($modules as $module)
                    <article class="panel flex h-full flex-col">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm font-medium text-[var(--brand-deep)]">{{ $module['model']->bias_category }}</p>
                                <h3 class="mt-2 text-xl font-semibold text-slate-950">{{ $module['model']->title }}</h3>
                                <p class="mt-3 text-sm leading-6 text-slate-600">{{ $module['model']->summary }}</p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $module['is_unlocked'] ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                {{ $module['is_unlocked'] ? 'Disponível' : 'Bloqueado' }}
                            </span>
                        </div>

                        <div class="mt-6 h-2 rounded-full bg-slate-200">
                            <div class="h-2 rounded-full bg-[var(--brand-warm)]" style="width: {{ $module['completion'] }}%"></div>
                        </div>
                        <p class="mt-3 text-sm text-slate-600">{{ $module['completed_items'] }} de {{ $module['required_items'] }} etapas concluídas</p>

                        <div class="mt-6">
                            @if ($module['is_unlocked'])
                                <a
                                    href="{{ route('modules.show', $module['model']->slug) }}"
                                    class="inline-flex items-center rounded-full bg-[var(--brand-deep)] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[var(--brand-deep-strong)]"
                                >
                                    {{ $module['is_completed'] ? 'Revisitar módulo' : 'Acessar módulo' }}
                                </a>
                            @else
                                <span class="inline-flex items-center rounded-full border border-[var(--line-strong)] px-5 py-3 text-sm font-semibold text-slate-500">
                                    Disponível após o módulo anterior
                                </span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </section>
@endsection
