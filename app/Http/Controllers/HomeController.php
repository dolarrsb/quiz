<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\QuizQuestion;
use App\Models\CaseStudy;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('home', [
            'moduleCount' => Module::query()->count(),
            'questionCount' => QuizQuestion::query()->count(),
            'caseStudyCount' => CaseStudy::query()->count(),
        ]);
    }
}
