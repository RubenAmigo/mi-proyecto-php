@extends('landing.layouts.landing')
@section('title', 'Inicio - Press Start')

@section('header')
    <h1>Press Start</h1>
    <img src="{{ asset('assets/images/portada.png') }}" alt="Tienda de videojuegos Press Start" class="portada">
@endsection
@section('content')
    <p>Esta es la página de inicio.</p>
@endsection