<?php

namespace Modules\NutritionSchedule\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NutritionScheduleRequest extends FormRequest {
    public function authorize(): bool {
        return true;
    }

    public function rules(): array {
        return [
            'member_id'            => 'required|exists:users,id',
            'nutrition_routine_id' => 'required|exists:nutrition_routines,id',
            'start_date'           => 'required|date',
            'end_date'             => 'required|date|after_or_equal:start_date',
        ];
    }

    public function messages(): array {
        return [
            'member_id.required'            => __('Member is required.'),
            'member_id.exists'              => __('The selected member is invalid.'),

            'nutrition_routine_id.required' => __('Nutrition routine is required.'),
            'nutrition_routine_id.exists'   => __('The selected nutrition routine is invalid.'),

            'start_date.required'           => __('Start date is required.'),
            'start_date.date'               => __('Start date must be a valid date.'),

            'end_date.required'             => __('End date is required.'),
            'end_date.date'                 => __('End date must be a valid date.'),
            'end_date.after_or_equal'       => __('End date must be after or equal to the start date.'),
        ];
    }
}
