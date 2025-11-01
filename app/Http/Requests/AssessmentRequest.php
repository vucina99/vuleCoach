<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssessmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {

        return [
            // Identity
            'name'            => 'required|string',
            'email'     =>         'required|email',
            'gender'            => 'required|string',
            'date_of_birth'     => 'required|date',
            'assessment_date'   => 'required|date',
            'height_cm'         => 'required|numeric|min:100|max:250',
            'weight_kg'         => 'required|numeric|min:30|max:300',

            // Goals
            'goals'             => 'required|array|min:1|max:4',
            'goals.*'           => 'string',
            'primary_goal'      => 'required|string',
            'why_now'           => 'required|string',
            'timeline'          => 'required|string',
            'days_per_week'     => 'required|integer|min:1|max:7',
            'obstacles'         => 'required|array|min:1',
            'obstacles.*'       => 'string',
            'feelings'          => 'required|array|min:1',
            'feelings.*'        => 'string',

            // Exercise History
            'experience_level'  => 'required|string',
            'worked_with_trainer' => 'required|in:Yes,No',
            'exercise_duration' => 'required|string',
            'days_last_month'   => 'required|string',

            // Preferences & Interests
            'activities'        => 'required|array|min:1',
            'activities.*'      => 'string',
            'interests'         => 'required|array|min:1',
            'interests.*'       => 'string',

            // Lifestyle
            'day_in_life'       => 'required|array|min:1',
            'day_in_life.*'     => 'string',
            'nutrition_rating'  => 'required|integer|min:1|max:10',
            'sleep_rating'      => 'required|integer|min:1|max:10',
            'stress_rating'     => 'required|integer|min:1|max:10',
            'priority_support'  => 'required|string',

            // Medical & Orthopedic
            'symptoms'          => 'required|array|min:1',
            'symptoms.*'        => 'string',
            'conditions'        => 'required|array|min:1',
            'conditions.*'      => 'string',
            'ortho_history'     => 'required|in:Yes,No',
            'medication'        => 'required|in:Yes,No',
            'contraindication'  => 'required|in:Yes,No',

            // Resting Assessments
//            'resting_hr'        => 'required|numeric|min:30|max:220',
//            'est_max_hr'        => 'required|numeric|min:50|max:220',
//            'bp_sys'            => 'required|numeric|min:70|max:250',
//            'bp_dia'            => 'required|numeric|min:40|max:150',
//            'smm'               => 'required|numeric|min:0',
//            'bfm'               => 'required|numeric|min:0',
//            'bfp'               => 'required|numeric|min:0|max:100',
//            'lbm'               => 'required|numeric|min:0',
//            'dlm'               => 'required|numeric|min:0',
//            'tbw'               => 'required|numeric|min:0',
//            'bmr'               => 'required|numeric|min:0',
//            'chest_circ'        => 'required|numeric|min:0',
//            'waist_circ'        => 'required|numeric|min:0',
//            'hip_circ'          => 'required|numeric|min:0',
//            'whr'               => 'required|numeric|min:0',
//            'sk_triceps'        => 'required|numeric|min:0',
//            'sk_abdomen'        => 'required|numeric|min:0',
//            'sk_suprailiac'     => 'required|numeric|min:0',
//            'sk_midthigh'       => 'required|numeric|min:0',
//            'sk_sum'            => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'This field is required.',
            'required_if' => 'This field is required when :other is Yes.',
            'min' => 'Value must be at least :min.',
            'max' => 'Value cannot exceed :max.',
            'array' => 'Please select at least one option.',
            'numeric' => 'This field must be a number.',
        ];
    }
}
