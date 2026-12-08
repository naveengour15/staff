<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('departments', function (Blueprint $table) {

            // Drop old unique indexes
            $table->dropUnique('departments_name_unique');
            $table->dropUnique('departments_code_unique');

            // Create tenant-wise unique indexes
            $table->unique(['tenant_id', 'name'], 'departments_tenant_name_unique');
            $table->unique(['tenant_id', 'code'], 'departments_tenant_code_unique');
        });
    }

    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {

            // Drop tenant-wise unique indexes
            $table->dropUnique('departments_tenant_name_unique');
            $table->dropUnique('departments_tenant_code_unique');

            // Restore original unique indexes
            $table->unique('name');
            $table->unique('code');
        });
    }
};