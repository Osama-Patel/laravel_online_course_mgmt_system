<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('bootstrap-5.3.3-dist\css\bootstrap.min.css')}}">
    <script src="{{asset('bootstrap-5.3.3-dist\js\bootstrap.min.js')}}"></script>
    <title>Register</title>
</head>
<body>
 
    <br>

    <h1 class="text-center">Register</h1><br>
    <form action="{{url('/register')}}" method="post">
        @csrf
    <input type="text" class="form-control" value="{{old('name')}}" name="name" placeholder="Enter Name">
    @error('name')
    <p style="color:red">{{$message}}</p>
    @enderror
    <br>
 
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
    <center><button class='btn btn-primary' type="submit">Register</button></center>
</form>
<br>
<center><a href="{{url('/login')}}">Already Registered? Login</a></center>
</body>
</html>