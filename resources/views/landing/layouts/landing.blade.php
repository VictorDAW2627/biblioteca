<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <title>
        @yield('title')
    </title>
</head>

<body>
    <header>
        {{-- $nombre Poner datos en blade sin hacer echo | (Doble exclamacion al principio y final para escapar
        contenido NO RECOMENDABLE) --}}
        {{-- isset($name) ? $name : 'Valor por defecto' | Para comprobar el valor de una variable se usa operador
        ternario --}}
        {{-- $nombre or 'Valor por defecto' | Si se pasan datos esta es la sintaxis para comprobar que existe en Blade
        --}}
        @include('_partials.nav')
        @yield('header')
    </header>
    <main>
        @yield('content')
        {{-- <ul>
            @forelse($elementos as $elemento)
                <li>{{ $elemento }}</li>
            @empty
                <li>No hay elementos que mostrar</li>
            @endforelse
        </ul> Esta estructura recorre un array de elementos y comprueba si esta definida y si contiene elementos  --}}

        {{-- <ul>
            @forelse($elementos as $elemento)
                <li>{{ $elemento }}{{var_dump($loop)}}</li>
            @empty
                <li>No hay elementos que mostrar</li>
            @endforelse
        </ul> 
        El objeto loop de foreach y forelse nos permite ver una serie de propiedades del bucle
            • index : posición dentro del array por la que vamos.
            • count : total de elementos.
            • first y last : booleanos que determinan si es el primer o último elemento, respectivamente.
        Por ejemplo: 
        <ul>
            @forelse($elementos as $elemento)
                <li>{{ $elemento }}
                    {{$loop->last ? "Ultimo elemento" : "" }}
                </li>
            @empty
                <li>No hay elementos que mostrar</li>
            @endforelse
        </ul>--}}
    </main>
    <footer>
        <p>Pie de página &copy; 2025</p>
    </footer>
</body>

</html>