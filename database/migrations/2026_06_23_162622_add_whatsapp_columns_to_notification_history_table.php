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
        Schema::table('notification_history', function (Blueprint $table) {
           $table->enum('whatsapp_type', ['marketing', 'utility', 'authentication'])
          ->default('utility')
          ->after('type');

         $table->double('average_cost', 10, 2)->nullable()->after('whatsapp_type');

         $table->unsignedBigInteger('template_id')->nullable()->after('notification_type_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notification_history', function (Blueprint $table) {
             $table->dropColumn(['whatsapp_type','average_cost','template_id']);
        });
    }
};
