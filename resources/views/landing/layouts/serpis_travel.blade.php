<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>
        @yield('titulo')
    </title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>
    @include("_partials.navbar")
    <main>
        @yield('contenido')      
    </main>   
    @include("_partials.pie")
</body>

</html>