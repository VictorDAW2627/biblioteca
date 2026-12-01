@extends('landing.layouts.serpis_travel')
@section('titulo', 'Contact')
@section('contenido')
    <div class="contenedor"><img id="portada" src="{{ asset('assets/images/mapa.png') }}" alt="Portada"></div>
    <div>
        <a href="tel:123 45 67 89">Nº Telefono</a>
        <a href="mailto:orgrimmar@durotar.ka">Nuestro correo</a>
        <p>Dirección: Durotar, Orgrimmar, C/ Valle de la Fuerza, Nº4</p>
    </div>
@endsection