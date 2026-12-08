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
        Schema::create('service_center_staff', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('service_center_id');

            $table->string('staff_code')->unique();

            $table->string('full_name');
            $table->string('mobile_no', 15)->unique();
            $table->string('email')->nullable()->unique();

            $table->string('designation')->nullable();
            $table->string('specialization')->nullable();

            $table->string('password');

            $table->enum('status', ['active', 'inactive'])
                ->default('active');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_center_staff');
    }
};