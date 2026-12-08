<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_part_approvals', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('ticket_id');
            $table->unsignedBigInteger('service_center_id');
            $table->unsignedBigInteger('engineer_id');

            $table->string('part_name');
            $table->string('serial_no')->nullable();

            $table->enum('warranty', ['yes', 'no'])->default('no');

            $table->timestamps();

            $table->index('tenant_id');
            $table->index('ticket_id');
            $table->index('service_center_id');
            $table->index('engineer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_part_approvals');
    }
};