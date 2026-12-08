<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();

            // Optional: link to a scraper/user if needed
            $table->unsignedBigInteger('scraper_id')->nullable()->index();

            // Core business info
            $table->string('business_name', 200)->nullable();
            $table->string('contact_name',  150)->nullable();
            $table->string('email',         150)->nullable();
            $table->string('phone',          20)->nullable();
            $table->string('website',       255)->nullable();
            $table->string('address',       300)->nullable();
            $table->string('city',          100)->nullable();
            $table->string('category',      100)->nullable();

            // Source tracking
            $table->string('source', 100)->nullable()->default('Manual');

            // Lead pipeline status
            $table->enum('status', ['new', 'contacted', 'interested', 'converted', 'rejected'])
                  ->default('new')
                  ->index();

            // Notes / extra
            $table->text('notes')->nullable();

            $table->timestamps(); // created_at, updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
