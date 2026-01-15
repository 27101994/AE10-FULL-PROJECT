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
        Schema::create('pellet_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('weapon_name');
            $table->string('pellet_name');
            $table->string('batch_number')->nullable();
            $table->string('pellet_weight')->nullable();
            $table->string('caliber')->nullable();
            $table->string('weapon_type')->default('pistol'); // 'pistol' or 'rifle'
            $table->decimal('group_diameter', 8, 2);
            $table->json('shots_json'); // Stores shot coordinates: [{"x": 10, "y": 20}, ...]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pellet_tests');
    }
};
