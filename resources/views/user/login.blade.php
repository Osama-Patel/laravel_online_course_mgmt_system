<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('bootstrap-5.3.3-dist\css\bootstrap.min.css')}}">
    <script src="{{asset('bootstrap-5.3.3-dist\js\bootstrap.min.js')}}"></script>
    <title>Login</title>
</head>
<body>
    @if(session('success'))
        <script>
            alert('{{session('success')}}')
        </script>
    @endif
    @if(session('role_error'))
        <script>       
            alert('{{session('role_error')}}')
        </script>
    @endif
    <br>
    <form action="{{url('/login')}}" method="post">
        @csrf
    <h1 class="text-center">Login</h1><br>
    <input type="email" class="form-control" value="{{old('email')}}" name="email" placeholder="Enter Email">
      @error('email')
    <p style="color:red">{{$message}}</p>
    @enderror
    <br>
    
    <input type="password" class="form-control" name="password" placeholder="Enter Password">
    @error('password')
    <p style="color:red">{{$message}}</p>
    @enderror
    <br>
    <center><button class='btn btn-primary' type="submit">Login</button></center>
</form>
<br>
<center><a href="{{url('/register')}}">New User? Sign Up</a></center>

</body>
</html>