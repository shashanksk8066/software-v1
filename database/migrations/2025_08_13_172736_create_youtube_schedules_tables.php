<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bulk YouTube table
        Schema::create('bulk_yt', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('channel_id'); // references youtube_accounts.id
            $table->string('drive_link'); // Google Drive folder link
            $table->string('post_times'); // Comma-separated or JSON of times in a day
            $table->string('days'); // Comma-separated or JSON of days
            $table->text('static_caption')->nullable(); // Fixed caption for all posts
            $table->text('ai_caption_prompt')->nullable(); // AI-generated caption prompt
            $table->timestamps();
        });

        // Manual YouTube table
        Schema::create('manual_yt', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('channel_id'); // references youtube_accounts.id
            $table->string('video_url'); // Local storage path or Drive link
            $table->text('description')->nullable(); // Video description
            $table->dateTime('schedule_datetime'); // When to post
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manual_yt');
        Schema::dropIfExists('bulk_yt');
    }
};