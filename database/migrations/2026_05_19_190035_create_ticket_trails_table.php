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
        Schema::create('ticket_trails', function (Blueprint $table) {

            $table->id();

        
            $table->string('register_mobile_no')
                  ->nullable();

            $table->string('calling_mobile_no')
                  ->nullable();

            $table->enum('call_category', [
                'Phone',
                'WhatsApp',
                'Video',
                'SMS',
                'Email'
            ])->nullable();

            $table->enum('status', [
                'open',
                'close'
            ])->default('open');

            $table->unsignedBigInteger('master_category_id')
                  ->nullable();

            $table->unsignedBigInteger('category_id')
                  ->nullable();

            $table->unsignedBigInteger('sub_category_id')
                  ->nullable();

            $table->text('description')
                  ->nullable();

            $table->text('remark')
                  ->nullable();

            $table->unsignedBigInteger('reassign')
                  ->nullable();

            $table->unsignedBigInteger('updated_by_id')
                  ->nullable();

            $table->unsignedBigInteger('create_by') 
                   ->nullable();

            $table->timestamp('created_at')
                  ->useCurrent();

            $table->timestamp('updated_at')
                  ->nullable()
                  ->useCurrent()
                  ->useCurrentOnUpdate();

            $table->softDeletes();

     });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_trails');
    }
};
