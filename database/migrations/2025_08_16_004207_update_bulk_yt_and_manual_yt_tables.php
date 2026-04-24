<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Update bulk_yt table
        Schema::table('bulk_yt', function (Blueprint $table) {
            $table->json('post_times')->change();
            $table->json('days')->change();
            $table->string('title')->after('id');
        });

        // Update manual_yt table
        Schema::table('manual_yt', function (Blueprint $table) {
            $table->string('title')->after('id');
        });
    }

    public function down(): void
    {
        // Revert bulk_yt changes
        Schema::table('bulk_yt', function (Blueprint $table) {
            $table->string('post_times')->change();
            $table->string('days')->change();
            $table->dropColumn('title');
        });

        // Revert manual_yt changes
        Schema::table('manual_yt', function (Blueprint $table) {
            $table->dropColumn('title');
        });
    }
};
