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
        Schema::create('ticket_descriptions', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('master_category_id')
                  ->nullable();

            $table->unsignedBigInteger('ticket_category_id')
                  ->nullable();

            $table->unsignedBigInteger('ticket_subcategory_id')
                  ->nullable();


            $table->text('description')
                  ->nullable();

            $table->enum('status', ['active', 'inactive'])
                  ->default('active');

                 $table->timestamps();

            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_descriptions');
    }
};
