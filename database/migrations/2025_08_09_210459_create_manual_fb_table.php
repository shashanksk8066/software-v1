<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('manual_fb', function (Blueprint $table) {
            $table->id();
            $table->foreignId('facebook_page_id')->constrained('facebook_pages')->onDelete('cascade');
            $table->string('video_url')->nullable();
            $table->text('description')->nullable();
            $table->dateTime('schedule_datetime');
            $table->string('post_type');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manual_fb');
    }
};
