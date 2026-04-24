<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('bulk_yt') && Schema::hasColumn('bulk_yt', 'title_promt')) {
            // Use raw statement to rename column; avoids requiring doctrine/dbal
            DB::statement('ALTER TABLE `bulk_yt` CHANGE `title_promt` `title_prompt` TEXT NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('bulk_yt') && Schema::hasColumn('bulk_yt', 'title_prompt')) {
            DB::statement('ALTER TABLE `bulk_yt` CHANGE `title_prompt` `title_promt` TEXT NULL');
        }
    }
};
