<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Мой сайт')</title>
    <!-- @vite(['resources/css/app.css', 'resources/js/app.js']) -->
</head>
<body>
    @include('partials.header')

    @include('partials.errors')

    <main class="container">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>