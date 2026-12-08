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
         Schema::table('fsr_customer_emi_pendings', function (Blueprint $table) {
            $table->string('product_type')->nullable()->after('emi_status');
            $table->string('retailer_name')->nullable()->after('product_type');
            $table->string('retailer_mobile')->nullable()->after('retailer_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fsr_customer_emi_pendings', function (Blueprint $table) {
            $table->dropColumn(['product_type', 'retailer_name', 'retailer_mobile']);
        });
    }
};
