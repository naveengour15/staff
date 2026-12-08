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
        Schema::create('service_centers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();
           
            $table->string('service_center_code')->unique();
            $table->string('service_center_name');

            $table->string('owner_name');
            $table->string('mobile_no', 15)->unique();
            $table->string('email')->nullable()->unique();

            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->text('address')->nullable();

            $table->string('password');

            $table->enum('service_center_type', [
                'authorized',
                'franchise',
                'company_owned',
                'third_party'
            ])->default('authorized');
                        
            // Multiple product categories
            $table->json('service_center_for')->nullable();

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
        Schema::dropIfExists('service_centers');
    }
};
