<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;

class EmployerDashboardController extends Controller
{
    public function index(){

        if(!Session::has('employer_id')){
            return redirect('/employer/login');
        }

        return view('employer.dashboard');
    }
}
