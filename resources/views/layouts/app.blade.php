<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>
</head>
<body>
    <x-navbar />

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @yield('content')

    @stack('scripts')
</body>
</html>