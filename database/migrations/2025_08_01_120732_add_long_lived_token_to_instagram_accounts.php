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
    Schema::table('instagram_accounts', function (Blueprint $table) {
        $table->text('long_lived_token')->nullable();
    });
}

public function down(): void
{
    Schema::table('instagram_accounts', function (Blueprint $table) {
        $table->dropColumn('long_lived_token');
    });
}

};
