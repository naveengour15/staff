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
        Schema::create('fsr_new_clients', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('role_id')->nullable();
            $table->string('role_name');
            $table->string('fullname');
            $table->string('email')->unique();
            $table->string('mobile')->unique();
            $table->string('company_name');
            $table->string('address1');
            $table->string('address2');
            $table->string('city_name');
            $table->string('state_name');
            $table->string('country_name');
            $table->string('status')->default('active');     
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->string('deleted_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fsr_new_client');
    }
};
