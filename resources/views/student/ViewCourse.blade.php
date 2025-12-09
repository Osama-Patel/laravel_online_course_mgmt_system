@extends('layouts.app')

@section('content')
@if(session('success'))
    <script>
        alert("{{session('success')}}")
    </script>
@endif

@if(session('error'))
    <script>
        alert("{{ session('error') }}")
    </script>
@endif
<div class="container mt-5">
    <div class="card shadow p-4">
        <h2>Course Name : {{ $course->title }}</h2>
        <h5 class="text-muted">Teacher: {{ $course->teacher->name }}</h5>
        <hr>
        <p>Description: {{ $course->description }}</p>
        <p><strong>Duration:</strong> {{ $course->duration ?? 'N/A' }}</p>

        <form action="{{ url('student/enroll') }}" method="POST">
            @csrf
            <input type="hidden" name="student_id" value="{{ session('user_id') }}">
            <input type="hidden" name="course_id" value="{{ $course->id }}">
            <button type="submit" class="btn btn-success"
                onclick="return confirm('Do you want to enroll in {{ $course->title }}?')">
                Enroll Now
            </button>
        </form>
        <br>
         <a href="{{ url('student/courses') }}">  <button type="button" class="btn btn-primary">
                Go Back
            </button></a>
    </div>
</div>
@endsection
