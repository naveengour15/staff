<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('hr_broadcasts', function (Blueprint $table) {
            $table->id();
            $table->string('subject', 200);
            $table->longText('message');
            $table->enum('recipient_type', ['all', 'department', 'individual']);
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->unsignedBigInteger('sender_id')->nullable();
            $table->string('sender_name')->nullable();
            $table->string('status', 20)->default('processing');
            $table->timestamps();

            $table->index('recipient_type');
            $table->index('status');
            $table->index('sender_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_broadcasts');
    }
};
