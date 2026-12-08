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
        DB::statement("
            ALTER TABLE leaves 
            MODIFY type ENUM(
                'casual',
                'sick',
                'privilege',
                'medical',
                'unpaid',
                'compensate',
                'paid',
                'halfday_paid',
                'halfday_unpaid'
            ) NOT NULL
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE leaves 
            MODIFY type ENUM(
                'casual',
                'sick',
                'privilege',
                'medical',
                'unpaid',
                'compensate',
                'paid'
            ) NOT NULL
        ");
    }
};
