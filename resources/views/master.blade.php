<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    </head>
<body>
    @include('layout.header')
    @yield('content')
    @include('layout.footer') 
    
</body>
</html>
