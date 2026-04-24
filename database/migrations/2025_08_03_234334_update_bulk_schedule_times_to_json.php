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
        $table->json('post_times')->nullable()->after('drive_link');
        $table->dropColumn('post_time');
    });
}

public function down()
{
    Schema::table('bulk_schedules', function (Blueprint $table) {
        $table->time('post_time')->nullable();
        $table->dropColumn('post_times');
    });
}
};
