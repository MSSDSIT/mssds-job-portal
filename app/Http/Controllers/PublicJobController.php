<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Application;

class PublicJobController extends Controller
{
    public function index(){
        $jobs = Job::latest()->get();
        return view('jobs.index', compact('jobs'));
    }

    public function show($id){
        $job = Job::findOrFail($id);
        return view('jobs.show', compact('job'));
    }

    public function apply(Request $request, $id){

        $resumePath = null;

        if($request->hasFile('resume')){
            $resumePath = $request->file('resume')->store('resumes','public');
        }

        Application::create([
            'job_id'=>$id,
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'resume'=>$resumePath
        ]);

        return back()->with('success','Application submitted successfully');
    }
}
