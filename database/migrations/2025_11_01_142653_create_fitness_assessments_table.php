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
        Schema::create('fitness_assessments', function (Blueprint $table) {
            $table->id();

            // Identity
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('gender')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->date('assessment_date')->nullable();
            $table->decimal('height_cm', 5, 2)->nullable();
            $table->decimal('weight_kg', 5, 2)->nullable();

            // Goals
            $table->json('goals')->nullable();
            $table->string('primary_goal')->nullable();
            $table->string('why_now')->nullable();
            $table->string('timeline')->nullable();
            $table->unsignedTinyInteger('days_per_week')->nullable();
            $table->json('obstacles')->nullable();
            $table->json('feelings')->nullable();

            // Exercise History
            $table->string('experience_level')->nullable();
            $table->enum('worked_with_trainer', ['Yes', 'No'])->nullable();
            $table->string('exercise_duration')->nullable();
            $table->string('days_last_month')->nullable();

            // Preferences & Interests
            $table->json('activities')->nullable();
            $table->json('interests')->nullable();

            // Lifestyle
            $table->json('day_in_life')->nullable();
            $table->unsignedTinyInteger('nutrition_rating')->nullable();
            $table->unsignedTinyInteger('sleep_rating')->nullable();
            $table->unsignedTinyInteger('stress_rating')->nullable();
            $table->string('priority_support')->nullable();

            // Medical & Orthopedic
            $table->json('symptoms')->nullable();
            $table->json('conditions')->nullable();
            $table->enum('ortho_history', ['Yes', 'No'])->nullable();
            $table->enum('medication', ['Yes', 'No'])->nullable();
            $table->enum('contraindication', ['Yes', 'No'])->nullable();



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fitness_assessments');
    }
};
