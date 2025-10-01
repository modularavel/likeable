<?php

return [
    /*
    |--------------------------------------------------------------------------
    | User Model
    |--------------------------------------------------------------------------
    |
    | The user model to use for likes. By default, it uses the configured
    | auth user model.
    |
    */
    'user_model' => config('auth.providers.users.model', '\App\Models\User::class'),

    /*
    |--------------------------------------------------------------------------
    | Track by IP Address
    |--------------------------------------------------------------------------
    |
    | When set to true, guests will be able to like/dislike items based on
    | their IP address. When false, only authenticated users can interact.
    |
    */
    'track_by_ip' => true,

    /*
    |--------------------------------------------------------------------------
    | Show Counts
    |--------------------------------------------------------------------------
    |
    | Display the like and dislike counts by default on the button component.
    |
    */
    'show_counts' => true,

    /*
    |--------------------------------------------------------------------------
    | Enable Dislikes
    |--------------------------------------------------------------------------
    |
    | Enable or disable the dislike functionality. Set to false if you only
    | want likes without dislikes.
    |
    */
    'enable_dislikes' => true,
];
