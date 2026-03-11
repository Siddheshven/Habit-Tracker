<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use App\Models\HabitLog;
use Carbon\Carbon;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| HabitController
|--------------------------------------------------------------------------
|
| Handles all CRUD operations for habits and the "mark as complete" action.
| This controller manages:
|   - Listing all habits on the dashboard
|   - Creating, editing, updating, and deleting habits
|   - Toggling daily completion status (mark complete / undo)
|
*/

class HabitController extends Controller
{
    public function index()
    {
        // Fetch all habits, newest first
        $habits = Habit::orderBy('created_at', 'desc')->get();

        return view('habits.index', compact('habits'));
    }

    public function create()
    {
        return view('habits.create');
    }

    public function store(Request $request)
    {
        // Validate form input
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        // Create the habit with validated data
        Habit::create($validated);

        // Redirect to dashboard with success message
        return redirect()->route('habits.index')
            ->with('success', 'Habit created successfully! 🎉');
    }

    public function edit(Habit $habit)
    {
        return view('habits.edit', compact('habit'));
    }

    public function update(Request $request, Habit $habit)
    {
        // Validate form input
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        // Update the habit with validated data
        $habit->update($validated);

        // Redirect to dashboard with success message
        return redirect()->route('habits.index')
            ->with('success', 'Habit updated successfully! ✅');
    }

    public function destroy(Habit $habit)
    {
        $habit->delete();

        return redirect()->route('habits.index')
            ->with('success', 'Habit deleted successfully.');
    }

    public function markComplete(Habit $habit)
    {
        $today = Carbon::today()->toDateString();

        // Check if there's already a log for today
        $existingLog = $habit->logs()
            ->where('completed_date', $today)
            ->first();

        if ($existingLog) {
            // Already completed today → undo it (toggle off)
            $existingLog->delete();
            $message = 'Completion for "' . $habit->name . '" has been undone for today.';
        } else {
            // Not completed today → mark as complete (toggle on)
            $habit->logs()->create([
                'completed_date' => $today,
            ]);
            $message = '"' . $habit->name . '" marked as complete for today!';
        }

        return redirect()->route('habits.index')
            ->with('success', $message);
    }
}
