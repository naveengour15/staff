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
        Schema::create('fsr_day_message_report_count', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->unsignedBigInteger('total_message')->default(0);
            $table->unsignedBigInteger('before_message')->default(0);
            $table->unsignedBigInteger('today_message')->default(0);
            $table->unsignedBigInteger('after_message')->default(0);
            $table->unsignedBigInteger('sent_message')->default(0);
            $table->unsignedBigInteger('failed_message')->default(0);
            $table->string('status')->default('active');
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fsr_day_message_report_count');
    }
};
