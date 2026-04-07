<?php

namespace Modules\NutritionSchedule\app\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\NutritionSchedule\app\Models\NutritionSchedule;

class NutritionRoutine extends Model {
    use HasFactory;
    public const WEEKDAYS = ['saturday', 'sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
    protected $fillable = [
        'trainer_id',
        'title',
        'days',
    ];

    protected $casts = [
        'days' => 'array', // JSON automatically converted to array
    ];

    public function trainer() {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function schedules() {
        return $this->hasMany(NutritionSchedule::class, 'nutrition_routine_id');
    }

    // helper: get meals for a weekday
    public function getMealsForDay(string $dayName): array {
        $days = $this->days ?? [];
        return $days[$dayName] ?? [];
    }

}
