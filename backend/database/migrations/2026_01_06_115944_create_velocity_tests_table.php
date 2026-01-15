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
        Schema::create('velocity_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('weapon_name');
            $table->string('pellet_name');
            $table->string('pellet_weight')->nullable();
            $table->string('caliber')->nullable();
            $table->string('batch_number')->nullable();
            $table->decimal('average_velocity', 8, 2);
            $table->text('notes')->nullable();
            $table->json('data_json'); // Stores list of velocity values: [150.5, 151.2, ...]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('velocity_tests');
    }
};
