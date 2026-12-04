<?php

use App\Models\Product;

$id = 1;

$product = new Product();
$product->name = 'Raton Razer';
$product->slug = 'Raton-Razer';
$product->description = null;
$product->price = '59.99';
$product->stock = 100;
$product->is_active = true;
$product->save();

$product = new Product();
$product->name = 'Pantalla Lenovo';
$product->slug = 'Pantalla-lenovo';
$product->description = "Pantalla de la marca Lenovo";
$product->price = '500';
$product->stock = 25;
$product->is_active = false;
$product->save();

$products = Product::all();

foreach ($products as $producto) {
    echo "<p>Nombre: " . $producto['name']."</p>";
    echo "<p>Slug: " . $producto['slug']."</p>";
    echo "<p>Descripción: " . $producto['description']."</p>";
    echo "<p>Precio: " . $producto['price']."</p>";
    echo "<p>Stock: " . $producto['stock']."</p>";
    echo "<p>¿Esta disponible?: " . $producto['is_active']."</p>";
}

echo "<p>El producto con id " . $id . " es:</p>";

$product = Product::find($id);
echo "<p>Nombre: " . $product['name']."</p>";
echo "<p>Slug: " . $product['slug']."</p>";
echo "<p>Descripción: " . $product['description']."</p>";
echo "<p>Precio: " . $product['price']."</p>";
echo "<p>Stock: " . $product['stock']."</p>";
echo "<p>¿Esta disponible?: " . $product['is_active']."</p>";