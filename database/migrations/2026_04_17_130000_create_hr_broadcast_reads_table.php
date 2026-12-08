<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('hr_broadcast_reads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hr_broadcast_id');
            $table->unsignedBigInteger('employee_id');
            $table->timestamp('read_at')->useCurrent();
            $table->timestamps();

            $table->unique(['hr_broadcast_id', 'employee_id'], 'hr_broadcast_reads_unique');
            $table->index('employee_id');
            $table->index('read_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_broadcast_reads');
    }
};
