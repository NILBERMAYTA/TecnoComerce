<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="tecnova">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Acceso' }} | TecNova</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-base-200">
        <x-ui.toast-notifications />

        <div class="hero min-h-screen bg-gradient-to-br from-base-200 via-base-100 to-base-300 px-4 py-10">
            <div class="hero-content w-full max-w-5xl flex-col gap-8 lg:flex-row lg:items-stretch">
                <div class="w-full max-w-xl space-y-5 text-base-content lg:pr-8">
                    <div class="badge badge-primary badge-outline">Fortify + Spatie + DaisyUI</div>
                    <h1 class="text-4xl font-black tracking-tight sm:text-5xl">TecNova listo para autenticacion, roles y permisos.</h1>
                    <p class="text-lg text-base-content/70">Acceso seguro con Fortify, interfaz con DaisyUI y autorizacion profesional con Spatie Permission.</p>
                </div>
                <div class="card w-full max-w-md border border-base-300 bg-base-100 shadow-2xl">
                    <div class="card-body gap-5">
                        <div>
                            <p class="text-sm uppercase tracking-[0.2em] text-base-content/50">TecNova</p>
                            <h2 class="card-title text-3xl">{{ $heading ?? 'Bienvenido' }}</h2>
                            @isset($subheading)
                                <p class="mt-2 text-base-content/65">{{ $subheading }}</p>
                            @endisset
                        </div>
                        @if ($errors->any())
                            <div role="alert" class="alert alert-error alert-soft text-sm"><span>{{ $errors->first() }}</span></div>
                        @endif
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
