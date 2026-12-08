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
        Schema::create('pjp_action_trails', function (Blueprint $table) {
            $table->id();
              $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('pjp_month_id')->nullable();

            $table->string('table_name')->nullable();

            // action type: created, updated, approve, reject, delete
            $table->string('action')->nullable();

            $table->unsignedBigInteger('updated_by')->nullable();
            $table->string('updated_by_name')->nullable();
            $table->unsignedBigInteger('updated_by_role_id')->nullable();

            // JSON logs
            $table->longText('old_details')->nullable();
            $table->longText('details')->nullable();

            $table->timestamps();
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pjp_action_trails');
    }
};
