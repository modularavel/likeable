<?php

use Livewire\Livewire;
use Modularavel\Likeable\Http\Livewire\LikeButton;
use Modularavel\Likeable\Tests\TestPost;
use Modularavel\Likeable\Tests\TestUser;

test('like button component can be mounted', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    Livewire::test(LikeButton::class, ['model' => $post])
        ->assertSet('modelId', $post->id)
        ->assertSet('modelType', TestPost::class)
        ->assertSet('likesCount', 0)
        ->assertSet('dislikesCount', 0)
        ->assertSet('isLiked', false)
        ->assertSet('isDisliked', false);
});

test('like button component can be mounted with model id and type', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    Livewire::test(LikeButton::class, [
        'modelId' => $post->id,
        'modelType' => TestPost::class,
    ])
        ->assertSet('modelId', $post->id)
        ->assertSet('modelType', TestPost::class);
});

test('like button shows correct counts', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $post->like(null, '127.0.0.1');
    $post->like(null, '127.0.0.2');
    $post->dislike(null, '127.0.0.3');

    Livewire::test(LikeButton::class, ['model' => $post])
        ->assertSet('likesCount', 2)
        ->assertSet('dislikesCount', 1);
});

test('clicking like button increases like count', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    Livewire::test(LikeButton::class, ['model' => $post])
        ->call('like')
        ->assertSet('likesCount', 1)
        ->assertSet('isLiked', true);
});

test('clicking like button twice removes the like', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    Livewire::test(LikeButton::class, ['model' => $post])
        ->call('like')
        ->assertSet('likesCount', 1)
        ->call('like')
        ->assertSet('likesCount', 0)
        ->assertSet('isLiked', false);
});

test('clicking dislike button increases dislike count', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    Livewire::test(LikeButton::class, ['model' => $post])
        ->call('dislike')
        ->assertSet('dislikesCount', 1)
        ->assertSet('isDisliked', true);
});

test('clicking dislike after like changes to dislike', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    Livewire::test(LikeButton::class, ['model' => $post])
        ->call('like')
        ->assertSet('likesCount', 1)
        ->assertSet('isLiked', true)
        ->call('dislike')
        ->assertSet('likesCount', 0)
        ->assertSet('dislikesCount', 1)
        ->assertSet('isLiked', false)
        ->assertSet('isDisliked', true);
});

test('clicking like after dislike changes to like', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    Livewire::test(LikeButton::class, ['model' => $post])
        ->call('dislike')
        ->assertSet('dislikesCount', 1)
        ->assertSet('isDisliked', true)
        ->call('like')
        ->assertSet('dislikesCount', 0)
        ->assertSet('likesCount', 1)
        ->assertSet('isDisliked', false)
        ->assertSet('isLiked', true);
});

test('component emits like toggled event', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    Livewire::test(LikeButton::class, ['model' => $post])
        ->call('like')
        ->assertDispatched('likeToggled');
});

test('component emits dislike toggled event', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    Livewire::test(LikeButton::class, ['model' => $post])
        ->call('dislike')
        ->assertDispatched('dislikeToggled');
});

test('component can refresh likes', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $component = Livewire::test(LikeButton::class, ['model' => $post])
        ->assertSet('likesCount', 0);

    $post->like(null, '127.0.0.1');

    $component->call('loadLikes')
        ->assertSet('likesCount', 1);
});

test('component respects show count property', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    Livewire::test(LikeButton::class, [
        'model' => $post,
        'showCount' => false,
    ])->assertSet('showCount', false);
});

test('component respects show dislike property', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    Livewire::test(LikeButton::class, [
        'model' => $post,
        'showDislike' => false,
    ])->assertSet('showDislike', false);
});

test('component renders view', function () {
    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    Livewire::test(LikeButton::class, ['model' => $post])
        ->assertViewIs('likeable::livewire.like-button');
});

test('component tracks authenticated user likes', function () {
    $user = TestUser::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
    ]);

    $post = TestPost::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $this->actingAs($user);

    Livewire::test(LikeButton::class, ['model' => $post])
        ->call('like')
        ->assertSet('isLiked', true);

    expect($post->fresh()->isLikedBy($user->id))->toBeTrue();
});
