<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post - @yield('page-title')</title>
    @yield('style')
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>

<body>

    <h1>
        @yield('title')
    </h1>
    <div>
        @if(session()->has('status'))
        <div class="bg-green-400 text-white text-semibold">{{ session('status') }}</div>
        @endif
        @yield('content')
    </div>

</body>

</html>