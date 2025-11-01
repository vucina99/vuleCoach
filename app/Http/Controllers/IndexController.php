<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssessmentRequest;
use App\Http\Requests\ContactValidate;
use App\Mail\sendVuleMail;
use App\Models\FitnessAssessments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class IndexController extends Controller
{
    public function contactVule(ContactValidate $request)
    {
        Mail::to("vkeselj99@gmail.com")->send(new SendVuleMail($request->name, $request->subjcet, $request->email, $request->message));

        return  redirect()
            ->to(url()->previous() . '#contact')->with('success',  "Your message has been sent successfully.");
    }
    public function getYourPlan()
    {
        return view("getYourPlan");
    }
    public function assessment(AssessmentRequest $request)
    {
        FitnessAssessments::create([
            'name'            => $request['name'],
            'email'           => $request['email'],
            'gender'          => $request['gender'],
            'date_of_birth'   => $request['date_of_birth'],
            'assessment_date' => $request['assessment_date'],
            'height_cm'       => $request['height_cm'],
            'weight_kg'       => $request['weight_kg'],

            // Goals
            'goals'        => $request['goals'],
            'primary_goal' => $request['primary_goal'],
            'why_now'      => $request['why_now'],
            'timeline'     => $request['timeline'],
            'days_per_week'=> $request['days_per_week'],
            'obstacles'    => $request['obstacles'],
            'feelings'     => $request['feelings'],

            // Exercise
            'experience_level'  => $request['experience_level'],
            'worked_with_trainer' => $request['worked_with_trainer'],
            'exercise_duration' => $request['exercise_duration'],
            'days_last_month'   => $request['days_last_month'],

            // Preferences
            'activities'  => $request['activities'],
            'interests'   => $request['interests'],

            // Lifestyle
            'day_in_life'      => $request['day_in_life'],
            'nutrition_rating' => $request['nutrition_rating'],
            'sleep_rating'     => $request['sleep_rating'],
            'stress_rating'    => $request['stress_rating'],
            'priority_support' => $request['priority_support'],

            // Medical
            'symptoms'          => $request['symptoms'],
            'conditions'        => $request['conditions'],
            'ortho_history'     => $request['ortho_history'],
            'medication'        => $request['medication'],
            'contraindication'  => $request['contraindication'],
        ]);

        // ✅ Prazni sesiju i prikazuje uspeh
        session()->flush();
        return back()->with('success', 'Assessment successfully submitted! ✅');
    }
    public function destroy($id)
    {
        $assessment = FitnessAssessments::findOrFail($id);
        $assessment->delete();

        return redirect()->back()->with('success', "Assessment #{$id} deleted successfully.");
    }
}
