<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->enum('type', [
                'id_proof','pan_card','address_proof','bank_document',
                'passport_photo','offer_letter','employer_proof',
                'academic_certificates','police_verification',
                'nda_signed','rule_book_ack','travel_policy_ack','tnc_signed'
            ]);
            $table->string('file_path');
            $table->string('original_name');
            $table->enum('status', ['pending','uploaded','verified','rejected'])->default('uploaded');
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('admin_users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};