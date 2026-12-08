<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_tickets', function (Blueprint $table) {
            $table->text('ticket_number')->nullable()->after('serial_no');
           
        });

        Schema::table('service_ticket_trails', function (Blueprint $table) {
            $table->text('ticket_number')->nullable()->after('serial_no');
             $table->text('action')->nullable()->after('ticket_number');
          
        });
    }

    public function down(): void
    {
        Schema::table('service_tickets', function (Blueprint $table) {
            $table->dropColumn(['ticket_number']);
        });

        Schema::table('service_ticket_trails', function (Blueprint $table) {
            $table->dropColumn(['ticket_number','action']);
        });
    }
};