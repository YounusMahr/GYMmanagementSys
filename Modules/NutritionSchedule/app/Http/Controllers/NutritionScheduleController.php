<?php

namespace Modules\NutritionSchedule\app\Http\Controllers;

use App\Models\User;
use App\Enums\RedirectType;
use Illuminate\Http\Request;
use App\Traits\RedirectHelperTrait;
use App\Http\Controllers\Controller;
use Modules\NutritionSchedule\app\Models\NutritionRoutine;
use Modules\NutritionSchedule\app\Models\NutritionSchedule;
use Modules\NutritionSchedule\app\Http\Requests\NutritionScheduleRequest;

class NutritionScheduleController extends Controller {
    use RedirectHelperTrait;
    public $members;
    public function __construct() {
        $this->members = User::where('user_type', 'member')->active()->get();
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {
        checkAdminHasPermissionAndThrowException('nutrition.schedule.management');
        $search = $request->keyword;
        $member = $request->member;
        $order_by = $request->order_by;
        $per_page = $request->per_page ?? 15;

        $schedules = NutritionSchedule::with(['routine:id,title', 'member:id,name'])
            ->when($search, function ($q) use ($search) {
                $q->whereHas('routine', function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%");
                });
            })
            ->when($member, fn($q) => $q->where('member_id', $member))
            ->when($order_by, fn($q) => $q->orderBy('id', $request->order_by == 1 ? 'asc' : 'desc'))
            ->paginate($per_page == 'all' ? NutritionSchedule::count() : $per_page);

        $members = $this->members;

        return view('nutritionschedule::index', compact('schedules', 'members'));
    }
    /**
     * Display a listing of the resource.
     */
    public function create() {
        checkAdminHasPermissionAndThrowException('nutrition.schedule.management');
        $members = $this->members;
        $routines = NutritionRoutine::get();
        return view('nutritionschedule::create', compact('members', 'routines'));
    }

    public function store(NutritionScheduleRequest $request) {
        checkAdminHasPermissionAndThrowException('nutrition.schedule.management');
        if (NutritionSchedule::where('member_id', $request->member_id)
            ->where('nutrition_routine_id', $request?->nutrition_routine_id)
            ->where('end_date', '>=', now())
            ->exists()) {
            return redirect()->back()->withInput()->withErrors(['member_id' => __('This routine is already assigned to the selected member and is still active or upcoming.')]);
        }

        NutritionSchedule::create($request->validated());
        
        return $this->redirectWithMessage(RedirectType::CREATE->value,'admin.nutrition.assign.routine.index');
    }
    public function edit(NutritionSchedule $schedule) {
        checkAdminHasPermissionAndThrowException('nutrition.schedule.management');
        $members = $this->members;
        $routines = NutritionRoutine::get();
        return view('nutritionschedule::edit', compact('schedule', 'members', 'routines'));
    }
    public function update(NutritionScheduleRequest $request, NutritionSchedule $schedule) {
        checkAdminHasPermissionAndThrowException('nutrition.schedule.management');
        if (NutritionSchedule::where('member_id', $request->member_id)
            ->where('nutrition_routine_id', $request?->nutrition_routine_id)
            ->where('end_date', '>=', now())
            ->where('id', '!=', $schedule->id)->exists()) {
            return redirect()->back()->withInput()->withErrors(['member_id' => __('This routine is already assigned to the selected member and is still active or upcoming.')]);
        }

        $schedule->update($request->validated());

        return $this->redirectWithMessage(RedirectType::UPDATE->value,'admin.nutrition.assign.routine.index');
    }
    public function destroy(NutritionSchedule $schedule) {
        checkAdminHasPermissionAndThrowException('nutrition.schedule.management');
        $schedule->delete();
        return $this->redirectWithMessage(RedirectType::DELETE->value, 'admin.nutrition.assign.routine.index');
    }
}
