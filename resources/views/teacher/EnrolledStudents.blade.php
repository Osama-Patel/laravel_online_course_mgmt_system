@extends('layouts.app')

@section('content')
<br>
<h1 class="text-center">Enrolled Students for {{$course->title}} Course</h1>
<br>

@if($course->enrolledStudents->isEmpty())
    <p>No Students Enrolled in this Course yet</p>
@else
    <table class="table">
  <thead>
    <tr>
    <th scope="col">Sr. No.</th>
      <th scope="col">Student Name</th>
      <th scope="col">Email</th>
      <th scope="col">Enrolled at</th>
    </tr>
  </thead>
  <tbody>
    @foreach($course->enrolledStudents as $index=>$student)
    <tr>
      <td>{{$index+1}}</td>
      <td>{{$student->name}}</td>
      <td>{{$student->email}}</td>
      <td>{{\Carbon\Carbon::parse($student->pivot->enrolled_at)->format('d M Y h:i A')}}</td>
    </tr>
    @endforeach
  </tbody>
</table>
@endif
@endsection