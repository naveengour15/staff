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
        Schema::table('payrolls', function (Blueprint $table) {
            $table->decimal('pf_amount', 10, 2)->default(0)->after('deductions');
            $table->decimal('esi_amount', 10, 2)->default(0)->after('pf_amount');
            $table->decimal('professional_tax', 10, 2)->default(0)->after('esi_amount');
            $table->decimal('tds_amount', 10, 2)->default(0)->after('professional_tax');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
          $table->dropColumn([
                'pf_amount',
                'esi_amount',
                'professional_tax',
                'tds_amount',
            ]);
        });
    }
};
