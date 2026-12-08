<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Alter payrolls status column to include partial_payment and on_hold
        DB::statement("ALTER TABLE `payrolls` MODIFY `status` ENUM(
            'pending',
            'processed',
            'partial_payment',
            'on_hold'
        ) NOT NULL DEFAULT 'pending'");

        // Alter travel_claims status column to include partial_payment and cleared
        DB::statement("ALTER TABLE `travel_claims` MODIFY `status` ENUM(
            'pending',
            'approved',
            'rejected',
            'partial_payment',
            'cleared'
        ) NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `payrolls` MODIFY `status` ENUM(
            'pending',
            'processed',
            'on_hold'
        ) NOT NULL DEFAULT 'pending'");

        DB::statement("ALTER TABLE `travel_claims` MODIFY `status` ENUM(
            'pending',
            'approved',
            'rejected'
        ) NOT NULL DEFAULT 'pending'");
    }
};
