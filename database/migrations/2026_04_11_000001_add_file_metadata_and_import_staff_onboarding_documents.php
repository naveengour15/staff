<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->string('mime_type')->nullable()->after('original_name');
            $table->unsignedBigInteger('file_size')->nullable()->after('mime_type');
        });

        if (!Schema::hasTable('staff_onboarding_documents')) {
            return;
        }

        $rows = DB::table('staff_onboarding_documents as sod')
            ->join('employees as e', 'e.id', '=', 'sod.staff_onboarding_id')
            ->leftJoin('documents as d', function ($join) {
                $join->on('d.employee_id', '=', 'sod.staff_onboarding_id')
                    ->on('d.type', '=', 'sod.document_type')
                    ->on('d.file_path', '=', 'sod.file_path');
            })
            ->whereNull('d.id')
            ->select([
                'sod.staff_onboarding_id as employee_id',
                'sod.document_type as type',
                'sod.file_path',
                'sod.file_name as original_name',
                'sod.mime_type',
                'sod.file_size',
                'sod.status',
                'sod.verified_at',
                'sod.verified_by',
                'sod.verification_notes as notes',
                'sod.created_at',
                'sod.updated_at',
            ])
            ->get()
            ->map(fn ($row) => (array) $row)
            ->all();

        if ($rows !== []) {
            DB::table('documents')->insert($rows);
        }
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn(['mime_type', 'file_size']);
        });
    }
};