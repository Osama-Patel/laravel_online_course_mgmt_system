<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class TeacherController extends Controller
{
    public function showaddcourseform(){
        return View('teacher.AddCourse');

    }

     public function addcourse(Request $request){

        $validateddata=$request->validate(
            [
                'title'=>'required|min:3',
                'description'=>'required',
                'duration'=>'required'
            ]
            );

            $validateddata['teacher_id']=session('user_id');
            Course::create($validateddata);

        return redirect()->back()->with('success',"Course Added Successfully");

    }

     public function showDashboard(){
       $allCourses=Course::where('teacher_id',session('user_id'))->get();
       return View('teacher.Dashboard',compact('allCourses'));
    }

      public function showeditcourseform($id){
        $course=Course::findOrFail($id);
       return View('teacher.EditCourse',compact('course'));
    }

     public function update(Request $request,$id){
        $validateddata=$request->validate(
            [
                'title'=>'required|min:3',
                'description'=>'required|max:70',
                'duration'=>'required'

            ]);

            $course=Course::findOrFail($id);
            $course->update($validateddata);

            return redirect('teacher/dashboard')->with("success","Course Updated Successfully");

    }

    public function delete($id){
            $course=Course::findOrFail($id);
            $course->delete();
            return redirect('teacher/dashboard')->with("success","Course Deleted Successfully");

    }

    public function showEnrolledStudents($courseid)
    {
        $course=Course::with('enrolledStudents')->findOrFail($courseid);
        return view('teacher.EnrolledStudents',compact('course'));

    }





}
