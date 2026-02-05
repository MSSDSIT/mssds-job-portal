<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class EmployerAuthController extends Controller
{
    public function showLogin(){
        return view('employer.login');
    }

    public function login(Request $request){

        $employer = Employer::where('email',$request->email)->first();

        if(!$employer){
            return back()->with('error','Invalid credentials');
        }

        if($employer->status != 'approved'){
            return back()->with('error','Account not approved by MSSDS');
        }

        if(!Hash::check($request->password, $employer->password)){
            return back()->with('error','Wrong password');
        }

        Session::put('employer_id', $employer->id);

        return redirect('/employer/dashboard');
    }

    public function logout(){
        Session::forget('employer_id');
        return redirect('/employer/login');
    }
}
