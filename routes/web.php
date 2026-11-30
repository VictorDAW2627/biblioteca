<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*Route::get('salut', function () {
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

// Ejercicio 8.1



// Ejercicio 8.2

