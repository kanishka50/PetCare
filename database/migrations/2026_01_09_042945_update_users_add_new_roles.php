<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // For MySQL, we need to modify the enum by recreating it
        // First, change to string temporarily
        Schema::table('users', function (Blueprint $table) {
            $table->string('role_temp', 20)->default('customer')->after('address');
        });

        // Copy existing values
        DB::statement("UPDATE users SET role_temp = role");

        // Drop old column
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        // Add new enum column with expanded roles
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', [
                'customer',
                'admin',
                'staff',
                'vet',
                'pharmacy',
                'cashier'
            ])->default('customer')->after('address');
        });

        // Copy values back
        DB::statement("UPDATE users SET role = role_temp");

        // Drop temp column
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role_temp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Convert back to original enum
        Schema::table('users', function (Blueprint $table) {
            $table->string('role_temp', 20)->default('customer')->after('address');
        });

        DB::statement("UPDATE users SET role_temp = CASE WHEN role IN ('customer', 'admin', 'staff', 'vet') THEN role ELSE 'staff' END");

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['customer', 'admin', 'staff', 'vet'])->default('customer')->after('address');
        });

        DB::statement("UPDATE users SET role = role_temp");

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role_temp');
        });
    }
};
