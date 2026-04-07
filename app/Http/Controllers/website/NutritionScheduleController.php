<?php

namespace App\Http\Controllers\website;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\NutritionSchedule\app\Http\Requests\NutritionScheduleRequest;
use Modules\NutritionSchedule\app\Models\NutritionRoutine;
use Modules\NutritionSchedule\app\Models\NutritionSchedule;

class NutritionScheduleController extends Controller {
    public function index(Request $request) {
        if (auth()->user()?->user_type == 'member') {
            $schedules = NutritionSchedule::where('member_id', auth()->id())->with(['routine:id,trainer_id,title', 'routine.trainer:id,name'])->latest()->paginate(10);
            return view('website.user.nutrition.schedule.member.index', compact('schedules'));
        }

        $schedules = NutritionSchedule::whereHas('routine', fn($q) => $q->where('trainer_id', auth()->user()->id))->with(['routine:id,title', 'member:id,name'])->latest()->paginate(10);

        return view('website.user.nutrition.schedule.index', compact('schedules'));
    }
    public function create() {
        abort_if(auth()->user()?->user_type == 'member', 404);
        $members = User::where('user_type', 'member')->active()->get();
        $routines = NutritionRoutine::where('trainer_id', auth()->user()->id)->get();
        return view('website.user.nutrition.schedule.create', compact('members', 'routines'));
    }
    public function store(NutritionScheduleRequest $request) {
        abort_if(auth()->user()?->user_type == 'member', 404);
        if (NutritionSchedule::where('member_id', $request->member_id)
            ->where('nutrition_routine_id', $request?->nutrition_routine_id)
            ->where('end_date', '>=', now())
            ->exists()) {
            return redirect()->back()->withInput()->withErrors(['member_id' => __('This routine is already assigned to the selected member and is still active or upcoming.')]);
        }

        NutritionSchedule::create($request->validated());

        $notification = ['message' => __('Created Successfully'), 'alert-type' => 'success'];
        return redirect()->route('website.user.nutrition.schedules.index')->with($notification);
    }
    public function show(Request $request, $id) {
        // abort_if(auth()->user()?->user_type == 'trainer', 404);
        $schedule = NutritionSchedule::with('routine.trainer')->findOrFail($id);

        $startDate = \Carbon\Carbon::parse($schedule->start_date);
        $endDate = \Carbon\Carbon::parse($schedule->end_date);

        // Build all weeks
        $weeks = [];
        $current = $startDate->copy();
        while ($current->lte($endDate)) {
            $weekStart = $current->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
            $weekEnd = $current->copy()->endOfWeek(\Carbon\Carbon::SUNDAY);

            $weeks[] = [
                'start' => $weekStart->greaterThan($startDate) ? $weekStart : $startDate,
                'end'   => $weekEnd->lessThan($endDate) ? $weekEnd : $endDate,
            ];

            $current->addWeek();
        }

        $totalWeeks = count($weeks);

        // Sanitize current week
        $currentWeek = (int) $request->get('week', 1);
        if ($currentWeek < 1) {
            $currentWeek = 1;
        }
        if ($currentWeek > $totalWeeks) {
            $currentWeek = $totalWeeks;
        }

        $selectedWeek = $weeks[$currentWeek - 1];

        // Collect weekdays for that week
        $weekdays = [];
        $period = new \Carbon\CarbonPeriod($selectedWeek['start'], $selectedWeek['end']);
        foreach ($period as $date) {
            $dayName = $date->format('l');
            $weekdays[] = [
                'day'   => $dayName,
                'date'  => $date->format('M d, Y'),
                'meals' => $schedule->routine->days[strtolower($dayName)] ?? [],
            ];
        }

        return view('website.user.nutrition.schedule.member.show', compact(
            'schedule',
            'weekdays',
            'currentWeek',
            'totalWeeks',
            'selectedWeek'
        ));
    }

    public function edit(NutritionSchedule $schedule) {
        abort_if(auth()->user()?->user_type == 'member', 404);
        $members = User::where('user_type', 'member')->active()->get();
        $routines = NutritionRoutine::where('trainer_id', auth()->user()->id)->get();
        return view('website.user.nutrition.schedule.edit', compact('schedule', 'members', 'routines'));
    }
    public function update(NutritionScheduleRequest $request, NutritionSchedule $schedule) {
        abort_if(auth()->user()?->user_type == 'member', 404);
        if (NutritionSchedule::where('member_id', $request->member_id)
            ->where('nutrition_routine_id', $request?->nutrition_routine_id)
            ->where('end_date', '>=', now())
            ->where('id', '!=', $schedule->id)->exists()) {
            return redirect()->back()->withInput()->withErrors(['member_id' => __('This routine is already assigned to the selected member and is still active or upcoming.')]);
        }

        $schedule->update($request->validated());

        $notification = ['message' => __('Updated Successfully'), 'alert-type' => 'success'];
        return redirect()->route('website.user.nutrition.schedules.index')->with($notification);
    }
    public function destroy(NutritionSchedule $schedule) {
        abort_if(auth()->user()?->user_type == 'member', 404);
        if ($schedule->routine->trainer_id != auth()->id()) {
            $notification = ['message' => __('Schedule not found'), 'alert-type' => 'error'];
            return redirect()->back()->with($notification);
        }
        $schedule->delete();
        $notification = ['message' => __('Deleted successfully'), 'alert-type' => 'success'];
        return redirect()->back()->with($notification);
    }
}
