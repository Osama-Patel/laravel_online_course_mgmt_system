@extends('layouts.app')
@section('content')
<br>
<h1 class="text-center">Courses</h1>
<br>
<div class="row">
@if(session('success'))
    <script>
        alert("{{session('success')}}")
    </script>
@endif
@if(session('error'))
    <script>
        alert("{{session('error')}}")
    </script>
@endif
@foreach($courses as $course)
 <div class="col-md-3 mb-3">
    <x-course-card
        :title="$course->title"
        :teachername="$course->teacher->name"
        :description="$course->description"
    >

 <a href="{{ route('student.course.view', $course->id) }}" class="btn btn-info mb-2">
    View Course
</a>

    </x-course-card>
</div>
@endforeach
  
  </div>
@endsection
