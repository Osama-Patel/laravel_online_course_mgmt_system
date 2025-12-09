<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
      @if(session('role')==='Teacher')  
        <a class="navbar-brand" href="{{url('/teacher/dashboard')}}">Course Management</a>
      @endif

    @if(session('role')==='Student')  
      <a class="navbar-brand" href="{{url('/student/dashboard')}}">Course Management</a>
    @endif

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
      @if(session('role')==='Teacher')  
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{url('/teacher/dashboard')}}">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{url('/teacher/addcourse')}}">Add Course</a>
        </li>
     
      @endif

      @if(session('role')==='Student')
        <li class="nav-item">
          <a class="nav-link" href="{{url('/student/dashboard')}}">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{url('/student/courses')}}">Courses</a>
        </li>
      @endif
      </ul>
      <form action="{{url('/logout')}}" method="post">
        @csrf
        <button class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to Logout?')" type="submit">Logout</button>
      </form>
    </div>
  </div>
</nav>