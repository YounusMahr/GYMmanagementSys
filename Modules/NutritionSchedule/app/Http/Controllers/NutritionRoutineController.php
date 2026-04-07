<?php

namespace Modules\NutritionSchedule\app\Http\Controllers;

use App\Enums\RedirectType;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\RedirectHelperTrait;
use Illuminate\Http\Request;
use Modules\NutritionSchedule\app\Http\Requests\NutritionRoutineRequest;
use Modules\NutritionSchedule\app\Models\NutritionRoutine;

class NutritionRoutineController extends Controller {
    use RedirectHelperTrait;
    public $weekdays;
    public $trainers;
    public function __construct() {
        $this->weekdays = NutritionRoutine::WEEKDAYS;
        $this->trainers = User::where('user_type', 'trainer')->active()->get();
    }
    public function index(Request $request) {
        checkAdminHasPermissionAndThrowException('nutrition.routine.management');
        $trainers = $this->trainers;

        $search = $request->keyword;
        $trainer = $request->trainer;
        $order_by = $request->order_by;
        $per_page = $request->per_page ?? 20;

        $routines = NutritionRoutine::with('trainer:id,name')
        ->when($search, fn($q) => $q->where('name', 'like', "%$search%"))
        ->when($trainer, fn($q) => $q->where('trainer_id', $trainer))
        ->when($order_by, fn($q) => $q->orderBy('id', $request->order_by == 1 ? 'asc' : 'desc'))
        ->paginate($per_page == 'all' ? NutritionRoutine::count() : $per_page);

        return view('nutritionschedule::routine.index', compact('trainers', 'routines'));
    }
    public function create() {
        checkAdminHasPermissionAndThrowException('nutrition.routine.management');
        $weekdays = $this->weekdays;
        $trainers = $this->trainers;
        return view('nutritionschedule::routine.create', compact('weekdays', 'trainers'));
    }

    public function store(NutritionRoutineRequest $request) {
        checkAdminHasPermissionAndThrowException('nutrition.routine.management');
        NutritionRoutine::create([
            'trainer_id' => $request->trainer_id,
            'title'      => $request->title,
            'days'       => $request->days,
        ]);
        return $this->redirectWithMessage(RedirectType::CREATE->value,'admin.nutrition.routine.index');
    }

    public function edit(NutritionRoutine $routine) {
        checkAdminHasPermissionAndThrowException('nutrition.routine.management');
        $weekdays = $this->weekdays;
        $trainers = $this->trainers;
        return view('nutritionschedule::routine.edit', compact('routine', 'weekdays', 'trainers'));
    }

    // Update routine
    public function update(NutritionRoutineRequest $request, NutritionRoutine $routine) {
        checkAdminHasPermissionAndThrowException('nutrition.routine.management');

        $routine->update([
            'trainer_id' => $request->trainer_id,
            'title'      => $request->title,
            'days'       => $request->days,
        ]);

        return $this->redirectWithMessage(RedirectType::UPDATE->value,'admin.nutrition.routine.index');
    }
    public function destroy(NutritionRoutine $routine) {
        checkAdminHasPermissionAndThrowException('nutrition.routine.management');
        $routine->delete();
        return $this->redirectWithMessage(RedirectType::DELETE->value, 'admin.nutrition.routine.index');
    }
}
