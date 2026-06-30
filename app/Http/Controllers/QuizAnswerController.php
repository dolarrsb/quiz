<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesCurrentUser;
use App\Models\QuizQuestion;
use App\Services\GamificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QuizAnswerController extends Controller
{
    use ResolvesCurrentUser;

    public function __invoke(Request $request, QuizQuestion $question, GamificationService $gamificationService): RedirectResponse
    {
        $data = $request->validate([
            'selected_option' => ['required', 'string'],
        ]);

        $result = $gamificationService->answerQuizQuestion(
            $this->currentUser(),
            $question->load('quiz.module'),
            $data['selected_option'],
        );

        return redirect()
            ->route('modules.show', $question->quiz->module->slug)
            ->with('feedback', [
                'type' => 'quiz',
                'id' => $question->id,
                'correct' => $result['correct'],
                'selected' => $data['selected_option'],
                'explanation' => $question->explanation,
            ])
            ->withFragment('quiz');
    }
}
