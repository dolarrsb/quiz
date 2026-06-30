<?php

use App\Http\Controllers\CaseStudyAnswerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\QuizAnswerController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/dashboard', DashboardController::class)->name('dashboard');
Route::get('/modulos/{module:slug}', [ModuleController::class, 'show'])->name('modules.show');
Route::post('/licoes/{lesson}/concluir', [ModuleController::class, 'completeLesson'])->name('lessons.complete');
Route::post('/quiz/perguntas/{question}/responder', QuizAnswerController::class)->name('quiz.answer');
Route::post('/estudos-de-caso/{caseStudy}/responder', CaseStudyAnswerController::class)->name('case-studies.answer');
