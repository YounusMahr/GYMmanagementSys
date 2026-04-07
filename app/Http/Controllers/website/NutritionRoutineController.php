<?php

namespace App\Http\Controllers\website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\NutritionSchedule\app\Http\Requests\NutritionRoutineRequest;
use Modules\NutritionSchedule\app\Models\NutritionRoutine;

class NutritionRoutineController extends Controller {
    public $weekdays;
    public function __construct() {
        $this->weekdays = NutritionRoutine::WEEKDAYS;
        $this->middleware(function ($request, $next) {
            abort_if(auth()->user()?->user_type !== 'trainer', 404);
            return $next($request);
        });
    }
    public function index(Request $request) {
        $routines = NutritionRoutine::with('trainer:id,name')->latest()->paginate(10);
        return view('website.user.nutrition.routine.index', compact('routines'));
    }
    public function create() {
        $weekdays = $this->weekdays;
        return view('website.user.nutrition.routine.create', compact('weekdays'));
    }

    public function store(NutritionRoutineRequest $request) {
        NutritionRoutine::create([
            'trainer_id' => auth()->id(),
            'title'      => $request->title,
            'days'       => $request->days,
        ]);
        $notification = ['message' => __('Created Successfully'), 'alert-type' => 'success'];
        return redirect()->route('website.user.nutrition.routines.index')->with($notification);
    }

    public function edit(NutritionRoutine $routine) {
        abort_if($routine?->trainer_id !== auth()->id(), 404);
        $weekdays = $this->weekdays;
        return view('website.user.nutrition.routine.edit', compact('routine', 'weekdays'));
    }

    // Update routine
    public function update(NutritionRoutineRequest $request, NutritionRoutine $routine) {
        abort_if($routine?->trainer_id !== auth()->id(), 404);
        $routine->update([
            'title' => $request->title,
            'days'  => $request->days,
        ]);

        $notification = ['message' => __('Updated Successfully'), 'alert-type' => 'success'];
        return redirect()->route('website.user.nutrition.routines.index')->with($notification);
    }
    public function destroy(NutritionRoutine $routine) {
        abort_if($routine?->trainer_id !== auth()->id(), 404);
        $routine->delete();
        $notification = ['message' => __('Deleted successfully'), 'alert-type' => 'success'];
        return redirect()->route('website.user.nutrition.routines.index')->with($notification);
    }
}
