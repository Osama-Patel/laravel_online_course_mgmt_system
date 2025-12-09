@extends('layouts.app')
@section('content')
<br>
      @if(session('success'))
    <script>
        alert("{{session('success')}}")
    </script>
    @endif
    <br>
    <h1 class="text-center">Dashboard</h1>
    <br>
   <table class="table">
  <thead>
    <tr>
      <th scope="col">Id</th>
      <th scope="col">Title</th>
      <th scope="col">Description</th>
      <th scope="col">Duration</th>
      <th scope="col">Actions</th>

    </tr>
  </thead>
  <tbody>
    @foreach($allCourses as $c)
    <tr>
      <td>{{$c->id}}</td>
      <td>{{$c->title}}</td>
      <td>{{$c->description}}</td>
      <td>{{$c->duration}}</td>
      <td>
        <a href="{{url('/teacher/course',$c->id)}}" class="btn btn-primary">View Enrolled Students</a>
        <a href="{{url('/teacher/editcourse',$c->id)}}">
          <button class="btn btn-success">Edit</button>
        </a>
        <form action="{{url('/teacher/delete',$c->id)}}" method="post" style="display:inline-block">    
            @csrf
            @method('DELETE')   
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
<!-- </body>
</html> -->