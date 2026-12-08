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
        Schema::create('lead_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('channel')->default('whatsapp'); // whatsapp, sms, email
            $table->string('subject')->nullable(); // Email subject
            $table->text('body');
            $table->string('wa_template_name')->nullable();
            $table->string('wa_language')->default('en');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_templates');
    }
};
