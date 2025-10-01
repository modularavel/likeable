<?php

namespace Modularavel\Likeable;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Modularavel\Likeable\Http\Livewire\LikeButton;

class LikeableServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Load the migrations
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        // Load the views
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'likeable');

        // Register Livewire component
        Livewire::component('likeable::like-button', LikeButton::class);

        // Publish the config file to the application's config directory
        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/modularavel/likeable'),
        ], 'likeable-views');

        // Publish the migrations to the application's migrations directory
        $this->publishes([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], 'likeable-migrations');

        // Publish the config file to the application's config directory
        $this->publishes([
            __DIR__.'/../config/likeable.php' => config_path('modularavel/likeable.php'),
        ], 'likeable-config');
    }

    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/likeable.php', 'likeable-config'
        );
    }
}
