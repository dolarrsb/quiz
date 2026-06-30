<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'quiz_id',
    'prompt',
    'options',
    'correct_option',
    'explanation',
    'bias_type',
    'points_awarded',
    'order_index',
])]
class QuizQuestion extends Model
{
    protected function casts(): array
    {
        return [
            'options' => AsArrayObject::class,
        ];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }
}
