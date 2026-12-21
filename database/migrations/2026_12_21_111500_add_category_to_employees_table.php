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
        Schema::table('employees', function (Blueprint $table) {
            if (!Schema::hasColumn('employees', 'employee_category')) {
                $table->string('employee_category', 32)
                    ->default('non_doctor')
                    ->index()
                    ->after('employee_id');
            }

            if (!Schema::hasColumn('employees', 'default_daily_hours')) {
                $table->decimal('default_daily_hours', 4, 2)
                    ->default(9.00)
                    ->after('employee_category');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            if (Schema::hasColumn('employees', 'default_daily_hours')) {
                $table->dropColumn('default_daily_hours');
            }

            if (Schema::hasColumn('employees', 'employee_category')) {
                $table->dropColumn('employee_category');
            }
        });
    }
};
