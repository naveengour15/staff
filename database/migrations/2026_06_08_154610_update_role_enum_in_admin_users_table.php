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
            ALTER TABLE admin_users 
            MODIFY role ENUM('superadmin','admin','hr','manager', 'readonly') 
            DEFAULT 'readonly'
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE admin_users 
            MODIFY role ENUM('superadmin','admin','hr','manager', 'readonly') 
            DEFAULT 'readonly'
        ");
    }
};
