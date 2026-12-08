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
        Schema::table('fsr_new_clients', function (Blueprint $table) {

            $table->unsignedBigInteger('fsr_user_id')->nullable()->after('id');

            $table->integer('fl_balance')->default(0)->after('country_name');
            $table->integer('antitheft_balance')->default(0)->after('fl_balance');
            $table->integer('apple_balance')->default(0)->after('antitheft_balance');
            $table->integer('fl_plus_balance')->default(0)->after('apple_balance');

            $table->unsignedBigInteger('channel_client_id')->nullable()->after('fl_plus_balance');
            $table->unsignedBigInteger('channel_user_id')->nullable()->after('channel_client_id');
            $table->string('channel_fullname')->nullable()->after('channel_user_id');
            $table->string('channel_role_name')->nullable()->after('channel_fullname');

            $table->integer('channel_fl_balance')->default(0)->after('channel_role_name');
            $table->integer('channel_antitheft_balance')->default(0)->after('channel_fl_balance');
            $table->integer('channel_apple_balance')->default(0)->after('channel_antitheft_balance');
            $table->integer('channel_fl_plus_balance')->default(0)->after('channel_apple_balance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fsr_new_clients', function (Blueprint $table) {
            $table->dropColumn([
                'fsr_user_id',
                'fl_balance',
                'antitheft_balance',
                'apple_balance',
                'fl_plus_balance',
                'channel_client_id',
                'channel_user_id',
                'channel_fullname',
                'channel_role_name',
                'channel_fl_balance',
                'channel_antitheft_balance',
                'channel_apple_balance',
                'channel_fl_plus_balance',
            ]);
        });
    }
};