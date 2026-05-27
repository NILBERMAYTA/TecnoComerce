@php
    $authLogoUrl = auth()->user()?->themePreference?->logo_url ?? asset('logo.png');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="tecnova">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <title>{{ $title ?? 'Acceso' }} | TecnoComerce</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-black text-white">
        <x-ui.toast-notifications />

        <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-8">
            <img
                src="{{ $authLogoUrl }}"
                alt=""
                aria-hidden="true"
                class="pointer-events-none absolute left-1/2 top-1/2 w-[min(110vw,56rem)] -translate-x-1/2 -translate-y-1/2 select-none opacity-40 blur-xl"
            >
            <div class="absolute inset-0 bg-black/52"></div>

            <div class="card relative w-full max-w-sm border-0 bg-transparent text-white shadow-none">
                <div class="card-body gap-5 p-6 sm:p-8">
                    <img
                        src="{{ $authLogoUrl }}"
                        alt="TecnoComerce"
                        class="mx-auto mb-0 size-96 rounded-box object-contain drop-shadow-2xl"
                    >

                    @if (session('status'))
                        <div role="alert" class="alert alert-success alert-soft text-sm">
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="alert alert-error alert-soft text-sm">
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </div>
        </main>
    </body>
</html>
