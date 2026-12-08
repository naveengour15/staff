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
        Schema::table('tenants', function (Blueprint $table) {

            $table->decimal('gateway_charges', 10, 2)
                  ->default(0)
                  ->after('payment_option');

            $table->enum('gateway_charges_status', [
                    'active',
                    'inactive'
                ])
                ->default('inactive')
                ->after('gateway_charges');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn([
                'gateway_charges',
                'gateway_charges_status'
            ]);
        });
    }
};