<?php

namespace Modularavel\Likeable\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Like extends Model
{
    protected $fillable = [
        'likeable_type',
        'likeable_id',
        'user_id',
        'ip_address',
        'type',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function likeable(): MorphTo
    {
        return $this->morphTo();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(config('auth.providers.users.model', '\App\Models\User::class'), 'user_id');
    }

    public function scopeLikes(Builder $query): void
    {
        $query->where('type', 'like');
    }

    public function scopeDislikes(Builder $query): void
    {
        $query->where('type', 'dislike');
    }

    public function scopeByUser(Builder $query, $userId): void
    {
        $query->where('user_id', $userId);
    }

    public function scopeByIp(Builder $query, $ip): void
    {
        $query->where('ip_address', $ip);
    }
}
