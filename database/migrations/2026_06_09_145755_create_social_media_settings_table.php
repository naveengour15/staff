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
        Schema::create('social_media_settings', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('tenant_id');            
            $table->string('mail_host')->nullable();
            $table->string('mail_port')->nullable();
            $table->string('mail_user_name')->nullable();
            $table->string('mail_password')->nullable();
            $table->string('mail_encription_type')->nullable();
            $table->string('mail_from_name')->nullable();
            $table->integer('mail_limit')->default(0);
            $table->enum('mail_status', ['active', 'inactive'])->default('inactive');

                 // WhatsApp Settings
            $table->text('whatsapp_api_url')->nullable();
            $table->text('whatsapp_api_key')->nullable();
            $table->string('whatsapp_bussiness_number')->nullable();
            $table->string('whatsapp_phone_id')->nullable();
            $table->integer('whatsapp_limit')->default(0);
            $table->enum('whatsapp_status', ['active', 'inactive'])->default('inactive');
                        
              // SMS Settings
            $table->integer('sms_limit')->default(0);
            $table->enum('sms_status', ['active', 'inactive'])->default('inactive');

            // Gateway Settings
            $table->integer('gateway_charges')->default(0);
            $table->enum('gateway_charges_status', ['active', 'inactive'])->default('inactive');
        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_media_settings');
    }
};
