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
        Schema::table('product_part_approvals', function (Blueprint $table) {

            $table->text('reason_for_replacement')
                ->nullable()
                ->after('warranty');

            $table->enum('status', ['pending', 'approve', 'reject'])
                ->default('pending')
                ->after('reason_for_replacement');

            $table->text('app_rej_note')
                ->nullable()
                ->after('status');

            $table->date('date')
                ->nullable()
                ->after('app_rej_note');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_part_approvals', function (Blueprint $table) {
            $table->dropColumn([
                'reason_for_replacement',
                'status',
                'app_rej_note',
                'date',
            ]);
        });
    }
};