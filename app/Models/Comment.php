<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'author_name',
        'body',
        'is_approved',
        'commentable_id',
        'commentable_type',
    ];

    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function getAuthorDisplayAttribute(): string
    {
        if (!empty($this->author_name)) {
            return $this->author_name;
        }

        if ($this->user) {
            return $this->user->name;
        }

        return 'Гость';
    }
}
