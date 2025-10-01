<?php

use Modularavel\Likeable\Tests\TestPost;
use Modularavel\Likeable\Tests\TestUser;

test('model can be liked by guest', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $result = $post->like(null, '127.0.0.1');

    expect($result['action'])->toBe('added')
        ->and($result['type'])->toBe('like')
        ->and($post->likesCount())->toBe(1);
});

test('model can be liked by authenticated user', function () {
    $user = TestUser::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
    ]);

    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $result = $post->like($user->id);

    expect($result['action'])->toBe('added')
        ->and($result['type'])->toBe('like')
        ->and($post->likesCount())->toBe(1);
});

test('model can be disliked', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $result = $post->dislike(null, '127.0.0.1');

    expect($result['action'])->toBe('added')
        ->and($result['type'])->toBe('dislike')
        ->and($post->dislikesCount())->toBe(1);
});

test('like can be toggled off', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $post->like(null, '127.0.0.1');
    $result = $post->like(null, '127.0.0.1');

    expect($result['action'])->toBe('removed')
        ->and($result['type'])->toBe('like')
        ->and($post->likesCount())->toBe(0);
});

test('like can be changed to dislike', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $post->like(null, '127.0.0.1');
    $result = $post->dislike(null, '127.0.0.1');

    expect($result['action'])->toBe('changed')
        ->and($result['type'])->toBe('dislike')
        ->and($post->likesCount())->toBe(0)
        ->and($post->dislikesCount())->toBe(1);
});

test('dislike can be changed to like', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $post->dislike(null, '127.0.0.1');
    $result = $post->like(null, '127.0.0.1');

    expect($result['action'])->toBe('changed')
        ->and($result['type'])->toBe('like')
        ->and($post->likesCount())->toBe(1)
        ->and($post->dislikesCount())->toBe(0);
});

test('likes count returns correct number', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $post->like(null, '127.0.0.1');
    $post->like(null, '127.0.0.2');
    $post->like(null, '127.0.0.3');

    expect($post->likesCount())->toBe(3);
});

test('dislikes count returns correct number', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $post->dislike(null, '127.0.0.1');
    $post->dislike(null, '127.0.0.2');

    expect($post->dislikesCount())->toBe(2);
});

test('is liked by returns true when liked', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $post->like(null, '127.0.0.1');

    expect($post->isLikedBy(null, '127.0.0.1'))->toBeTrue();
});

test('is liked by returns false when not liked', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    expect($post->isLikedBy(null, '127.0.0.1'))->toBeFalse();
});

test('is disliked by returns true when disliked', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $post->dislike(null, '127.0.0.1');

    expect($post->isDislikedBy(null, '127.0.0.1'))->toBeTrue();
});

test('is disliked by returns false when not disliked', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    expect($post->isDislikedBy(null, '127.0.0.1'))->toBeFalse();
});

test('likes relationship returns only likes', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $post->like(null, '127.0.0.1');
    $post->like(null, '127.0.0.2');
    $post->dislike(null, '127.0.0.3');

    expect($post->likes)->toHaveCount(2)
        ->and($post->likes->first()->type)->toBe('like');
});

test('dislikes relationship returns only dislikes', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $post->like(null, '127.0.0.1');
    $post->dislike(null, '127.0.0.2');
    $post->dislike(null, '127.0.0.3');

    expect($post->dislikes)->toHaveCount(2)
        ->and($post->dislikes->first()->type)->toBe('dislike');
});

test('all likes relationship returns both likes and dislikes', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $post->like(null, '127.0.0.1');
    $post->like(null, '127.0.0.2');
    $post->dislike(null, '127.0.0.3');
    $post->dislike(null, '127.0.0.4');

    expect($post->allLikes)->toHaveCount(4);
});

test('same user cannot like twice', function () {
    $user = TestUser::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
    ]);

    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $post->like($user->id);
    $post->like($user->id);

    expect($post->likesCount())->toBe(0);
});

test('same ip cannot like twice', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $post->like(null, '127.0.0.1');
    $post->like(null, '127.0.0.1');

    expect($post->likesCount())->toBe(0);
});

test('different users can like same post', function () {
    $user1 = TestUser::create([
        'name' => 'User 1',
        'email' => 'user1@example.com',
    ]);

    $user2 = TestUser::create([
        'name' => 'User 2',
        'email' => 'user2@example.com',
    ]);

    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $post->like($user1->id);
    $post->like($user2->id);

    expect($post->likesCount())->toBe(2);
});
