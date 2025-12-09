<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User1;

class StudentController extends Controller
{
    public function displaycourses(){
        $courses=Course::all();

        return View("student.DisplayCourses",compact("courses"));
    }

    public function viewcourse($id)
{
    $course = Course::with('teacher')->findOrFail($id);
    return view('student.ViewCourse', compact('course'));
}


    public function enroll(Request $request){
        $validateddata=$request->validate([
            'student_id'=>"required|exists:users1,id",
            'course_id'=>"required|exists:courses,id",
        ]);

        $alreadyenrolled=Enrollment::where('student_id',$request->student_id)->where('course_id',$request->course_id)->exists();
        if($alreadyenrolled){
            return redirect()->back()->with('error',"You are already enrolled in this course");
        }

        Enrollment::Create($validateddata);

        return redirect()->back()->with('success',"Enrolled Successfully");
    }

      public function showenrolledCourses(){
        $studentid=session('user_id');
        $student=User1::find($studentid);
        $enrolledcourses=$student->enrolledCourses()->with('teacher')->get();

        return View("student.EnrolledCourses",compact("enrolledcourses"));
    }

      public function unenroll($courseId){
      
            $studentId = session('user_id');
            $student = User1::find($studentId);

          // Remove student-course link from pivot table
            $student->enrolledCourses()->detach($courseId);
            return redirect()->back()->with("success","Unenrolled Successfully");

    }
}
