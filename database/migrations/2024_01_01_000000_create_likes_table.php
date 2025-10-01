<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('likes', function (Blueprint $table) {
            $table->id();
            $table->morphs('likeable');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->enum('type', ['like', 'dislike'])->default('like');
            $table->timestamps();

            //$table->index(['likeable_type', 'likeable_id']);
            //$table->index('user_id');
            $table->unique(['likeable_type', 'likeable_id', 'user_id', 'ip_address'], 'likes_unique');
        });
    }

    public function down()
    {
        Schema::dropIfExists('likes');
    }
};
