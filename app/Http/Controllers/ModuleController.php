<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesCurrentUser;
use App\Models\Lesson;
use App\Models\Module;
use App\Services\GamificationService;
use Illuminate\Http\RedirectResponse;

class ModuleController extends Controller
{
    use ResolvesCurrentUser;

    public function show(Module $module, GamificationService $gamificationService)
    {
        $user = $this->currentUser()->load('badges');
        $orderedModules = Module::query()->orderBy('order_index')->pluck('id')->values();
        $moduleIndex = $orderedModules->search($module->id);

        if ($moduleIndex !== false && $moduleIndex > 0) {
            $previousModuleId = $orderedModules[$moduleIndex - 1];
            $previousModuleCompleted = $user->progress()
                ->where('module_id', $previousModuleId)
                ->whereIn('progress_type', ['lesson', 'quiz_question', 'case_study'])
                ->count();

            $previousModuleRequired = Module::query()
                ->with(['lessons', 'quizzes.questions', 'caseStudies'])
                ->findOrFail($previousModuleId);

            $required = $previousModuleRequired->lessons->count()
                + $previousModuleRequired->quizzes->sum(fn ($quiz) => $quiz->questions->count())
                + $previousModuleRequired->caseStudies->count();

            if ($required > 0 && $previousModuleCompleted < $required) {
                return redirect()->route('dashboard')
                    ->with('status', 'Conclua o módulo anterior para desbloquear esta etapa da jornada.');
            }
        }

        $module->load(['lessons', 'quizzes.questions', 'caseStudies']);

        $progress = $user->progress()->get()->groupBy('progress_type');

        return view('module', [
            'module' => $module,
            'user' => $user,
            'lessonProgress' => $progress->get('lesson', collect())->keyBy('lesson_id'),
            'quizProgress' => $progress->get('quiz_question', collect())->keyBy('quiz_question_id'),
            'caseProgress' => $progress->get('case_study', collect())->keyBy('case_study_id'),
            'totalScore' => $gamificationService->totalScore($user),
            'currentLevel' => $gamificationService->currentLevel($user),
            'feedback' => session('feedback', []),
        ]);
    }

    public function completeLesson(Lesson $lesson, GamificationService $gamificationService): RedirectResponse
    {
        $gamificationService->completeLesson($this->currentUser(), $lesson);

        return redirect()
            ->route('modules.show', $lesson->module->slug)
            ->with('status', 'Conteúdo marcado como concluído. Sua jornada avançou com novos pontos.')
            ->withFragment('aprenda');
    }
}
