<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('bulk_schedules', function (Blueprint $table) {
    $table->text('static_caption')->nullable();
    $table->text('ai_caption_prompt')->nullable();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bulk_schedules', function (Blueprint $table) {
            //
        });
    }
};
