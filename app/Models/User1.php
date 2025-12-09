<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Course;

class User1 extends Model
{
    protected $table="users1";
    protected $fillable=['name','email','password','role'];

    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class,'enrollments','student_id','course_id');
    }
}
