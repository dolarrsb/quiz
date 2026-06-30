@extends('layouts.app', ['title' => 'Percepções em Jogo'])

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <div class="grid gap-10 lg:grid-cols-[1.15fr_0.85fr] lg:items-center">
            <div class="space-y-8">
                <div class="inline-flex rounded-full border border-[var(--line)] bg-white/85 px-4 py-2 text-sm font-medium text-[var(--brand-deep)] shadow-sm">
                    Esta ferramenta tem finalidade educativa e reflexiva.
                </div>

                <div class="space-y-5">
                    <p class="text-sm font-semibold uppercase tracking-[0.22em] text-[var(--brand-warm)]">Jornada institucional de aprendizagem</p>
                    <h1 class="max-w-3xl text-4xl font-semibold tracking-tight text-slate-950 sm:text-5xl lg:text-6xl">
                        Percepções em Jogo
                    </h1>
                    <p class="max-w-2xl text-lg leading-8 text-slate-700 sm:text-xl">
                        Uma experiência interativa sobre vieses inconscientes, equidade racial e inclusão.
                    </p>
                    <p class="max-w-2xl text-base leading-7 text-slate-600">
                        Inspirada em iniciativas de sensibilização do sistema de justiça, a proposta estimula autoconhecimento,
                        empatia e revisão de práticas cotidianas de trabalho e atendimento ao público.
                    </p>
                </div>

                <div class="flex flex-col gap-4 sm:flex-row">
                    <a
                        href="{{ route('dashboard') }}"
                        class="inline-flex items-center justify-center rounded-full bg-[var(--brand-deep)] px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-[rgba(10,113,115,0.18)] transition hover:-translate-y-0.5 hover:bg-[var(--brand-deep-strong)]"
                    >
                        Começar jornada
                    </a>
                    <a
                        href="{{ route('dashboard') }}"
                        class="inline-flex items-center justify-center rounded-full border border-[var(--line-strong)] bg-white px-6 py-3.5 text-sm font-semibold text-slate-700 transition hover:border-[var(--brand-deep)] hover:text-[var(--brand-deep)]"
                    >
                        Ver dashboard
                    </a>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-[2rem] border border-white/70 bg-white/85 p-6 shadow-[0_25px_80px_-30px_rgba(10,32,48,0.35)] backdrop-blur">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="metric-card sm:col-span-2">
                        <p class="text-sm font-medium text-slate-500">Jornada disponível</p>
                        <div class="mt-4 grid gap-4 sm:grid-cols-3">
                            <div>
                                <p class="text-3xl font-semibold text-slate-950">{{ $moduleCount }}</p>
                                <p class="text-sm text-slate-600">módulos temáticos</p>
                            </div>
                            <div>
                                <p class="text-3xl font-semibold text-slate-950">{{ $questionCount }}</p>
                                <p class="text-sm text-slate-600">perguntas reflexivas</p>
                            </div>
                            <div>
                                <p class="text-3xl font-semibold text-slate-950">{{ $caseStudyCount }}</p>
                                <p class="text-sm text-slate-600">estudos de caso</p>
                            </div>
                        </div>
                    </div>

                    @foreach ([
                        ['title' => 'Aprenda', 'text' => 'Textos curtos e contextualizados ajudam a reconhecer como associações automáticas podem influenciar escolhas profissionais.'],
                        ['title' => 'Responda', 'text' => 'Quizzes com feedback imediato convidam à análise cuidadosa de situações de trabalho e atendimento.'],
                        ['title' => 'Reflita', 'text' => 'Estudos de caso valorizam escuta, equidade, acessibilidade e responsabilidade institucional.'],
                        ['title' => 'Evolua', 'text' => 'Pontos, níveis e emblemas reconhecem percurso e constância, sem estimular competição agressiva.'],
                    ] as $card)
                        <article class="rounded-3xl border border-[var(--line)] bg-[var(--card-soft)] p-5 shadow-sm">
                            <h2 class="text-lg font-semibold text-slate-900">{{ $card['title'] }}</h2>
                            <p class="mt-3 text-sm leading-6 text-slate-600">{{ $card['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
