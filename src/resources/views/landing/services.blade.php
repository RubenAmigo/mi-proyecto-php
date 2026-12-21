@extends('landing.layouts.landing')
@section('title', 'Servicios - Press Start')

@section('header')
    <h1>Servicios</h1>
@endsection

@section('content')
<div class="cajas">
    <x-card 
    title="Phantom Blade 0" 
    imagen="assets/images/phantom-blade-0.png"
    precio="59,99"
    consola="PlayStation 5"
    enlace="https://www.playstation.com/es-es/games/phantom-blade-zero/"
    >
        S-GAME presenta Phantom Blade Zero, un juego hecho en 
        Unreal Engine 5 que combina narrativa «wuxia» y acción 
        frenética. Ponte en la piel de Soul, un guerrero al que 
        le quedan 66 días de vida. Enfréntate a asesinos, 
        revela conspiraciones y defiende tus valores a muerte.
    </x-card>

    <x-card 
    title="Expedition 33"
    imagen="assets/images/expedition-33.png"
    precio="49,99"
    consola="PC"
    enlace="https://store.steampowered.com/app/1903340/Clair_Obscur_Expedition_33/?l=spanish"
    >
        Guía a la expedición 33 en su viaje para destruir a la Peintresse 
        para que no pinte la muerte. Explora un mundo inspirado por la 
        Francia de la Belle Époque y combate enemigos únicos en este juego 
        de rol por turnos con mecánicas en tiempo real.
    </x-card>

    <x-card 
    title="Helldivers 2"
    imagen="assets/images/helldivers-2.png"
    precio="39,99"
    consola="PC"
    enlace="https://store.steampowered.com/app/553850/HELLDIVERS_2/"
    >
        La última línea de ataque de la galaxia. Alístate en 
        los Helldivers y únete a la lucha por la libertad en una 
        galaxia hostil en un juego de disparos en tercera persona rápido, 
        frenético y feroz.
    </x-card>
</div>
@endsection