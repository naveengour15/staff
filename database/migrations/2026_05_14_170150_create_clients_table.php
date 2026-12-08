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
    Schema::create('clients', function (Blueprint $table) {

        $table->id();

        $table->string('mobile')->nullable();
        $table->string('shop_name')->nullable();

        $table->string('full_name');

        $table->string('username')->unique();

        $table->string('password');

        $table->string('email')->nullable()->unique();

        $table->text('address')->nullable();

        $table->unsignedBigInteger('city_id')->nullable();
        $table->unsignedBigInteger('state_id')->nullable();
        $table->unsignedBigInteger('country_id')->nullable();

        $table->string('pincode')->nullable();

        $table->enum('status', ['active', 'inactive'])
              ->default('active');

        $table->unsignedBigInteger('updated_by_id')->nullable();

        $table->unsignedBigInteger('updated_by_role')->nullable();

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
        Schema::dropIfExists('clients');
    }
};
