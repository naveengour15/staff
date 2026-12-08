<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_ticket_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ticket_id')->index();
            $table->unsignedBigInteger('sender_id');
            $table->enum('sender_type', ['super_admin', 'admin', 'staff']);
            $table->unsignedBigInteger('receiver_id');
            $table->enum('receiver_type', ['super_admin', 'admin', 'staff']);
            $table->text('message')->nullable();
            $table->string('file')->nullable();
            $table->timestamps();

            $table->foreign('ticket_id')->references('id')->on('staff_tickets')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_ticket_messages');
    }
};
