@extends('landing.layouts.landing')
@section('title', 'Servicios')
@section('header')
    <h1>Servicios</h1>
@endsection
@section('content')
    <p>Descripción de nuestros servicios.</p>
    <div class="card">
        <h2>Peón</h2>
        <img src="{{ asset('assets/images/servicios.png') }}" alt="Servicio" width="128px">
        <p>¿Mas trabajo?</p>
    </div>
@endsection