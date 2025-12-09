<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Course;

class Enrollment extends Model
{
    protected $fillable=["id","student_id","course_id","enrolled_at"];
    public $timestamps=false;

  

}
