<?php

use Modularavel\Likeable\Models\Like;
use Modularavel\Likeable\Tests\TestPost;
use Modularavel\Likeable\Tests\TestUser;

test('like model can be created', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $like = Like::create([
        'likeable_type' => TestPost::class,
        'likeable_id' => $post->id,
        'user_id' => null,
        'ip_address' => '127.0.0.1',
        'type' => 'like',
    ]);

    expect($like)->toBeInstanceOf(Like::class)
        ->and($like->type)->toBe('like')
        ->and($like->ip_address)->toBe('127.0.0.1');
});

test('like belongs to likeable model', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $like = Like::create([
        'likeable_type' => TestPost::class,
        'likeable_id' => $post->id,
        'ip_address' => '127.0.0.1',
        'type' => 'like',
    ]);

    expect($like->likeable)->toBeInstanceOf(TestPost::class)
        ->and($like->likeable->id)->toBe($post->id);
});

test('like belongs to user when authenticated', function () {
    $user = TestUser::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
    ]);

    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $like = Like::create([
        'likeable_type' => TestPost::class,
        'likeable_id' => $post->id,
        'user_id' => $user->id,
        'type' => 'like',
    ]);

    expect($like->user)->toBeInstanceOf(TestUser::class)
        ->and($like->user->id)->toBe($user->id);
});

test('likes scope filters only likes', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    Like::create([
        'likeable_type' => TestPost::class,
        'likeable_id' => $post->id,
        'ip_address' => '127.0.0.1',
        'type' => 'like',
    ]);

    Like::create([
        'likeable_type' => TestPost::class,
        'likeable_id' => $post->id,
        'ip_address' => '127.0.0.2',
        'type' => 'dislike',
    ]);

    $likes = Like::likes()->get();

    expect($likes)->toHaveCount(1)
        ->and($likes->first()->type)->toBe('like');
});

test('dislikes scope filters only dislikes', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    Like::create([
        'likeable_type' => TestPost::class,
        'likeable_id' => $post->id,
        'ip_address' => '127.0.0.1',
        'type' => 'like',
    ]);

    Like::create([
        'likeable_type' => TestPost::class,
        'likeable_id' => $post->id,
        'ip_address' => '127.0.0.2',
        'type' => 'dislike',
    ]);

    $dislikes = Like::dislikes()->get();

    expect($dislikes)->toHaveCount(1)
        ->and($dislikes->first()->type)->toBe('dislike');
});

test('by user scope filters by user id', function () {
    $user = TestUser::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
    ]);

    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    Like::create([
        'likeable_type' => TestPost::class,
        'likeable_id' => $post->id,
        'user_id' => $user->id,
        'type' => 'like',
    ]);

    Like::create([
        'likeable_type' => TestPost::class,
        'likeable_id' => $post->id,
        'ip_address' => '127.0.0.1',
        'type' => 'like',
    ]);

    $userLikes = Like::byUser($user->id)->get();

    expect($userLikes)->toHaveCount(1)
        ->and($userLikes->first()->user_id)->toBe($user->id);
});

test('by ip scope filters by ip address', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    Like::create([
        'likeable_type' => TestPost::class,
        'likeable_id' => $post->id,
        'ip_address' => '127.0.0.1',
        'type' => 'like',
    ]);

    Like::create([
        'likeable_type' => TestPost::class,
        'likeable_id' => $post->id,
        'ip_address' => '192.168.1.1',
        'type' => 'like',
    ]);

    $ipLikes = Like::byIp('127.0.0.1')->get();

    expect($ipLikes)->toHaveCount(1)
        ->and($ipLikes->first()->ip_address)->toBe('127.0.0.1');
});
