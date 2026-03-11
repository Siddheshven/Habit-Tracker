<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Habit extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'description'];

    public function logs()
    {
        return $this->hasMany(HabitLog::class);
    }

    public function getStreakAttribute(): int
    {
        // Get all completed dates for this habit, sorted newest first
        $completedDates = $this->logs()
            ->orderBy('completed_date', 'desc')
            ->pluck('completed_date')
            ->map(function ($date) {
                return Carbon::parse($date)->toDateString();
            })
            ->toArray();

        // If no logs exist, streak is 0
        if (empty($completedDates)) {
            return 0;
        }

        $streak = 0;
        $checkDate = Carbon::today();

        // If today is not completed, start checking from yesterday
        if (!in_array($checkDate->toDateString(), $completedDates)) {
            $checkDate = Carbon::yesterday();
        }

        // Count consecutive days going backwards
        while (in_array($checkDate->toDateString(), $completedDates)) {
            $streak++;
            $checkDate = $checkDate->subDay();
        }

        return $streak;
    }

    /**
     * Check if this habit has been completed today.
     *
     * @return bool True if there is a log entry for today's date
     */
    public function getCompletedTodayAttribute(): bool
    {
        return $this->logs()
            ->where('completed_date', Carbon::today()->toDateString())
            ->exists();
    }
}
