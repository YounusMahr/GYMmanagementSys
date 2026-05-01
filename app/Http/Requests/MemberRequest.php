<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class MemberRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $threeYearsAgo = Carbon::now()->subDays(356 * 3)->toDateString();

        return [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $this->user_id,
            'phone' => 'required',
            'address' => 'nullable',
            'locker_no' => 'nullable|unique:members,locker_no,' . $this->id,
            'gender' => 'required|in:male,female,other',
            'dob' => ['nullable', 'date', 'before_or_equal:' . $threeYearsAgo],
            'age' => 'required|integer|min:1|max:150',
            'location' => 'required|string|max:255',
            'marital_status' => 'required|in:single,married,divorced,widowed',
            'profession' => 'required|string|max:255',
            'purpose' => 'required|in:weight_gain,weight_loss,muscle_gain,general_fitness,other',
            'other_purpose' => 'required_if:purpose,other|nullable|string|max:255',
            'height' => 'required|numeric',
            'weight' => 'required|numeric',
            'chest' => 'nullable|numeric',
            'waist' => 'nullable|numeric',
            'thigh' => 'nullable|numeric',
            'total_amount' => 'nullable|numeric',
            'plan_id' => 'nullable|numeric',
            'registration_fee' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'is_pt' => 'nullable|boolean',
            'trainer_id' => 'nullable|required_if:is_pt,1',
            'pt_fee' => 'nullable|required_if:is_pt,1|numeric|min:0',
            'locker_fee' => 'nullable|numeric|min:0',
            'trial_start_date' => 'nullable|date|after_or_equal:today',
            'trial_end_date' => 'nullable|date|after_or_equal:trial_start_date',
            'referred_by' => 'nullable|string',
            'blood_group' => 'nullable',
            'emergency_contact' => 'nullable|string',
            'emergency_phone' => 'nullable',
            'emergency_relation' => 'nullable|string',
            'profile_image' => 'nullable',
            'status' => 'required|in:0,1',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */

    public function messages(): array
    {
        return [
            'first_name.required' => __('The first name field is required.'),
            'last_name.required' => __('The last name field is required.'),
            'email.required' => __('The email field is required.'),
            'email.email' => __('Please enter a valid email address.'),
            'email.unique' => __('The email address is already in use.'),
            'phone.required' => __('The phone number field is required.'),
            'locker_no.unique' => __('The locker number is already assigned to another member.'),
            'gender.required' => __('Please select a gender.'),
            'gender.in' => __('Invalid gender selected.'),
            'dob.required' => __('The date of birth field is required.'),
            'dob.date' => __('Please enter a valid date of birth.'),
            'age.required' => __('The age field is required.'),
            'age.integer' => __('Age must be a valid number.'),
            'age.min' => __('Age must be at least 1.'),
            'age.max' => __('Age must not exceed 150.'),
            'location.required' => __('The location field is required.'),
            'marital_status.required' => __('The marital status field is required.'),
            'marital_status.in' => __('Invalid marital status selected.'),
            'profession.required' => __('The profession field is required.'),
            'purpose.required' => __('The purpose field is required.'),
            'purpose.in' => __('Invalid purpose selected.'),
            'height.required' => __('The height field is required.'),
            'height.numeric' => __('Height must be a numeric value.'),
            'weight.required' => __('The weight field is required.'),
            'weight.numeric' => __('Weight must be a numeric value.'),
            'chest.numeric' => __('Chest measurement must be a numeric value.'),
            'waist.numeric' => __('Waist measurement must be a numeric value.'),
            'thigh.numeric' => __('Thigh measurement must be a numeric value.'),
            'status.required' => __('The status field is required.'),
            'status.in' => __('Locker status should be Active or Inactive'),
            'referred_by.required' => 'The referred by field is required.',
        ];
    }
}
