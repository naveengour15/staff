<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_tickets_eng_feedback_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('service_ticket_id')->nullable(); // singular better
            $table->enum('by', ['admin', 'eng', 'sc'])->default('admin');
            $table->string('name')->nullable();
            $table->unsignedBigInteger('by_id')->nullable();
            $table->date('date')->nullable();
            $table->text('feedback')->nullable();
            $table->timestamps();
            $table->softDeletes();

            
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_tickets_eng_feedback_logs');
    }
};