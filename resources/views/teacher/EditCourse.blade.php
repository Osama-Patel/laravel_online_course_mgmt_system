@extends('layouts.app')
@section('content')
    <br>
    @if(session('success'))
    <script>
        alert('{{session('success')}}')
    </script>
    @endif

    <h1 class="text-center">Edit Course</h1><br>
    <form action="{{route('course.update',$course->id)}}" method="post">
        @csrf
        @method('PUT')
    <input type="text" class="form-control" value="{{old('title',$course->title)}}" name="title" placeholder="Enter Course Title"><br>
       @error('title')
    <p style="color:red">{{$message}}</p>
    @enderror
    <br>
 
     
   <textarea name="description" class="form-control" placeholder="Enter Description here">{{old('description',$course->description)}}</textarea>
     @error('description')
    <p style="color:red">{{$message}}</p>
    @enderror
    <br>
   
    <select name="duration"  class="form-select">
        <option value="" >Select Course Duration</option>
        <option value="6 Months" {{ old('duration',$course->duration)== '6 Months' ?'selected':'' }}>6 Months</option>
        <option value="12 Months" {{ old('duration',$course->duration)== '12 Months' ?'selected':'' }}>12 Months</option>
        <option value="18 Months" {{ old('duration',$course->duration)== '18 Months' ?'selected':'' }}>18 Months</option>

    </select>
    @error('duration')
    <p style="color:red">{{$message}}</p>
    @enderror
    <br>
    
    <center><button class='btn btn-primary' type="submit">Update Course</button></center>
</form>
@endsection
<!-- </body>
</html> -->

