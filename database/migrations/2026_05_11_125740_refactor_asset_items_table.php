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
        // 🔹 Step 1: Drop existing table (agar data important nahi hai)
        Schema::dropIfExists('asset_items');

        // 🔹 Step 2: Recreate with only required columns
        Schema::create('asset_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->integer('qty')->default(1);
            $table->timestamps();
        });
    }

   
    public function down(): void
    {
        // 🔹 Rollback: Recreate old structure (optional - agar future me zaroorat pade)
        Schema::dropIfExists('asset_items');
        
   
    }
};