<?php

namespace Modularavel\Likeable\Traits;

use Modularavel\Likeable\Models\Like;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait Likeable
{
    public function likes(): MorphMany
    {
        return $this->morphMany(Like::class, 'likeable')->where('type', 'like');
    }

    public function dislikes(): MorphMany
    {
        return $this->morphMany(Like::class, 'likeable')->where('type', 'dislike');
    }

    public function allLikes(): MorphMany
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function like($userId = null, $ip = null): array
    {
        return $this->toggleLike('like', $userId, $ip);
    }

    public function dislike($userId = null, $ip = null): array
    {
        return $this->toggleLike('dislike', $userId, $ip);
    }

    protected function toggleLike($type, $userId = null, $ip = null): array
    {
        $userId = $userId ?? auth()->id();
        $ip = $ip ?? request()->ip();

        $query = $this->allLikes();

        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->where('ip_address', $ip);
        }

        $existingLike = $query->first();

        if ($existingLike) {
            if ($existingLike->type === $type) {
                $existingLike->delete();
                return ['action' => 'removed', 'type' => $type];
            } else {
                $existingLike->update(['type' => $type]);
                return ['action' => 'changed', 'type' => $type];
            }
        }

        $this->allLikes()->create([
            'user_id' => $userId,
            'ip_address' => $ip,
            'type' => $type,
        ]);

        return ['action' => 'added', 'type' => $type];
    }

    public function likesCount(): int
    {
        return $this->likes()->count();
    }

    public function dislikesCount(): int
    {
        return $this->dislikes()->count();
    }

    public function isLikedBy($userId = null, $ip = null): bool
    {
        return $this->hasLikeType('like', $userId, $ip);
    }

    public function isDislikedBy($userId = null, $ip = null): bool
    {
        return $this->hasLikeType('dislike', $userId, $ip);
    }

    protected function hasLikeType($type, $userId = null, $ip = null): bool
    {
        $userId = $userId ?? auth()->id();
        $ip = $ip ?? request()->ip();

        $query = $this->allLikes()->where('type', $type);

        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->where('ip_address', $ip);
        }

        return $query->exists();
    }
}
