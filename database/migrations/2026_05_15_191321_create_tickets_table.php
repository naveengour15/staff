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
        Schema::create('tickets', function (Blueprint $table) {

            $table->id();

           
            $table->string('register_mobile_no')
                  ->nullable();

            $table->unsignedBigInteger('reassign')
                  ->nullable();

            $table->enum('status', [
                'open',
                'close'
            ])->default('open');

            $table->timestamp('created_at')
                    ->nullable();

            $table->timestamp('updated_at')
                  ->nullable()
                
                  ->useCurrentOnUpdate();

            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
