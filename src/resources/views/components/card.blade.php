<div class="card">
    <h2>{{ $title }}</h2>
    <img src="{{ asset('assets/images/servicios.png') }}" alt="Servicio" width="128px">
    <p>{{ $content }}</p>
</div>


{{-- 
----Forma de escribirlo con X----
@props(['title'])
<div class="card">
    @isset($title)
        <h2>{{ $title }}</h2>
    @endisset
    <div>
        <p>{{ $slot }}</p>
    </div>
</div>
--}}
