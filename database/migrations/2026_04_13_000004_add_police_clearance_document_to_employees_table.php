<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            if (!Schema::hasColumn('employees', 'police_clearance_document')) {
                $table->text('police_clearance_document')->nullable()->after('offer_letter_document');
            }
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            if (Schema::hasColumn('employees', 'police_clearance_document')) {
                $table->dropColumn('police_clearance_document');
            }
        });
    }
};
