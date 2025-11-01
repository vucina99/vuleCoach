<?php

namespace App\Http\Controllers;

use App\Models\FitnessAssessments;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $assessments = FitnessAssessments::OrderBy("id" , "desc")->simplePaginate(20);
        return view('home' , compact("assessments"));
    }
}
