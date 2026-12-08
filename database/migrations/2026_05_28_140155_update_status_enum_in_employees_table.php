<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            ALTER TABLE employees 
            MODIFY COLUMN status 
            ENUM(
                'upcoming',
                'probation',
                'active',
                'notice_period',
                'exited'
            ) NOT NULL DEFAULT 'upcoming'
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE employees 
            MODIFY COLUMN status 
            ENUM(
                'active',
                'probation',
                'notice_period',
                'exited'
            ) NOT NULL DEFAULT 'probation'
        ");
    }
};