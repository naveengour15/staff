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
        Schema::table('ticket_trails', function (Blueprint $table) {
            $table->unsignedBigInteger('call_category')
                ->nullable()
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_trails', function (Blueprint $table) {
            $table->enum('call_category', [
                'Phone',
                'WhatsApp',
                'Video',
                'SMS',
                'Email'
            ])->nullable()->change();
        });
    }
};
