<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="tecnova">
    <head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Productos | TecNova</title>@vite(['resources/css/app.css', 'resources/js/app.js'])</head>
    <body class="bg-base-200 min-h-screen p-6"><div class="mx-auto max-w-5xl card bg-base-100 shadow-sm"><div class="card-body"><h1 class="card-title text-3xl">Modulo de productos</h1><p class="text-base-content/70">Ruta protegida por <code>permission:productos.ver</code>.</p><a href="{{ route('dashboard') }}" wire:navigate class="btn btn-primary w-fit">Volver al dashboard</a></div></div></body>
</html>
