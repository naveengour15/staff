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
        Schema::table('pjp_month_detail_trails', function (Blueprint $table) {
            if (!Schema::hasColumn('pjp_month_detail_trails', 'action')) {
                $table->string('action')->nullable()->after('remark');
            }
            if (!Schema::hasColumn('pjp_month_detail_trails', 'updated_by')) {
                $table->unsignedBigInteger('updated_by')->nullable()->after('action');
                $table->index('updated_by');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pjp_month_detail_trails', function (Blueprint $table) {
            if (Schema::hasColumn('pjp_month_detail_trails', 'updated_by')) {
                $table->dropIndex(['updated_by']);
                $table->dropColumn('updated_by');
            }
            if (Schema::hasColumn('pjp_month_detail_trails', 'action')) {
                $table->dropColumn('action');
            }
        });
    }
};
