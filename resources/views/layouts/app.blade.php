<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'De 21 Pilots Fanpagina')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
    <!-- Navigatie bovenaan -->
    @include('components.nav')

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <main>
        @yield('content')
    </main>
</body>
</html>
