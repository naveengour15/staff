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
         Schema::table('travel_claims', function (Blueprint $table) {
            $table->decimal('approved_amount', 8, 2)->nullable()->after('amount_claimed');
            $table->text('note')->nullable()->after('approved_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('travel_claims', function (Blueprint $table) {
            $table->dropColumn(['approved_amount', 'note']);
        });
    }
};
