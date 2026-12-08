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
    Schema::table('tasks', function (Blueprint $table) {

      

        $table->string('category')->nullable();

        $table->decimal('estimated_hours', 5, 2)->nullable();

        $table->string('recurring')->nullable();

        $table->text('tags')->nullable();

        $table->text('success_criteria')->nullable();
    });

    DB::statement("
        ALTER TABLE tasks
        MODIFY category VARCHAR(255) NULL AFTER assigned_by,
        MODIFY estimated_hours DECIMAL(5,2) NULL AFTER category,
        MODIFY recurring VARCHAR(255) NULL AFTER estimated_hours,
        MODIFY tags TEXT NULL AFTER recurring,
        MODIFY success_criteria TEXT NULL AFTER tags
    ");
}
};
