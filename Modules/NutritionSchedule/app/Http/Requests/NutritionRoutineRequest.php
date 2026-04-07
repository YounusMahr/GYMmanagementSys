<?php

namespace Modules\NutritionSchedule\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\NutritionSchedule\app\Models\NutritionRoutine;

class NutritionRoutineRequest extends FormRequest {

    protected $weekdays = NutritionRoutine::WEEKDAYS;

    public function authorize(): bool {
        return true;
    }

    public function rules(): array {
        $rules = [
            'title'      => 'required|string',
            'days'       => 'required|array|size:7',
        ];
        if($this->route()->getName() == 'admin.nutrition.routine.store' || $this->route()->getName() == 'admin.nutrition.routine.update'){
            $rules['trainer_id'] = 'required|exists:users,id';
        }

        // Add rules for each day's meals
        foreach ($this->weekdays as $day) {
            $rules["days.$day.breakfast"] = 'nullable|string';
            $rules["days.$day.lunch"] = 'nullable|string';
            $rules["days.$day.dinner"] = 'nullable|string';
            $rules["days.$day.snack"] = 'nullable|string';
        }

        return $rules;
    }

    public function messages(): array {
        $messages = [
            'trainer_id.required' => __('Trainer is required.'),
            'trainer_id.exists'   => __('The selected trainer is invalid.'),
            'title.required'      => __('Routine title is required.'),
            'days.required'       => __('Days are required.'),
            'days.array'          => __('Days must be an array.'),
            'days.size'           => __('Days must include all 7 weekdays.'),
        ];

        // Optional: custom messages for each meal field
        foreach ($this->weekdays as $day) {
            $messages["days.$day.breakfast.string"] = __("Breakfast must be a string.");
            $messages["days.$day.lunch.string"] = __("Lunch must be a string.");
            $messages["days.$day.dinner.string"] = __("Dinner must be a string.");
            $messages["days.$day.snack.string"] = __("Snack must be a string.");
        }

        return $messages;
    }
}
