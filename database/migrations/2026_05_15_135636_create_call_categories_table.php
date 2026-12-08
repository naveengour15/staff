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
        Schema::create('call_categories', function (Blueprint $table) {
            $table->id();
              $table->unsignedBigInteger('tenant_id')->nullable();

             $table->string('name')->unique();

             $table->text('description')->nullable();

             $table->enum('status', ['active', 'inactive'])
                ->default('active');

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
        Schema::dropIfExists('call_categories');
    }
};
