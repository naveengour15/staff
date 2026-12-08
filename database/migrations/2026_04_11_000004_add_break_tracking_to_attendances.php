<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->timestamp('break_start')->nullable()->after('day_out');
            $table->timestamp('break_end')->nullable()->after('break_start');
            $table->integer('total_break_minutes')->default(0)->after('break_end');
            $table->decimal('total_hours', 5, 2)->default(0)->after('total_break_minutes');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['break_start', 'break_end', 'total_break_minutes', 'total_hours']);
        });
    }
};
