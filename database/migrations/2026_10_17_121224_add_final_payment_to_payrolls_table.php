
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->decimal('final_payment', 10, 2)
                ->default(0.00)
                ->after('net_salary');

            $table->enum('is_final', ['0', '1'])
                ->default('0')
                ->comment('0 = No, 1 = Yes')
                ->after('final_payment');
        });
    }

    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropColumn([
                'is_final',
                'final_payment',
            ]);
        });
    }
};
