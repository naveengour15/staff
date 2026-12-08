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
        DB::statement("ALTER TABLE documents MODIFY COLUMN type ENUM('aadhaar_document','pan_document','passport_document','bank_passbook_document','address_proof_document','academic_certificates','offer_letter','last_company_proof','last_company_salary_slips','police_verification','id_proof','pan_card','passport_photo','bank_document','address_proof','employer_proof', 'signature') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE documents MODIFY COLUMN type ENUM('aadhaar_document','pan_document','passport_document','bank_passbook_document','address_proof_document','academic_certificates','offer_letter','last_company_proof','last_company_salary_slips','police_verification','id_proof','pan_card','passport_photo','bank_document','address_proof','employer_proof') NOT NULL");
    }
};
