@extends('landing.layouts.landing')
@section('title', 'Contacto - Press Start')
@section('header')
    <h1>Contacto</h1>
@endsection
@section('content')
    <img src="{{ asset('assets/images/mapa.png') }}" alt="Mapa de la tienda" class="mapa">
    <ul class="datos">
        <li>Telefono: <a href="tel:+34656656656">656 656 656</a></li>
        <li>Correo: <a href="mailto:correo@ejemplo.com">correo@ejemplo.com</a></li>
        <li>Dirección: C/ Morella, 14</li>
    </ul>
    @endsection