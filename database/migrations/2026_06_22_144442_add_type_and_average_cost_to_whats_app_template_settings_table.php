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
            $table->enum('type', ['marketing', 'utility', 'authentication'])
                  ->default('utility')
                  ->after('status');

            $table->double('average_cost', 10, 2)
                  ->nullable()
                  ->after('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('whats_app_template_settings', function (Blueprint $table) {
            $table->dropColumn(['type', 'average_cost']);
        });
    }
};
