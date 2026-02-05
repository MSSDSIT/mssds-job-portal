<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Support\Facades\Session;

class EmployerApplicantController extends Controller
{
    public function show($jobId)
    {
        if(!Session::has('employer_id')){
            return redirect('/employer/login');
        }

        $job = Job::where('id',$jobId)
                  ->where('employer_id', Session::get('employer_id'))
                  ->firstOrFail();

        $applications = $job->applications;

        return view('employer.applicants', compact('job','applications'));
    }
}
