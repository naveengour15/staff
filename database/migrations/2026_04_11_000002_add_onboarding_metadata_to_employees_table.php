<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $this->addColumnIfMissing('employees', 'ip_address', fn (Blueprint $table) => $table->string('ip_address', 45)->nullable()->after('email'));
        $this->addColumnIfMissing('employees', 'device', fn (Blueprint $table) => $table->text('device')->nullable()->after('ip_address'));
        $this->addColumnIfMissing('employees', 'latitude', fn (Blueprint $table) => $table->decimal('latitude', 10, 7)->nullable()->after('device'));
        $this->addColumnIfMissing('employees', 'longitude', fn (Blueprint $table) => $table->decimal('longitude', 10, 7)->nullable()->after('latitude'));
        $this->addColumnIfMissing('employees', 'previous_employer_address', fn (Blueprint $table) => $table->text('previous_employer_address')->nullable()->after('last_job_title'));
        $this->addColumnIfMissing('employees', 'education_details', fn (Blueprint $table) => $table->text('education_details')->nullable()->after('reason_for_leaving'));
        $this->addColumnIfMissing('employees', 'joining_form_declared', fn (Blueprint $table) => $table->boolean('joining_form_declared')->default(false)->after('education_details'));
        $this->addColumnIfMissing('employees', 'employment_history_ack', fn (Blueprint $table) => $table->boolean('employment_history_ack')->default(false)->after('joining_form_declared'));
        $this->addColumnIfMissing('employees', 'government_id_ack', fn (Blueprint $table) => $table->boolean('government_id_ack')->default(false)->after('employment_history_ack'));
        $this->addColumnIfMissing('employees', 'bank_details_ack', fn (Blueprint $table) => $table->boolean('bank_details_ack')->default(false)->after('government_id_ack'));
        $this->addColumnIfMissing('employees', 'nominee_emergency_ack', fn (Blueprint $table) => $table->boolean('nominee_emergency_ack')->default(false)->after('bank_details_ack'));
        $this->addColumnIfMissing('employees', 'passport_number', fn (Blueprint $table) => $table->string('passport_number')->nullable()->after('pan_number'));
        $this->addColumnIfMissing('employees', 'driving_license_number', fn (Blueprint $table) => $table->string('driving_license_number')->nullable()->after('passport_number'));
        $this->addColumnIfMissing('employees', 'aadhar_document', fn (Blueprint $table) => $table->text('aadhar_document')->nullable()->after('driving_license_number'));
        $this->addColumnIfMissing('employees', 'pan_document', fn (Blueprint $table) => $table->text('pan_document')->nullable()->after('aadhar_document'));
        $this->addColumnIfMissing('employees', 'passport_document', fn (Blueprint $table) => $table->text('passport_document')->nullable()->after('pan_document'));
        $this->addColumnIfMissing('employees', 'driving_license_document', fn (Blueprint $table) => $table->text('driving_license_document')->nullable()->after('passport_document'));
        $this->addColumnIfMissing('employees', 'degree_certificate', fn (Blueprint $table) => $table->text('degree_certificate')->nullable()->after('driving_license_document'));
        $this->addColumnIfMissing('employees', 'work_permit', fn (Blueprint $table) => $table->text('work_permit')->nullable()->after('degree_certificate'));
        $this->addColumnIfMissing('employees', 'profile_image', fn (Blueprint $table) => $table->text('profile_image')->nullable()->after('work_permit'));
        $this->addColumnIfMissing('employees', 'current_step', fn (Blueprint $table) => $table->unsignedInteger('current_step')->nullable()->after('profile_image'));
        $this->addColumnIfMissing('employees', 'notes', fn (Blueprint $table) => $table->text('notes')->nullable()->after('current_step'));
    }

    public function down(): void
    {
        $columns = [
            'ip_address',
            'device',
            'latitude',
            'longitude',
            'previous_employer_address',
            'education_details',
            'joining_form_declared',
            'employment_history_ack',
            'government_id_ack',
            'bank_details_ack',
            'nominee_emergency_ack',
            'passport_number',
            'driving_license_number',
            'aadhar_document',
            'pan_document',
            'passport_document',
            'driving_license_document',
            'degree_certificate',
            'work_permit',
            'profile_image',
            'current_step',
            'notes',
        ];

        foreach ($columns as $column) {
            $this->dropColumnIfExists('employees', $column);
        }
    }

    private function addColumnIfMissing(string $tableName, string $column, \Closure $callback): void
    {
        if (Schema::hasColumn($tableName, $column)) {
            return;
        }

        Schema::table($tableName, $callback);
    }

    private function dropColumnIfExists(string $tableName, string $column): void
    {
        if (!Schema::hasColumn($tableName, $column)) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($column) {
            $table->dropColumn($column);
        });
    }
};