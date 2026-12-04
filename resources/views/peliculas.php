<?php

use App\Models\pelicula;

$id = 1;

$pelicula = new pelicula();
$pelicula->title = 'Star Wars: El Imperio Contraataca';
$pelicula->year = '1980';
$pelicula->director = "George Lucas";
$pelicula->synopsis = '59.99';
$pelicula->rented = true;
$pelicula->poster = 100;
$pelicula->save();

$pelicula = new Product();
$pelicula->name = 'Pantalla Lenovo';
$pelicula->slug = 'Pantalla-lenovo';
$pelicula->description = "Pantalla de la marca Lenovo";
$pelicula->price = '500';
$pelicula->stock = 25;
$pelicula->rented = false;
$pelicula->save();