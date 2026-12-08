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
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('ticket_no')->nullable()->after('id');
            $table->unsignedBigInteger('created_by_id')
                  ->nullable()
                  ->after('reassign');
            $table->unsignedBigInteger('updated_by_id')
                  ->nullable()
                  ->after('created_by_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn([
                'ticket_no',
                'created_by_id',
                'updated_by_id'
            ]);
        });
    }
};