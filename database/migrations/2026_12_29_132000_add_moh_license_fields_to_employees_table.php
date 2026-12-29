<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            if (!Schema::hasColumn('employees', 'moh_license_number')) {
                $table->string('moh_license_number')->nullable()->after('eid_expiry_date');
            }
            if (!Schema::hasColumn('employees', 'moh_license_expiry_date')) {
                $table->date('moh_license_expiry_date')->nullable()->after('moh_license_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            if (Schema::hasColumn('employees', 'moh_license_expiry_date')) {
                $table->dropColumn('moh_license_expiry_date');
            }
            if (Schema::hasColumn('employees', 'moh_license_number')) {
                $table->dropColumn('moh_license_number');
            }
        });
    }
};
