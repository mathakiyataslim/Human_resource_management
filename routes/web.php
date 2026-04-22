<?php

use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\DashbordController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\DesignationController;
use App\Http\Controllers\Admin\LeaveController;
use App\Http\Controllers\Admin\RolesController;
use App\Http\Controllers\authController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\Loginmiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('register',[authController::class,'register'])->name('register');
Route::post('register',[authController::class,'registersave'])->name('register.save');
Route::get('login',[authController::class,'login'])->name('login');
Route::post('login',[authController::class,'loginsave'])->name('login.save');
Route::get('logout',[authController::class,'logout'])->name('logout');

Route::get('hrms/forget/password',[authController::class,'forget_password'])->name('forgate.password');
Route::post('hrms/forget/password',[authController::class,'forget_password_save'])->name('forget.save');
// Route::get("update/password/{token}/{email}",[authController::class,'update/pass/link'])->name('update.pass.link');

Route::get('hrms/update/password/{token}/{email}',[authController::class,'update_password'])->name('update.password');
Route::post('hrms/update/password',[authController::class,'update_password_save'])->name('updatepass.save');

Route::middleware([Loginmiddleware::class])->group(function(){

Route::get('hrms/user/dashbord',[UserController::class,'dashbord'])->name('user.dashbord');
Route::get('hrms/admin/dashbord',[DashbordController::class,'index'])->name('admin.dashbord');
Route::post('hrms/account/emailsend' , [UserController::class,'sendMail'])->name('email.send');



Route::resource('hrms/user',UserController::class);
Route::resource('hrms/department',DepartmentController::class);
Route::resource('hrms/designation',DesignationController::class);
Route::resource('hrms/role',RolesController::class);

//Attendance
Route::resource('hrms/attendance',AttendanceController::class);
Route::post('attendance/clock_in',[AttendanceController::class,'Check_in'])->name('Check_in.save');
Route::post('attendance/clock_out',[AttendanceController::class,'Check_out'])->name('check_out.save');

Route::resource('hrms/leave',LeaveController::class);

});