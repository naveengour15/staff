<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change ENUM to VARCHAR(100) using raw SQL
        DB::statement("ALTER TABLE documents MODIFY COLUMN type VARCHAR(100) NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to ENUM (keeping all possible values)
        DB::statement("ALTER TABLE documents MODIFY COLUMN type ENUM(
            'id_proof', 'pan_card', 'address_proof', 'bank_document',
            'passport_photo', 'offer_letter', 'employer_proof',
            'academic_certificates', 'police_verification',
            'aadhaar_document', 'pan_document', 'passport_document',
            'bank_passbook_document', 'address_proof_document',
            'last_company_proof', 'last_company_salary_slips'
        )");
    }
};
