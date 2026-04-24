<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFbPostsTable extends Migration
{
    public function up()
    {
        Schema::create('fb_posts', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('facebook_page_id')->index(); // matches facebook_pages.page_id
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('video_path')->nullable(); // drive file id or remote URL
            $table->text('caption')->nullable();
            $table->enum('post_type', ['video', 'reel'])->default('reel');
            $table->enum('status', ['posted','failed'])->default('posted');
            $table->timestamp('posted_at')->nullable();
            $table->text('response')->nullable(); // raw FB response for debugging
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('fb_posts');
    }
}