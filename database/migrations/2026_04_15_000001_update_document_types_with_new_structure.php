<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, update any existing invalid type values to their new equivalents
        // This prevents data truncation errors when modifying the ENUM
        DB::statement("UPDATE documents SET type = 'pan_document' WHERE type = 'pan_card'");
        DB::statement("UPDATE documents SET type = 'passport_document' WHERE type = 'passport_photo'");
        DB::statement("UPDATE documents SET type = 'bank_passbook_document' WHERE type = 'bank_document'");
        DB::statement("UPDATE documents SET type = 'address_proof_document' WHERE type = 'address_proof'");
        DB::statement("UPDATE documents SET type = 'last_company_proof' WHERE type = 'employer_proof'");

        // Update the documents table enum types to include new document types
        // DB::statement("ALTER TABLE documents MODIFY COLUMN type ENUM(
        //     'aadhaar_document', 'pan_document', 'passport_document', 'bank_passbook_document',
        //     'address_proof_document', 'academic_certificates', 'offer_letter',
        //     'last_company_proof', 'last_company_salary_slips', 'police_verification',
        //     'id_proof', 'pan_card', 'passport_photo', 'bank_document', 'address_proof',
        //     'employer_proof'
        // )");

        // Add a column to track if multiple files are allowed for a document type
        Schema::table('documents', function (Blueprint $table) {
            $table->boolean('is_multiple_allowed')->default(false)->after('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn('is_multiple_allowed');
        });

        // Revert to old enum - keep all values to avoid data truncation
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
