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
        Schema::create('asset_assign_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('employee_id');

            $table->unsignedBigInteger('asset_item_id');

            $table->text('description')->nullable();

            $table->enum('status', [
                'pending',
                'assigned',
                'accepted',
                'submitted',
                'rejected'
            ])->default('pending');

            $table->date('assign_date')->nullable();

            $table->date('accept_date')->nullable();

            $table->date('submit_date')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_assign_items');
    }
};
