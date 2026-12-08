<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('notification_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->string('notification_type')->nullable();
            $table->unsignedBigInteger('notification_type_id')->nullable();
            $table->string('type', 50)->default('SMS');
            $table->string('send_to', 50)->nullable();
            $table->string('title')->nullable();
            $table->text('body')->nullable();
            $table->string('status', 20)->default('failed');
            $table->timestamps();

            $table->index(['notification_type', 'notification_type_id'], 'notif_hist_type_type_id_idx');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_history');
    }
};
