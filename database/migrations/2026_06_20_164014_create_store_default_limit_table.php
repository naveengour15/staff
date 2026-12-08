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
        Schema::create('store_default_limit', function (Blueprint $table) {
            $table->id();
            $table->integer('mail_limit')->default(0);
            $table->integer('whatsapp_limit')->default(0);                        
            $table->integer('sms_limit')->default(0);                       
            $table->integer('payment_gateway_charge')->default(0);
                        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_default_limit');
    }
};
