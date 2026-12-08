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
        Schema::create('lead_settings', function (Blueprint $table) {
            $table->id();
            
            // OpenRouter AI
            $table->string('openrouter_api_key')->nullable();
            $table->string('openrouter_model')->nullable();
            $table->integer('leads_per_scrape')->default(20);

            // WhatsApp API
            $table->string('wa_api_type')->default('meta'); // 'meta' or '3rd_party'
            $table->string('wa_phone_number_id')->nullable();
            $table->text('wa_access_token')->nullable();
            $table->string('wa_api_url')->nullable();
            $table->string('wa_api_key')->nullable();

            // SMS Twilio
            $table->string('twilio_sid')->nullable();
            $table->string('twilio_token')->nullable();
            $table->string('twilio_from')->nullable();

            // Email SMTP
            $table->string('smtp_host')->nullable();
            $table->integer('smtp_port')->default(587);
            $table->string('smtp_user')->nullable();
            $table->string('smtp_pass')->nullable();
            $table->string('smtp_from_name')->nullable();
            $table->string('smtp_from_email')->nullable();
            $table->string('smtp_encryption')->default('tls');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_settings');
    }
};
