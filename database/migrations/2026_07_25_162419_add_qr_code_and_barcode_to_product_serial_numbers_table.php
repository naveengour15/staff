<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_serial_numbers', function (Blueprint $table) {
            $table->longText('qr_code')->nullable()->after('serial_no');
            $table->longText('barcode')->nullable()->after('qr_code');
        });
    }

    public function down(): void
    {
        Schema::table('product_serial_numbers', function (Blueprint $table) {
            $table->dropColumn(['qr_code', 'barcode']);
        });
    }
};