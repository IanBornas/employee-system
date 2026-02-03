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
        // Add employee_id to employees table (nullable initially)
        Schema::table('employees', function (Blueprint $table) {
            $table->string('employee_id', 50)->nullable()->unique()->after('id');
        });

        // Add employee_id to users table
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_id', 50)->unique()->nullable()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('employee_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('employee_id');
        });
    }
};
