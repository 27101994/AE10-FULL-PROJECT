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
        Schema::table('users', function (Blueprint $table) {
            $table->string('shooter_id')->nullable()->unique()->after('email');
            $table->string('role')->default('shooter')->after('shooter_id'); // 'shooter', 'coach', 'admin'
            $table->json('profile_data')->nullable()->after('role'); // Stores age, address, stats, etc.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['shooter_id', 'role', 'profile_data']);
        });
    }
};
