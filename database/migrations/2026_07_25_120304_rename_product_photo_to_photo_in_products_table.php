<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Rename column
        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('product_photo', 'photo');
        });

        // Change type to TEXT NULL
        DB::statement("ALTER TABLE products MODIFY photo TEXT NULL");
    }

    public function down(): void
    {
        // Change back to VARCHAR
        DB::statement("ALTER TABLE products MODIFY photo VARCHAR(255) NULL");

        // Rename back
        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('photo', 'product_photo');
        });
    }
};