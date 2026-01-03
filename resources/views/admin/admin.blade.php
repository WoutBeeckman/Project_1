<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Admin Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

{{-- Navigatie bovenaan pagina --}}
@include('components.nav')

<main>
    @yield('content')
</main>

</body>
</html>
