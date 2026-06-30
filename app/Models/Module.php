<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'title',
    'slug',
    'bias_category',
    'icon',
    'summary',
    'description',
    'order_index',
    'is_published',
])]
class Module extends Model
{
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('order_index');
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class)->orderBy('order_index');
    }

    public function caseStudies(): HasMany
    {
        return $this->hasMany(CaseStudy::class)->orderBy('order_index');
    }
}
