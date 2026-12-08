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
        Schema::create('pjp_month_detail_trails', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('pjp_month_detail_id')->constrained('pjp_month_details')->onDelete('cascade');
            $table->foreignId('pjp_month_id')->constrained('pjp_month')->onDelete('cascade');
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('employees_id');
            $table->date('date');
            $table->string('location');
            $table->text('remark')->nullable();
            $table->timestamps();
            $table->softDeletes();
            // Indexes
            $table->index('tenant_id');
            $table->index('employees_id');
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pjp_month_detail_trails');
    }
};
