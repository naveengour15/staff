<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pjp_month', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('employees_id');
            $table->string('month', 10)->nullable()->comment('Format: YYYY-MM');
            $table->enum('status', ['approve', 'reject', 'pending'])->default('pending');
            $table->string('reject_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
            // Indexes
            $table->index('tenant_id');
            $table->index('employees_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pjp_month');
    }
};
?>
