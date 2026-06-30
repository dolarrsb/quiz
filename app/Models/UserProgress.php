<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'module_id',
    'lesson_id',
    'quiz_id',
    'quiz_question_id',
    'case_study_id',
    'progress_type',
    'score',
    'meta',
    'completed_at',
])]
class UserProgress extends Model
{
    protected function casts(): array
    {
        return [
            'meta' => AsArrayObject::class,
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
}
