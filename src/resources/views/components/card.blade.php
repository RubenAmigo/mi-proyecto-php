
@props(['title', 'imagen', 'precio', 'consola', 'enlace'])
<div class="card">
    <img src="{{ asset($imagen)}}" alt="{{ $title }}">
    @isset($title)
        <h2>{{ $title }}</h2>
    @endisset
    <ul>
        <li>Precio: {{ $precio }}€</li>
        <li>Consola: {{ $consola }}</li>
    </ul>
        <p>{{ $slot }}</p>
        <a href="{{ $enlace }}" target="_blank">Ver más</a>
</div>

