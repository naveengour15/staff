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
        Schema::create('client_contacts', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('client_id');

            $table->string('name');

            $table->string('mobile');

            $table->enum('status', ['active', 'inactive'])
                  ->default('active');

            $table->unsignedBigInteger('updated_by_id')
                  ->nullable();

            $table->unsignedBigInteger('updated_by_role')
                  ->nullable();

            $table->timestamp('created_at')
                  ->nullable();


            $table->timestamp('updated_at')
                  ->nullable()
                  ->useCurrentOnUpdate();

            $table->softDeletes();

            // Optional Foreign Key
            // $table->foreign('client_id')
            //       ->references('id')
            //       ->on('clients')
            //       ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_contacts');
    }
};
