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
        Schema::create('leave_trackers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('employee_id');

            $table->integer('carried_fwd')->default(0);
            $table->integer('total_entitled')->default(0);
            $table->integer('used')->default(0);
            $table->integer('pending')->default(0);
            $table->integer('balance')->default(0);
             $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamps();
             $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_trackers');
    }
};
