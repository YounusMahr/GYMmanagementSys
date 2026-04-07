<?php

namespace Modules\NutritionSchedule\app\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class NutritionSchedule extends Model {
    protected $fillable = ['nutrition_routine_id', 'member_id', 'start_date', 'end_date'];

    public function routine() {
        return $this->belongsTo(NutritionRoutine::class, 'nutrition_routine_id');
    }

    public function member() {
        return $this->belongsTo(User::class, 'member_id');
    }

    // get meals for a specific date
    public function getMealsForDate($date) {
        $days = $this->routine->days;
        $start = \Carbon\Carbon::parse($this->start_date);
        $diff = \Carbon\Carbon::parse($date)->diffInDays($start);
        $dayIndex = $diff % 7; // repeat every 7 days
        return $days[$dayIndex] ?? [];
    }
}
