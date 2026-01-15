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
        Schema::create('shots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shooting_session_id')->constrained('shooting_sessions')->onDelete('cascade');
            $table->decimal('x', 8, 2);
            $table->decimal('y', 8, 2);
            $table->decimal('score', 8, 2);
            $table->decimal('score_decimal', 8, 2);
            $table->boolean('inner_ten')->default(false);
            $table->integer('shot_order');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shots');
    }
};
