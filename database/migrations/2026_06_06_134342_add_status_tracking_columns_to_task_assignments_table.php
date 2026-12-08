<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('task_assignments', function (Blueprint $table) {

            $table->timestamp('inprogress_date')
                ->nullable()
                ->after('department_id');

            $table->timestamp('completed_date')
                ->nullable()
                ->after('inprogress_date');

            $table->timestamp('cancelled_date')
                ->nullable()
                ->after('completed_date');

            $table->unsignedBigInteger('inprogress_updated_by')
                ->nullable()
                ->after('cancelled_date');

            $table->unsignedBigInteger('completed_updated_by')
                ->nullable()
                ->after('inprogress_updated_by');

            $table->unsignedBigInteger('cancelled_updated_by')
                ->nullable()
                ->after('completed_updated_by');
        });
    }

    public function down(): void
    {
        Schema::table('task_assignments', function (Blueprint $table) {
            $table->dropColumn([
                'inprogress_date',
                'completed_date',
                'cancelled_date',
                'inprogress_updated_by',
                'completed_updated_by',
                'cancelled_updated_by',
            ]);
        });
    }
}; 