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
            $table->string('position', 100)->nullable()->after('password');
            $table->string('department', 100)->nullable()->after('position');
            $table->string('status', 20)->default('active')->after('department');
            $table->date('hire_date')->nullable()->after('status');
            $table->uuid('user_id')->nullable()->after('hire_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['position', 'department', 'status', 'hire_date', 'user_id']);
        });
    }
};
