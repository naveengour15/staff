<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leave_trackers', function (Blueprint $table) {

            $table->decimal('carried_fwd', 8, 1)->default(0)->change();

            $table->decimal('total_entitled', 8, 1)->default(0)->change();

            $table->decimal('used', 8, 1)->default(0)->change();

            $table->decimal('pending', 8, 1)->default(0)->change();

            $table->decimal('balance', 8, 1)->default(0)->change();

        });
    }

    public function down(): void
    {
        Schema::table('leave_trackers', function (Blueprint $table) {

            $table->integer('carried_fwd')->default(0)->change();

            $table->integer('total_entitled')->default(0)->change();

            $table->integer('used')->default(0)->change();

            $table->integer('pending')->default(0)->change();

            $table->integer('balance')->default(0)->change();

        });
    }
};