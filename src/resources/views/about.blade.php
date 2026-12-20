<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title> Página de Acerca de</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 text-gray-900 antialiased">
    <main class="mx-auto max-w-3xl px-4 py-12">
        <section class="flex flex-col items-center text-center gap-6">
            <img src="https://picsum.photos/300/350" alt="Imagen de about"
                class="w-40 h-40 object-cover rounded-lg shadow" />

            <h1 class="text-3xl md:text-4xl font-semibold">Sobre este proyecto</h1>

            <p class="max-w-prose border rounded-lg shadow-sm p-4 bg-white">
                Integración básica de utilidades Tailwind directamente en Blade para mejorar el aspecto sin escribir CSS
                tradicional.
            </p>
        </section>
    </main>

    <footer class="mt-12 border-t">
        <div class="mx-auto max-w-3xl px-4 py-6 text-sm text-gray-500">
            &copy; {{ date('Y') }} {{ config('app.name', 'Demo') }}
        </div>
    </footer>
</body>

</html>