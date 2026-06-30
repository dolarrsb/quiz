<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'module_id',
    'title',
    'scenario',
    'options',
    'correct_option',
    'feedback_correct',
    'feedback_incorrect',
    'reflection',
    'recommended_conduct',
    'points_awarded',
    'order_index',
])]
class CaseStudy extends Model
{
    protected function casts(): array
    {
        return [
            'options' => AsArrayObject::class,
        ];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
}
