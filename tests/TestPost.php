<?php

namespace Modularavel\Likeable\Tests;

use Illuminate\Database\Eloquent\Model;
use Modularavel\Likeable\Traits\Likeable;

class TestPost extends Model
{
    use Likeable;

    protected $table = 'posts';

    protected $guarded = [];
}
