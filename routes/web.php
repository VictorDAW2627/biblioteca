<?php

use Illuminate\Support\Facades\Route;

/*Route::get('/', function () {
    return view('welcome');
});*/

/* Ejemplos Tema 2

Route::get('salut', function () {
    return 'Hola món!';
});

Route::get('fecha', function () {
    return date("d/m/y h:i:s");
});l

Route::get('salut/{nom}', function ($nom) {
    return "Hola, " . $nom;
});

Route::get('saludo/{nombre?}', function ($nombre = "Invitado") {
    return "Hola, " . $nombre;
});

Route::get('saludo/{nombre?}', function ($nombre = "Invitado") {
    return "Hola, " . $nombre;
})->where('nombre', "[A-Za-z]+");

Route::get('contacto', function () {
    return "Página de contacto";
})->name('ruta_contacto');

Route::get('saludo/{nombre?}/{id?}', function ($nombre = "Invitado", $id = 0) {
    return "Hola $nombre, tu código es el $id";
})->where('nombre', "[A-Za-z]+")
    ->where('id', "[0-9]+")
    ->name('saludo');

*/

/* 

Route::get('/', function () {
    return view('inicio');
});

return view('inicio')->with(['nombre' => $nombre, ...]);
return view('inicio'),['nombre' => $nombre, ...]);
return view('inicio', compact('nombre'));
Route::view('/', 'inicio', ['nombre' => 'Pepe']);

*/

Route::get('/', function () {
    $nombre = "Pepe";
    return view('inicio')->with('nombre', $nombre);
});

Route::get('listado_libros', function () {
    return "Este es el listado de libros";
});

// Ejercicio 8.1

/*

Route::get('/', function () {
    return "Esto es la pagina principal";
});

Route::get('login', function () {
    return "Esto es el login";
});

Route::get('logout', function () {
    return "Esto es el logout";
});

Route::get('catalog', function () {
    return "Aqui va el listado de películas";
});

Route::get('catalog/show/{id}', function ($id) {
    return "Estos son los detalles de la película con id $id";
})->where("id", "[0-9]+");

Route::get('catalog/create', function () {
    return "Aqui se añaden películas";
});

Route::get('catalog/edit/{id}', function ($id) {
    return "Aqui se modifica la película con id $id";
})->where("id", "[0-9]+");

*/

// Ejercicio 8.2

/*

Route::get('tabla/{numero}', function ($numero) {
    $multiplicador = 1;
    $resultado = 0;
    $tabla = "";
    while($multiplicador<=10){
        $resultado = $multiplicador*$numero;
        $tabla .= "$resultado ";
        $multiplicador++;
    }
    return $tabla;
})->where("numero", "[0-9]+");

*/