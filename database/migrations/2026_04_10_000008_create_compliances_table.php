<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('compliances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->unique()->constrained()->cascadeOnDelete();
            $table->boolean('nda_signed')->default(false);
            $table->timestamp('nda_signed_at')->nullable();
            $table->boolean('tnc_signed')->default(false);
            $table->timestamp('tnc_signed_at')->nullable();
            $table->boolean('rule_book_signed')->default(false);
            $table->timestamp('rule_book_signed_at')->nullable();
            $table->boolean('travel_policy_signed')->default(false);
            $table->timestamp('travel_policy_signed_at')->nullable();
            $table->boolean('posh_completed')->default(false);
            $table->timestamp('posh_completed_at')->nullable();
            $table->boolean('police_verification')->default(false);
            $table->timestamp('police_verification_at')->nullable();
            $table->enum('bg_check_status', ['pending','in_progress','clear','adverse'])->default('pending');
            $table->text('bg_check_notes')->nullable();
            $table->enum('risk_level', ['low','medium','high'])->default('high');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compliances');
    }
};