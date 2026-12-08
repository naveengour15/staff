<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

     protected array $tables = [
        'action_trails',
        'appraisals',
        'clients',
        'client_contacts',
        'fsr_clients',
        'leave_carry_forwards',
        'lop_registers',
        'mobile_verifications',
        'modules',
        'payroll_arrear_payments',
        'payroll_payments',
        'policy_terms_conditions',
        'tickets',
        'ticket_trails',
        'travel_claim_payments',
        'whats_app_template_settings',
    ];


    public function up(): void
    {
        foreach ($this->tables as $tableName) {

            if (Schema::hasTable($tableName) &&
                !Schema::hasColumn($tableName, 'tenant_id')) {

                Schema::table($tableName, function (Blueprint $table) {
                    $table->unsignedBigInteger('tenant_id')
                        ->nullable()
                        ->after('id');

                    $table->index('tenant_id');
                });
            }
        }


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach ($this->tables as $tableName) {

            if (Schema::hasTable($tableName) &&
                Schema::hasColumn($tableName, 'tenant_id')) {

                Schema::table($tableName, function (Blueprint $table) {

                    // Drop index if exists
                    // try {
                    //     $table->dropIndex(['tenant_id']);                        
                    // } catch (\Exception $e) {
                    //     // Ignore if index doesn't exist
                    // }

                    $table->dropColumn('tenant_id');
                });
            }
        }

    
    }
};
