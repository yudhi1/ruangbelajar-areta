<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['child_id', 'subject', 'topic', 'level', 'score', 'question_count', 'stars', 'duration_seconds', 'answers'])]
class LearningAttempt extends Model
{
    protected function casts(): array
    {
        return [
            'answers' => 'array',
            'duration_seconds' => 'integer',
        ];
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }
}
