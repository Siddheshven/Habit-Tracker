<?php

/*
|--------------------------------------------------------------------------
| Migration: Create Habits Table
|--------------------------------------------------------------------------
|
| This migration creates the 'habits' table to store user-defined habits.
| Each habit has a name and an optional description.
|
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the habits table with name and description columns.
     */
    public function up(): void
    {
        Schema::create('habits', function (Blueprint $table) {
            $table->id();                              // Auto-incrementing primary key
            $table->string('name');                     // Habit name (e.g., "Exercise", "Read")
            $table->text('description')->nullable();    // Optional description of the habit
            $table->timestamps();                       // created_at and updated_at columns
        });
    }

    /**
     * Reverse the migrations.
     * Drops the habits table.
     */
    public function down(): void
    {
        Schema::dropIfExists('habits');
    }
};
