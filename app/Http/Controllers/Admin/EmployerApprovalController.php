<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employer;

class EmployerApprovalController extends Controller
{
    public function index(){
        $employers = Employer::latest()->get();
        return view('admin.employers', compact('employers'));
    }

    public function approve($id){
        Employer::where('id',$id)->update(['status'=>'approved']);
        return back()->with('success','Employer approved');
    }

    public function reject($id){
        Employer::where('id',$id)->update(['status'=>'rejected']);
        return back()->with('success','Employer rejected');
    }
}
