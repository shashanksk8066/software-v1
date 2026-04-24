<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bulk_fb', function (Blueprint $table) {
            $table->id();
            $table->foreignId('facebook_page_id')->constrained('facebook_pages')->onDelete('cascade');
            $table->string('drive_link')->nullable();
            $table->json('post_times'); // store array of times
            $table->string('days')->nullable(); // e.g., Mon,Tue,Wed
            $table->text('static_caption')->nullable();
            $table->text('ai_caption_prompt')->nullable();
            $table->string('post_type'); // image/video/etc.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bulk_fb');
    }
};
