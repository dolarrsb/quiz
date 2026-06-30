<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'module_id',
    'title',
    'slug',
    'excerpt',
    'content',
    'estimated_minutes',
    'order_index',
])]
class Lesson extends Model
{
    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
}
