<html>

<head>
    <title>Inicio</title>
</head>

<body>
    <h1>Página de inicio</h1>
    <p>Bienvenido/a {{ $nombre }}</p>
    <p><a href="{{ route('listado_libros') }}">Listado de libros</a></p>
</body>

</html>