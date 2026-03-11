<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Routes for the Habit Tracker application.
| We use a resource route for standard CRUD and a custom route for
| marking a habit as complete for today.
|
*/

use App\Http\Controllers\HabitController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Dashboard (Home Page)
|--------------------------------------------------------------------------
| The root URL shows the habit dashboard (list of all habits).
*/
Route::get('/', [HabitController::class, 'index'])->name('habits.index');

/*
|--------------------------------------------------------------------------
| Habit CRUD Routes
|--------------------------------------------------------------------------
| Standard resource routes for creating, editing, updating, and deleting habits.
| This generates the following routes:
|   GET    /habits/create  → HabitController@create  (show create form)
|   POST   /habits         → HabitController@store   (save new habit)
|   GET    /habits/{habit}/edit → HabitController@edit (show edit form)
|   PUT    /habits/{habit}  → HabitController@update  (save changes)
|   DELETE /habits/{habit}  → HabitController@destroy (delete habit)
*/
Route::resource('habits', HabitController::class)->except(['index', 'show']);

/*
|--------------------------------------------------------------------------
| Mark Habit as Complete
|--------------------------------------------------------------------------
| Custom route to toggle a habit's completion status for today.
| Uses POST method since it modifies data.
*/
Route::post('/habits/{habit}/complete', [HabitController::class, 'markComplete'])
    ->name('habits.complete');
