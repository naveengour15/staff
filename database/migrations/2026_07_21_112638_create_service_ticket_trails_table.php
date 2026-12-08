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
        Schema::create('service_ticket_trails', function (Blueprint $table) {
            $table->id();

            $table->foreignId('service_ticket_id')
                ->constrained('service_tickets')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
                   
            $table->unsignedBigInteger('tenant_id')
                ->nullable();
            $table->string('serial_no')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('mobile_no', 15)->nullable();

            $table->unsignedBigInteger('service_center_id')->nullable();            
            $table->timestamp('service_center_assign_date')->nullable();

            $table->unsignedBigInteger('engineer_id')->nullable();
            $table->timestamp('engineer_assign_date')->nullable();

            $table->string('admin_note')->nullable();
            $table->string('close_note')->nullable();

            $table->enum('priority', ['Low', 'Medium', 'High', 'Urgent'])->default('Medium');

            $table->text('customer_address')->nullable();
            $table->text('issue_detail')->nullable();
            $table->string('bill_photo')->nullable();

            $table->string('status')->default('pending');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_ticket_trails');
    }
};