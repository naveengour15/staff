<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            // Remove old global unique indexes
            $table->dropUnique('roles_name_unique');
            $table->dropUnique('roles_slug_unique');

            // Add tenant-wise unique indexes
            $table->unique(
                ['tenant_id', 'name'],
                'roles_tenant_name_unique'
            );

            $table->unique(
                ['tenant_id', 'slug'],
                'roles_tenant_slug_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            // Remove tenant-wise unique indexes
            $table->dropUnique('roles_tenant_name_unique');
            $table->dropUnique('roles_tenant_slug_unique');

            // Restore global unique indexes
            $table->unique('name', 'roles_name_unique');
            $table->unique('slug', 'roles_slug_unique');
        });
    }
};