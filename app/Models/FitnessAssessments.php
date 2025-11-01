<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FitnessAssessments extends Model
{
    protected $fillable = [
        'name','email','gender','date_of_birth','assessment_date','height_cm','weight_kg',
        'goals','primary_goal','why_now','timeline','days_per_week','obstacles','feelings',
        'experience_level','worked_with_trainer','exercise_duration','days_last_month',
        'activities','interests','day_in_life','nutrition_rating','sleep_rating','stress_rating',
        'priority_support','symptoms','conditions','ortho_history','medication','contraindication'
    ];

    protected $casts = [
        'goals' => 'array',
        'obstacles' => 'array',
        'feelings' => 'array',
        'activities' => 'array',
        'interests' => 'array',
        'day_in_life' => 'array',
        'symptoms' => 'array',
        'conditions' => 'array',
    ];
}
