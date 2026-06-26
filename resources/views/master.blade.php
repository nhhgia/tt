<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Quản lí thiết bị')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </head>
<body>
    @include('layout.header')
    @yield('content')
    @include('layout.footer')

    <x-toast />
    @stack('scripts')
</body>
</html>
