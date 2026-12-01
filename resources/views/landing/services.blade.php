@extends('landing.layouts.serpis_travel')
@section('titulo', 'Services')

@section('contenido')
    <h1>Servicios</h1>
    <section class="tarjetas">

    <article class="tarjeta">
        <img src="{{ asset('assets/images/orgrimmar.png') }}" alt="Orgrimmar">

        <h3>Orgrimmar</h3>

        <p>Desde 499€ 5 días</p>

        <p>Disfruta de la capital de la Horda y sus chavolas emblemáticas.</p>

        <a href="#">Saber más</a>
    </article>

    <article class="tarjeta">
        <img src="{{ asset('assets/images/entrañas.png') }}" alt="Entrañas">

        <h3>Entrañas</h3>

        <p>Desde 350€ 4 días</p>

        <p>Explora la historia milenaria y la mejor gastronomía Renegada.</p>

        <a href="#">Saber más</a>
    </article>

    <article class="tarjeta">
        <img src="{{ asset('assets/images/cima_trueno.png') }}" alt="Cima del Trueno">

        <h3>Cima del Trueno</h3>

        <p>Desde 520€ 6 días</p>

        <p>Visita la cultura Tauren y siente el famoso Gran Tótem.</p>

        <a href="#">Saber más</a>
    </article>

</section>
@endsection