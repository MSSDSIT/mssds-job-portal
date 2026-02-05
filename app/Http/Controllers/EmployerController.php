<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employer;
use Illuminate\Support\Facades\Hash;

class EmployerController extends Controller
{
    public function create(){
        return view('employer.register');
    }

    public function store(Request $request){

        $request->validate([
            'company_name'=>'required',
            'contact_person'=>'required',
            'email'=>'required|email|unique:employers',
            'phone'=>'required',
            'empanelment_id'=>'required',
        ]);

        $filePath = null;

        if($request->hasFile('document')){
            $filePath = $request->file('document')->store('documents','public');
        }

        Employer::create([
            'company_name'=>$request->company_name,
            'contact_person'=>$request->contact_person,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'empanelment_id'=>$request->empanelment_id,
            'document'=>$filePath,
            'password'=>Hash::make('password123')
            ]);


        return back()->with('success','Registration submitted for approval');
    }
}
