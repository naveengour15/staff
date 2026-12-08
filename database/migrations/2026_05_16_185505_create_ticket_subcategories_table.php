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
        Schema::create('ticket_subcategories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();

            $table->unsignedBigInteger('master_category_id');

            $table->unsignedBigInteger('ticket_category_id');

            $table->string('name')->unique();

            $table->text('description')->nullable();

            $table->enum('status', ['active', 'inactive'])
                ->default('active');

             $table->timestamps();
        

               $table->foreign('master_category_id')
                ->references('id')
                ->on('master_ticket_categories')
                ->onDelete('cascade');

            $table->foreign('ticket_category_id')
                ->references('id')
                ->on('ticket_categories')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_subcategories');
    }
};
