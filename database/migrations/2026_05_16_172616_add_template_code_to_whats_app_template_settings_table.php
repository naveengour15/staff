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
        Schema::table('whats_app_template_settings', function (Blueprint $table) {
            $table->string('template_code')->nullable()->after('template_name');
            $table->text('description')->nullable()->after('data');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('whats_app_template_settings', function (Blueprint $table) {
            $table->dropColumn(['template_code', 'description']);
        });
    }
};
