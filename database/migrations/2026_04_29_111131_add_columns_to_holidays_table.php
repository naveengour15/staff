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
        Schema::table('holidays', function (Blueprint $table) {
            $table->date('from_date')->after('title');
            $table->date('to_date')->after('from_date');

            $table->dropColumn('date'); // remove old column
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('holidays', function (Blueprint $table) {
            $table->date('date')->nullable();

            $table->dropColumn(['from_date', 'to_date']);
        });
    }
};
