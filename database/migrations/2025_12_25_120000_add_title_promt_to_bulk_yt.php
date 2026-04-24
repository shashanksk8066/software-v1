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
        Schema::table('bulk_yt', function (Blueprint $table) {
            if (! Schema::hasColumn('bulk_yt', 'title_promt')) {
                $table->text('title_promt')->nullable()->after('ai_caption_prompt');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bulk_yt', function (Blueprint $table) {
            if (Schema::hasColumn('bulk_yt', 'title_promt')) {
                $table->dropColumn('title_promt');
            }
        });
    }
};
