<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\Admin\EmployerApprovalController;
use App\Http\Controllers\EmployerAuthController;
use App\Http\Controllers\EmployerDashboardController;
use App\Http\Controllers\EmployerJobController;
use App\Http\Controllers\PublicJobController;
use App\Http\Controllers\EmployerApplicantController;

Route::get('/employer/job/{id}/applicants',[EmployerApplicantController::class,'show']);


Route::get('/jobs',[PublicJobController::class,'index']);
Route::get('/job/{id}',[PublicJobController::class,'show']);
Route::post('/job/apply/{id}',[PublicJobController::class,'apply']);


Route::get('/employer/job/create',[EmployerJobController::class,'create']);
Route::post('/employer/job/store',[EmployerJobController::class,'store']);
Route::get('/employer/jobs',[EmployerJobController::class,'index']);

Route::get('/employer/dashboard',[EmployerDashboardController::class,'index']);

Route::get('/employer/login',[EmployerAuthController::class,'showLogin']);
Route::post('/employer/login',[EmployerAuthController::class,'login']);
Route::get('/employer/logout',[EmployerAuthController::class,'logout']);


Route::get('/admin/employers', [EmployerApprovalController::class, 'index']);
Route::get('/admin/employer/approve/{id}', [EmployerApprovalController::class, 'approve']);
Route::get('/admin/employer/reject/{id}', [EmployerApprovalController::class, 'reject']);

Route::get('/employer/register', [EmployerController::class, 'create']);
Route::post('/employer/register', [EmployerController::class, 'store']);

Route::get('/', function () {
    return view('welcome');
});
