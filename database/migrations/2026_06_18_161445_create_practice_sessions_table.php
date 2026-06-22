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
        Schema::create('practice_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('certification_id')->constrained()->cascadeOnDelete();
            $table->enum('mode', ['practice', 'exam'])->default('practice');
            $table->integer('question_count');
            $table->integer('duration_minutes')->nullable();
            $table->boolean('show_answers_immediately')->default(false);
            $table->json('domains')->nullable();
            $table->enum('status', ['active', 'finished'])->default('active');
            $table->integer('score')->nullable();
            $table->json('domain_breakdown')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('practice_sessions');
    }
};
