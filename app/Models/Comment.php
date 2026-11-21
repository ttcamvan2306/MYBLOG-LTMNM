<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comment extends Model
{
    public const VISIBLE = 'visible';
    public const HIDDEN = 'hidden';

    public const REPORT_PENDING = 'pending';
    public const REPORT_RESOLVED = 'resolved';
    public const REPORT_DISMISSED = 'dismissed';

    protected $fillable = [
        'post_id', 'user_id', 'parent_id', 'content', 'status',
        'is_reported', 'report_status', 'report_reason',
        'reported_by', 'reported_at', 'reviewed_by', 'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'is_reported' => 'boolean',
            'reported_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id')->where('status', self::VISIBLE)->oldest();
    }

    public function scopeVisible(Builder $q): Builder
    {
        return $q->where('status', self::VISIBLE);
    }

    public function scopePendingReport(Builder $q): Builder
    {
        return $q->where('is_reported', true)->where('report_status', self::REPORT_PENDING);
    }

    public function isPendingReport(): bool
    {
        return $this->is_reported && $this->report_status === self::REPORT_PENDING;
    }
}
