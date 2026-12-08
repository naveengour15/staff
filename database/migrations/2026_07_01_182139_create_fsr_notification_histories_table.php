<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fsr_notification_histories', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('reference_id')->nullable();
            $table->unsignedBigInteger('employee_id')->nullable();

            $table->string('notification_type')->nullable();
            $table->unsignedBigInteger('notification_type_id')->nullable();
            $table->unsignedBigInteger('template_id')->nullable();

            $table->string('type', 50)->default('SMS');

            $table->enum('whatsapp_type', [
                'marketing',
                'utility',
                'authentication'
            ])->default('utility');

            $table->double('average_cost')->nullable();

            $table->string('send_to', 50)->nullable();

            $table->string('title')->nullable();

            $table->text('body')->nullable();

            $table->string('status', 20)->default('failed');

            $table->timestamps();

            // Optional indexes
            $table->index('reference_id');
            $table->index('employee_id');
            $table->index('template_id');
            $table->index('notification_type_id');
            $table->index('status');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fsr_notification_histories');
    }
};
