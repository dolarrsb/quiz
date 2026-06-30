<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesCurrentUser;
use App\Models\Module;
use App\Services\GamificationService;

class DashboardController extends Controller
{
    use ResolvesCurrentUser;

    public function __invoke(GamificationService $gamificationService)
    {
        $user = $this->currentUser()->load('badges');
        $modules = Module::query()
            ->with(['lessons', 'quizzes.questions', 'caseStudies'])
            ->orderBy('order_index')
            ->get();

        $moduleSummaries = [];
        $previousCompleted = true;

        foreach ($modules as $module) {
            $requiredItems = $module->lessons->count()
                + $module->quizzes->sum(fn ($quiz) => $quiz->questions->count())
                + $module->caseStudies->count();

            $completedItems = $user->progress()
                ->where('module_id', $module->id)
                ->whereIn('progress_type', ['lesson', 'quiz_question', 'case_study'])
                ->count();

            $completion = $requiredItems > 0
                ? (int) round(($completedItems / $requiredItems) * 100)
                : 0;

            $isCompleted = $requiredItems > 0 && $completedItems >= $requiredItems;

            $moduleSummaries[] = [
                'model' => $module,
                'is_unlocked' => $previousCompleted,
                'is_completed' => $isCompleted,
                'completion' => $completion,
                'required_items' => $requiredItems,
                'completed_items' => $completedItems,
            ];

            $previousCompleted = $isCompleted;
        }

        $level = $gamificationService->currentLevel($user);
        $levels = $gamificationService->levels();
        $nextLevel = collect($levels)->first(fn (array $item) => $item['min'] > $level['min']);

        return view('dashboard', [
            'user' => $user,
            'totalScore' => $gamificationService->totalScore($user),
            'progressPercentage' => $gamificationService->progressPercentage($user),
            'level' => $level,
            'nextLevel' => $nextLevel,
            'modules' => $moduleSummaries,
        ]);
    }
}
