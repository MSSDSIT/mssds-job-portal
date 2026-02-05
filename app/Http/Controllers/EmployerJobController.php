<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use Illuminate\Support\Facades\Session;

class EmployerJobController extends Controller
{
    public function create(){

        if(!Session::has('employer_id')){
            return redirect('/employer/login');
        }

        return view('employer.job_create');
    }

    public function store(Request $request){

        if(!Session::has('employer_id')){
            return redirect('/employer/login');
        }

        Job::create([
            'employer_id' => Session::get('employer_id'),
            'title' => $request->title,
            'sector' => $request->sector,
            'location' => $request->location,
            'salary' => $request->salary,
            'last_date' => $request->last_date,
            'description' => $request->description,
        ]);

        return redirect('/employer/jobs')->with('success','Job posted successfully');
    }

    public function index(){

        if(!Session::has('employer_id')){
            return redirect('/employer/login');
        }

        $jobs = Job::where('employer_id', Session::get('employer_id'))->get();

        return view('employer.jobs', compact('jobs'));
    }
}
