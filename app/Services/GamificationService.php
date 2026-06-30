<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\CaseStudy;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\QuizQuestion;
use App\Models\User;
use App\Models\UserProgress;
use Illuminate\Support\Collection;

class GamificationService
{
    /**
     * @return array<int, array{name: string, min: int}>
     */
    public function levels(): array
    {
        return [
            ['name' => 'Início da Jornada', 'min' => 0],
            ['name' => 'Olhar Atento', 'min' => 120],
            ['name' => 'Consciência Crítica', 'min' => 260],
            ['name' => 'Agente de Inclusão', 'min' => 420],
        ];
    }

    public function completeLesson(User $user, Lesson $lesson): UserProgress
    {
        $progress = UserProgress::updateOrCreate(
            [
                'user_id' => $user->id,
                'lesson_id' => $lesson->id,
                'progress_type' => 'lesson',
            ],
            [
                'module_id' => $lesson->module_id,
                'score' => 20,
                'completed_at' => now(),
                'meta' => ['status' => 'completed'],
            ],
        );

        $this->syncBadges($user);

        return $progress;
    }

    /**
     * @return array{progress: UserProgress, correct: bool}
     */
    public function answerQuizQuestion(User $user, QuizQuestion $question, string $selectedOption): array
    {
        $correct = $selectedOption === $question->correct_option;

        $progress = UserProgress::updateOrCreate(
            [
                'user_id' => $user->id,
                'quiz_question_id' => $question->id,
                'progress_type' => 'quiz_question',
            ],
            [
                'module_id' => $question->quiz->module_id,
                'quiz_id' => $question->quiz_id,
                'score' => $correct ? $question->points_awarded : 0,
                'completed_at' => now(),
                'meta' => [
                    'selected_option' => $selectedOption,
                    'correct' => $correct,
                ],
            ],
        );

        $this->syncBadges($user);

        return ['progress' => $progress, 'correct' => $correct];
    }

    /**
     * @return array{progress: UserProgress, correct: bool}
     */
    public function completeCaseStudy(User $user, CaseStudy $caseStudy, string $selectedOption): array
    {
        $correct = $selectedOption === $caseStudy->correct_option;

        $progress = UserProgress::updateOrCreate(
            [
                'user_id' => $user->id,
                'case_study_id' => $caseStudy->id,
                'progress_type' => 'case_study',
            ],
            [
                'module_id' => $caseStudy->module_id,
                'score' => $correct ? $caseStudy->points_awarded : (int) floor($caseStudy->points_awarded / 2),
                'completed_at' => now(),
                'meta' => [
                    'selected_option' => $selectedOption,
                    'correct' => $correct,
                ],
            ],
        );

        $this->syncBadges($user);

        return ['progress' => $progress, 'correct' => $correct];
    }

    public function totalScore(User $user): int
    {
        return (int) $user->progress()->sum('score');
    }

    /**
     * @return array{name: string, min: int}
     */
    public function currentLevel(User $user): array
    {
        $score = $this->totalScore($user);
        $current = $this->levels()[0];

        foreach ($this->levels() as $level) {
            if ($score >= $level['min']) {
                $current = $level;
            }
        }

        return $current;
    }

    public function progressPercentage(User $user): int
    {
        $earned = $this->totalScore($user);
        $available = (int) (
            Lesson::query()->count() * 20
            + QuizQuestion::query()->sum('points_awarded')
            + CaseStudy::query()->sum('points_awarded')
        );

        if ($available === 0) {
            return 0;
        }

        return (int) min(100, round(($earned / $available) * 100));
    }

    /**
     * @return Collection<int, Module>
     */
    public function modulesForDashboard(User $user): Collection
    {
        $modules = Module::query()
            ->with(['lessons', 'quizzes.questions', 'caseStudies'])
            ->orderBy('order_index')
            ->get();

        $completedModules = $this->completedModuleIds($user);

        return $modules->values()->map(function (Module $module, int $index) use ($completedModules) {
            $previousModule = $index > 0 ? $completedModules->contains($module->getKey() - 1) : true;
            $isUnlocked = $index === 0 || $previousModule;

            $module->setAttribute('is_unlocked', $isUnlocked);
            $module->setAttribute('is_completed', $completedModules->contains($module->id));

            return $module;
        });
    }

    public function syncBadges(User $user): void
    {
        $score = $this->totalScore($user);
        $lessonCount = $user->progress()->where('progress_type', 'lesson')->count();
        $caseStudyCount = $user->progress()->where('progress_type', 'case_study')->count();
        $correctQuizAnswers = $user->progress()
            ->where('progress_type', 'quiz_question')
            ->where('score', '>', 0)
            ->count();

        Badge::query()->get()->each(function (Badge $badge) use ($user, $score, $lessonCount, $caseStudyCount, $correctQuizAnswers): void {
            $shouldAward = match ($badge->rule_type) {
                'first_completion' => $lessonCount + $correctQuizAnswers + $caseStudyCount >= 1,
                'score_threshold' => $score >= (int) $badge->points_threshold,
                'case_studies' => $caseStudyCount >= (int) $badge->rule_value,
                'lessons' => $lessonCount >= (int) $badge->rule_value,
                default => false,
            };

            if ($shouldAward) {
                $user->badges()->syncWithoutDetaching([
                    $badge->id => ['awarded_at' => now()],
                ]);
            }
        });
    }

    /**
     * @return Collection<int, int>
     */
    protected function completedModuleIds(User $user): Collection
    {
        return Module::query()->withCount([
            'lessons',
            'caseStudies',
            'quizzes as questions_count' => fn ($query) => $query->join('quiz_questions', 'quizzes.id', '=', 'quiz_questions.quiz_id'),
        ])->get()->filter(function (Module $module) use ($user): bool {
            $required = $module->lessons_count + $module->questions_count + $module->case_studies_count;
            if ($required === 0) {
                return false;
            }

            $completed = $user->progress()
                ->where('module_id', $module->id)
                ->whereIn('progress_type', ['lesson', 'quiz_question', 'case_study'])
                ->count();

            return $completed >= $required;
        })->pluck('id');
    }
}
