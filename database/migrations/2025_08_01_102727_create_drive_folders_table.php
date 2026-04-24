<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('drive_folders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('instagram_account_id')->constrained()->onDelete('cascade');
        $table->string('folder_link');
        $table->timestamp('last_fetched_at')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drive_folders');
    }
};
