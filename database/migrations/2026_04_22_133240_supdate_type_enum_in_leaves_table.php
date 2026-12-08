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
            ALTER TABLE leaves 
            MODIFY COLUMN type 
            ENUM('casual','sick','privilege','medical','unpaid','paid') 
            NOT NULL
        ");
        DB::statement("
            ALTER TABLE leaves 
            MODIFY COLUMN status 
            ENUM('pending','approved','rejected','cancelled') 
            NOT NULL
        ");

        
    }   

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE leaves 
            MODIFY COLUMN type 
            ENUM('casual','sick','privilege','medical','unpaid') 
            NOT NULL
        ");

        DB::statement("
            ALTER TABLE leaves 
            MODIFY COLUMN status 
            ENUM('pending','approved','rejected') 
            NOT NULL
        ");
    }
};
