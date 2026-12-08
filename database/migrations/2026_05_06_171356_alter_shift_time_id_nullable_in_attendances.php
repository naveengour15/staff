<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->unsignedBigInteger('shift_time_id')
                  ->nullable()      // ✅ allow NULL
                  ->default(null)   // ✅ default NULL
                  ->change();
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->unsignedBigInteger('shift_time_id')
                  ->default(1)      // revert back
                  ->nullable(false)
                  ->change();
        });
    }
};