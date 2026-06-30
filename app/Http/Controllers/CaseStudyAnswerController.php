<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesCurrentUser;
use App\Models\CaseStudy;
use App\Services\GamificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CaseStudyAnswerController extends Controller
{
    use ResolvesCurrentUser;

    public function __invoke(Request $request, CaseStudy $caseStudy, GamificationService $gamificationService): RedirectResponse
    {
        $data = $request->validate([
            'selected_option' => ['required', 'string'],
        ]);

        $result = $gamificationService->completeCaseStudy(
            $this->currentUser(),
            $caseStudy->load('module'),
            $data['selected_option'],
        );

        return redirect()
            ->route('modules.show', $caseStudy->module->slug)
            ->with('feedback', [
                'type' => 'case_study',
                'id' => $caseStudy->id,
                'correct' => $result['correct'],
                'selected' => $data['selected_option'],
                'reflection' => $caseStudy->reflection,
                'recommended_conduct' => $caseStudy->recommended_conduct,
            ])
            ->withFragment('casos');
    }
}
