@extends('layouts.app', ['title' => $module->title . ' | Percepções em Jogo'])

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-[0.8fr_1.2fr]">
            <aside class="panel h-fit space-y-5 lg:sticky lg:top-8">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.22em] text-[var(--brand-warm)]">{{ $module->bias_category }}</p>
                    <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950">{{ $module->title }}</h1>
                    <p class="mt-4 text-sm leading-7 text-slate-600">{{ $module->description }}</p>
                </div>

                <div class="rounded-3xl border border-[var(--line)] bg-[var(--card-soft)] p-4">
                    <p class="text-sm text-slate-500">Pontuação atual</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-950">{{ $totalScore }}</p>
                    <p class="mt-2 text-sm text-slate-600">Nível: {{ $currentLevel['name'] }}</p>
                </div>

                <div class="flex flex-wrap gap-3 text-sm">
                    <a href="#aprenda" class="rounded-full border border-[var(--line-strong)] px-4 py-2 text-slate-700">Aprenda</a>
                    <a href="#quiz" class="rounded-full border border-[var(--line-strong)] px-4 py-2 text-slate-700">Quiz</a>
                    <a href="#casos" class="rounded-full border border-[var(--line-strong)] px-4 py-2 text-slate-700">Estudos de caso</a>
                </div>

                <p class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-6 text-amber-900">
                    Esta ferramenta tem finalidade educativa e reflexiva. O foco está em ampliar consciência e aperfeiçoar condutas institucionais.
                </p>
            </aside>

            <div class="space-y-8">
                <section id="aprenda" class="panel">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-[var(--brand-warm)]">Aprenda</p>
                            <h2 class="mt-2 text-2xl font-semibold text-slate-950">Conteúdos curtos para apoiar a reflexão</h2>
                        </div>
                    </div>

                    <div class="mt-6 space-y-5">
                        @foreach ($module->lessons as $lesson)
                            <article class="rounded-[1.75rem] border border-[var(--line)] bg-[var(--card-soft)] p-5">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="max-w-3xl">
                                        <h3 class="text-lg font-semibold text-slate-950">{{ $lesson->title }}</h3>
                                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $lesson->excerpt }}</p>
                                    </div>
                                    @if ($lessonProgress->has($lesson->id))
                                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">Concluído</span>
                                    @endif
                                </div>

                                <div class="lesson-copy mt-5">
                                    {!! $lesson->content !!}
                                </div>

                                <form action="{{ route('lessons.complete', $lesson) }}" method="POST" class="mt-5">
                                    @csrf
                                    <button type="submit" class="inline-flex rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">
                                        {{ $lessonProgress->has($lesson->id) ? 'Reforçar aprendizado' : 'Marcar como concluído' }}
                                    </button>
                                </form>
                            </article>
                        @endforeach
                    </div>
                </section>

                <section id="quiz" class="panel">
                    <p class="text-sm font-semibold uppercase tracking-[0.22em] text-[var(--brand-warm)]">Quiz interativo</p>
                    <h2 class="mt-2 text-2xl font-semibold text-slate-950">Respostas com feedback imediato</h2>

                    <div class="mt-6 space-y-5">
                        @foreach ($module->quizzes as $quiz)
                            <div class="rounded-[1.75rem] border border-[var(--line)] bg-[var(--card-soft)] p-5">
                                <h3 class="text-lg font-semibold text-slate-950">{{ $quiz->title }}</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-600">{{ $quiz->description }}</p>

                                <div class="mt-5 space-y-4">
                                    @foreach ($quiz->questions as $question)
                                        @php
                                            $questionFeedback = data_get($feedback, 'type') === 'quiz' && data_get($feedback, 'id') === $question->id ? $feedback : null;
                                            $answered = $quizProgress->get($question->id);
                                        @endphp
                                        <article class="rounded-3xl border border-white bg-white p-4 shadow-sm">
                                            <div class="flex items-start justify-between gap-4">
                                                <div>
                                                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[var(--brand-deep)]">{{ $question->bias_type }}</p>
                                                    <h4 class="mt-2 text-base font-semibold text-slate-950">{{ $question->prompt }}</h4>
                                                </div>
                                                @if ($answered)
                                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                                        {{ $answered->score > 0 ? 'Acerto registrado' : 'Respondido' }}
                                                    </span>
                                                @endif
                                            </div>

                                            <form action="{{ route('quiz.answer', $question) }}" method="POST" class="mt-4 space-y-3">
                                                @csrf
                                                @foreach ($question->options as $option)
                                                    <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-[var(--line)] bg-[var(--bg-soft)] px-4 py-3 transition hover:border-[var(--brand-deep)]">
                                                        <input type="radio" name="selected_option" value="{{ $option }}" class="mt-1 h-4 w-4 border-slate-300 text-[var(--brand-deep)] focus:ring-[var(--brand-deep)]">
                                                        <span class="text-sm leading-6 text-slate-700">{{ $option }}</span>
                                                    </label>
                                                @endforeach

                                                <button type="submit" class="inline-flex rounded-full bg-[var(--brand-deep)] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[var(--brand-deep-strong)]">
                                                    Enviar resposta
                                                </button>
                                            </form>

                                            @if ($questionFeedback)
                                                <div class="mt-4 rounded-3xl border px-4 py-4 text-sm leading-6 {{ $questionFeedback['correct'] ? 'border-emerald-200 bg-emerald-50 text-emerald-900' : 'border-amber-200 bg-amber-50 text-amber-900' }}">
                                                    <p class="font-semibold">{{ $questionFeedback['correct'] ? 'Resposta alinhada à conduta recomendada.' : 'Momento de revisão e aprendizado.' }}</p>
                                                    <p class="mt-2">{{ $questionFeedback['explanation'] }}</p>
                                                </div>
                                            @endif
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section id="casos" class="panel">
                    <p class="text-sm font-semibold uppercase tracking-[0.22em] text-[var(--brand-warm)]">Estudos de caso</p>
                    <h2 class="mt-2 text-2xl font-semibold text-slate-950">Situações do cotidiano profissional</h2>

                    <div class="mt-6 space-y-5">
                        @foreach ($module->caseStudies as $caseStudy)
                            @php
                                $caseFeedback = data_get($feedback, 'type') === 'case_study' && data_get($feedback, 'id') === $caseStudy->id ? $feedback : null;
                                $resolved = $caseProgress->get($caseStudy->id);
                            @endphp
                            <article class="rounded-[1.75rem] border border-[var(--line)] bg-[var(--card-soft)] p-5">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <h3 class="text-lg font-semibold text-slate-950">{{ $caseStudy->title }}</h3>
                                        <p class="mt-3 text-sm leading-7 text-slate-600">{{ $caseStudy->scenario }}</p>
                                    </div>
                                    @if ($resolved)
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                            {{ $resolved->score >= $caseStudy->points_awarded ? 'Condução recomendada' : 'Reflexão registrada' }}
                                        </span>
                                    @endif
                                </div>

                                <form action="{{ route('case-studies.answer', $caseStudy) }}" method="POST" class="mt-5 space-y-3">
                                    @csrf
                                    @foreach ($caseStudy->options as $option)
                                        <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-[var(--line)] bg-white px-4 py-3 transition hover:border-[var(--brand-warm)]">
                                            <input type="radio" name="selected_option" value="{{ $option }}" class="mt-1 h-4 w-4 border-slate-300 text-[var(--brand-warm)] focus:ring-[var(--brand-warm)]">
                                            <span class="text-sm leading-6 text-slate-700">{{ $option }}</span>
                                        </label>
                                    @endforeach

                                    <button type="submit" class="inline-flex rounded-full bg-[var(--brand-warm)] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[var(--brand-warm-strong)]">
                                        Registrar conduta
                                    </button>
                                </form>

                                @if ($caseFeedback)
                                    <div class="mt-4 rounded-3xl border px-4 py-4 text-sm leading-6 {{ $caseFeedback['correct'] ? 'border-emerald-200 bg-emerald-50 text-emerald-900' : 'border-amber-200 bg-amber-50 text-amber-900' }}">
                                        <p class="font-semibold">{{ $caseFeedback['correct'] ? 'Feedback' : 'Reflexão sugerida' }}</p>
                                        <p class="mt-2">{{ $caseFeedback['correct'] ? $caseStudy->feedback_correct : $caseStudy->feedback_incorrect }}</p>
                                        <p class="mt-3"><span class="font-semibold">Reflexão:</span> {{ $caseFeedback['reflection'] }}</p>
                                        <p class="mt-3"><span class="font-semibold">Conduta recomendada:</span> {{ $caseFeedback['recommended_conduct'] }}</p>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </section>
            </div>
        </div>
    </section>
@endsection
