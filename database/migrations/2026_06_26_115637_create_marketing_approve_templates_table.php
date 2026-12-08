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
        Schema::create('marketing_approve_templates', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('marketing_template_requests_id')->nullable();
            $table->string('name');
            $table->string('channel', 50)->default('email');

            $table->string('subject')->nullable();
            $table->longText('body')->nullable();

            $table->string('wa_template_name')->nullable();
            $table->string('wa_language', 20)->nullable();

            $table->json('data')->nullable();

            $table->enum('type', [
                'marketing',
                'utility',
                'authentication'
            ])->default('utility');

            $table->double('average_cost')->nullable();

            $table->timestamps();

            $table->index('tenant_id');
            $table->index('channel');
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketing_approve_templates');
    }
};
