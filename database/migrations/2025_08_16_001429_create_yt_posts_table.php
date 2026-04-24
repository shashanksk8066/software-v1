<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateYtPostsTable extends Migration
{
    public function up()
    {
        Schema::create('yt_posts', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('channel_id')->index(); // matches facebook_pages.page_id
            $table->string('video_path')->nullable(); // drive file id or remote URL
            $table->text('caption')->nullable();
            $table->enum('status', ['posted','failed'])->default('posted');
            $table->timestamp('posted_at')->nullable();
            $table->text('response')->nullable(); // raw FB response for debugging
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('yt_posts');
    }
}