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
        // Update all existing employees to use CHALO format
        $employees = DB::table('employees')->orderBy('id')->get();
        
        foreach ($employees as $index => $employee) {
            $newCode = 'CHALO' . str_pad($index + 1, 4, '0', STR_PAD_LEFT);
            DB::table('employees')
                ->where('id', $employee->id)
                ->update(['employee_code' => $newCode]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to old format if needed
        $employees = DB::table('employees')->orderBy('id')->get();
        
        foreach ($employees as $index => $employee) {
            $oldCode = 'EMP-20260410-' . str_pad($index + 1, 3, '0', STR_PAD_LEFT);
            DB::table('employees')
                ->where('id', $employee->id)
                ->update(['employee_code' => $oldCode]);
        }
    }
};
