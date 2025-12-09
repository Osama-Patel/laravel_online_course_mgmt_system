<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;


//User Routes
Route::get('/',[UserController::class,'showregisterform']);

Route::get('/register',[UserController::class,'showregisterform']);
Route::post('/register',[UserController::class,'register']);

Route::get('/login',[UserController::class,'showloginform'])->name('showlogin');
Route::post('/login',[UserController::class,'login']);
Route::post('/logout',[UserController::class,'logout']);


//Teacher Routes
Route::middleware(['isTeacher'])->group(function (){
    Route::get('/teacher/addcourse',[TeacherController::class,'showaddcourseform']);
    Route::post('/teacher/addcourse',[TeacherController::class,'addcourse']);
    Route::get('/teacher/dashboard',[TeacherController::class,'showDashboard']);
    Route::get('/teacher/editcourse/{id}',[TeacherController::class,'showeditcourseform']);
    Route::put('/teacher/update/{id}',[TeacherController::class,'update'])->name('course.update');
    Route::delete('/teacher/delete/{id}',[TeacherController::class,'delete']);
    Route::get('/teacher/course/{id}',[TeacherController::class,'showEnrolledStudents']);
});

//Student Routes
Route::middleware(['isStudent'])->group(function (){
    Route::get('/student/courses',[StudentController::class,'displaycourses']);
    Route::get('/student/course/{id}', [StudentController::class, 'viewcourse'])->name('student.course.view');
    Route::post('/student/enroll',[StudentController::class,'enroll']);
    Route::get('/student/dashboard',[StudentController::class,'showenrolledcourses']);
    Route::delete('/student/unenroll/{id}',[StudentController::class,'unenroll']);
});



