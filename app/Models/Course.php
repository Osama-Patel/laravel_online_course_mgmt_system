<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User1;

class Course extends Model
{
    protected $fillable=['teacher_id','title','description','duration'];

    public function teacher()
    {
        return $this->belongsTo(User1::class,'teacher_id');
    }

    public function enrolledStudents()
    {
        return $this->belongsToMany(User1::class,'enrollments','course_id','student_id')->withPivot('enrolled_at');
    }

}
