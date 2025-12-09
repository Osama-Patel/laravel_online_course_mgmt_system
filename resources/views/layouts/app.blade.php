<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('bootstrap-5.3.3-dist\css\bootstrap.min.css')}}">
    <script src="{{asset('bootstrap-5.3.3-dist\js\bootstrap.min.js')}}"></script>
    <title>Online Course Management</title>
</head>
<body>
    @include('partials.navbar')

  
        @yield('content')


    @include('partials.footer')
    
</body>
</html>