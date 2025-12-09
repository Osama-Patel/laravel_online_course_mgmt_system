@extends("layouts.app")
@section('content')
<br>
<h1 class="text-center">Enrolled Courses</h1>
   <br>
   @if(session('success'))
      <script>
        alert("{{session('success')}}")
      </script>
   @endif
   @if($enrolledcourses->isEmpty())
      <p>You have not enrolled in any courses yet</p>
   @else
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
    @foreach($enrolledcourses as $c)
    <tr>
      <td>{{$c->id}}</td>
      <td>{{$c->title}}</td>
      <td>{{$c->description}}</td>
      <td>{{$c->duration}}</td>

      <td>
        <form action="{{url('/student/unenroll',$c->id)}}" method="post">    
            @csrf
            @method('DELETE')   
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure want to unenroll from {{$c->title}} Course?')">Unenroll</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endif
@endsection