<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("
            ALTER TABLE task_assignments 
            MODIFY status ENUM('pending','in_progress','completed','reassigned','cancelled') 
            DEFAULT 'pending'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE tasks 
            MODIFY status ENUM('pending','in_progress','completed','reassigned') 
            DEFAULT 'pending'
        ");
    }
};
