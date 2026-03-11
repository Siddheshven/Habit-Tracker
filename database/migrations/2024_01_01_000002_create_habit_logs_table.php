<?php

/*
|--------------------------------------------------------------------------
| Migration: Create Habit Logs Table
|--------------------------------------------------------------------------
|
| This migration creates the 'habit_logs' table that records each day
| a habit is marked as completed. A unique constraint on (habit_id,
| completed_date) prevents duplicate entries for the same day.
|
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the habit_logs table with a foreign key to habits.
     */
    public function up(): void
    {
        Schema::create('habit_logs', function (Blueprint $table) {
            $table->id();                                      // Auto-incrementing primary key

            // Foreign key linking to the habits table.
            // When a habit is deleted, all its logs are also removed (cascade).
            $table->foreignId('habit_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->date('completed_date');                     // The date the habit was completed
            $table->timestamps();                               // created_at and updated_at columns

            // Prevent marking the same habit as complete twice on the same day
            $table->unique(['habit_id', 'completed_date']);
        });
    }

    /**
     * Reverse the migrations.
     * Drops the habit_logs table.
     */
    public function down(): void
    {
        Schema::dropIfExists('habit_logs');
    }
};
