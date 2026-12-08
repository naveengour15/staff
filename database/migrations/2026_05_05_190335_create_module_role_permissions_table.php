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
        Schema::create('module_role_permissions', function (Blueprint $table) {
            $table->id();
             $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('role_id')->nullable();
            $table->string('module_name'); // employees, payroll etc
            $table->integer('view')->default('0');
            $table->integer('add')->default('0');
            $table->integer('edit')->default('0');
            $table->integer('delete')->default('0');
            $table->integer('import')->default('0');
            $table->integer('export')->default('0');
            $table->timestamps();
             $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
    }
};
