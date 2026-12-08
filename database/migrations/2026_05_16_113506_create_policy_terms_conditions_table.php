<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('policy_terms_conditions', function (Blueprint $table) {
            $table->id();
            
            $table->string('title', 255)->nullable();
            $table->string('slug', 100)->unique()->nullable();
            $table->longText('description')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active')->nullable();
            
            // 🔹 Explicit created_at
            $table->timestamp('created_at')->nullable();
            
            // 🔹 Explicit updated_at (with index for faster queries)
            $table->timestamp('updated_at')->nullable()->index();
            
            // ❌ Remove $table->timestamps() if using explicit fields above
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('policy_terms_conditions');
    }
};