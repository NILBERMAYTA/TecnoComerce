@php
    $modePrefix = $mode === 'dark' ? 'dark' : 'light';
    $modeLabel = $mode === 'dark' ? 'oscuro' : 'claro';
    $activeTheme = old('theme_name', $preference->themeNameForMode($mode));
    $customEnabled = old('custom_enabled', $preference->{$modePrefix.'_custom_enabled'});
    $customTheme = old('custom_theme', $preference->{$modePrefix.'_custom_theme'} ?? []);
    $fontFamily = old('font_family', $preference->{$modePrefix.'_font_family'} ?? '');
    $previewColors = [
        '--color-primary' => 'Primario',
        '--color-secondary' => 'Secundario',
        '--color-accent' => 'Acento',
        '--color-neutral' => 'Neutral',
        '--color-success' => 'Exito',
        '--color-warning' => 'Advertencia',
        '--color-error' => 'Error',
    ];
@endphp

<x-layouts.app
    title="Configuracion"
    heading="Configuracion"
    subheading="Personaliza el tema visual de tu usuario."
>
    <form method="POST" action="{{ route('usuario.configuracion.update') }}" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="theme_mode" value="{{ $mode }}">

        @if (session('success'))
            <div role="alert" class="alert alert-success alert-soft">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <section class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_22rem]">
            <div class="card card-border bg-base-100 shadow-sm">
                <div class="card-body gap-6">
                    <div>
                        <div class="badge badge-primary badge-soft">Tema</div>
                        <h2 class="card-title mt-3 text-3xl">Tema base para modo {{ $modeLabel }}</h2>
                        <p class="mt-2 text-base-content/65">Guarda una configuracion independiente para modo claro y otra para modo oscuro.</p>
                    </div>

                    <div class="tabs tabs-box w-fit">
                        <a href="{{ route('usuario.configuracion', ['mode' => 'light']) }}" wire:navigate class="tab {{ $mode === 'light' ? 'tab-active' : '' }}">Modo claro</a>
                        <a href="{{ route('usuario.configuracion', ['mode' => 'dark']) }}" wire:navigate class="tab {{ $mode === 'dark' ? 'tab-active' : '' }}">Modo oscuro</a>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($themes as $themeName => $themeLabel)
                            <label data-theme="{{ $themeName }}" class="cursor-pointer rounded-box border border-base-300 bg-base-100 p-4 text-base-content shadow-sm transition hover:border-primary hover:bg-base-200">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="font-semibold">{{ $themeLabel }}</span>
                                    <input
                                        type="radio"
                                        name="theme_name"
                                        value="{{ $themeName }}"
                                        class="radio radio-primary theme-controller"
                                        @checked($activeTheme === $themeName)
                                    >
                                </div>
                                <div class="mt-3 grid grid-cols-4 gap-1">
                                    <span class="h-6 rounded bg-primary ring-1 ring-base-content/10"></span>
                                    <span class="h-6 rounded bg-secondary ring-1 ring-base-content/10"></span>
                                    <span class="h-6 rounded bg-accent ring-1 ring-base-content/10"></span>
                                    <span class="h-6 rounded bg-neutral ring-1 ring-base-content/10"></span>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    @error('theme_name')
                        <p class="text-sm text-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <aside class="card card-border bg-base-100 shadow-sm">
                <div class="card-body">
                    <div class="badge badge-secondary badge-soft">Vista previa</div>
                    <h2 class="card-title mt-3">Componentes</h2>
                    <div class="mt-4 space-y-4">
                        <div class="stats stats-vertical w-full bg-base-200 shadow-none">
                            <div class="stat">
                                <div class="stat-title">Ventas</div>
                                <div class="stat-value text-primary">Bs 8,420</div>
                                <div class="stat-desc">Tema aplicado</div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary w-full">Boton primario</button>
                        <div class="alert alert-info alert-soft">
                            <span>Mensaje de sistema</span>
                        </div>
                    </div>
                </div>
            </aside>
        </section>

        <section class="card card-border bg-base-100 shadow-sm">
            <div class="card-body gap-6">
                <div>
                    <div class="badge badge-primary badge-soft">Marca</div>
                    <h2 class="card-title mt-3 text-3xl">Logo de la tienda</h2>
                    <p class="mt-2 text-base-content/65">Sube el logo que se mostrara en el panel, el menu lateral y las pantallas de acceso cuando aplique.</p>
                </div>

                <div class="grid gap-5 lg:grid-cols-[18rem_minmax(0,1fr)]">
                    <div class="rounded-box border border-base-300 bg-base-200 p-5">
                        <p class="text-sm font-semibold text-base-content/55">Logo actual</p>
                        <div class="mt-4 flex aspect-video items-center justify-center rounded-box border border-base-300 bg-base-100 p-5">
                            <img src="{{ $preference->logo_url }}" alt="Logo actual" class="max-h-full max-w-full object-contain" data-logo-preview>
                        </div>
                        @if ($preference->logo_path)
                            <label class="label mt-3 cursor-pointer justify-start gap-3">
                                <input type="checkbox" name="delete_logo" value="1" class="checkbox checkbox-error checkbox-sm">
                                <span class="label-text">Volver al logo por defecto</span>
                            </label>
                        @endif
                    </div>

                    <div class="space-y-4">
                        <label class="form-control">
                            <span class="label-text font-medium">Nuevo logo</span>
                            <input type="file" name="logo" accept="image/png,image/jpeg,image/webp,image/svg+xml" class="file-input file-input-bordered mt-1 w-full" data-logo-input>
                            <span class="label-text-alt mt-2">PNG, JPG, WEBP o SVG. Maximo {{ number_format(config('media.max_uploads.logo_kb') / 1024, 0) }} MB.</span>
                        </label>
                        @error('logo')
                            <p class="text-sm text-error">{{ $message }}</p>
                        @enderror

                        <div class="alert alert-info alert-soft">
                            <span>El cambio se aplica despues de guardar la configuracion.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="card card-border bg-base-100 shadow-sm">
            <div class="card-body gap-6">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <div class="badge badge-accent badge-soft">Personalizacion</div>
                        <h2 class="card-title mt-3 text-3xl">Colores propios</h2>
                        <p class="mt-2 text-base-content/65">Activa esta opcion para sobrescribir los colores semanticos solo del modo {{ $modeLabel }}.</p>
                    </div>
                    <label class="label cursor-pointer justify-start gap-3 md:justify-end">
                        <input type="checkbox" name="custom_enabled" value="1" class="toggle toggle-primary" @checked($customEnabled)>
                        <span class="font-semibold">Usar colores personalizados</span>
                    </label>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($colorFields as $variable => $label)
                        @php($value = $customTheme[$variable] ?? '')
                        <label class="form-control">
                            <span class="label-text font-medium">{{ $label }}</span>
                            <div class="join mt-1 w-full">
                                <input
                                    type="color"
                                    value="{{ $value ?: '#3b82f6' }}"
                                    class="input join-item h-12 w-16 border-base-300 p-1"
                                    aria-label="{{ $label }}"
                                    data-color-picker
                                >
                                <input
                                    type="text"
                                    name="custom_theme[{{ $variable }}]"
                                    value="{{ $value }}"
                                    class="input input-bordered join-item min-w-0 flex-1"
                                    placeholder="#3b82f6"
                                    data-color-text
                                >
                            </div>
                        </label>
                    @endforeach
                </div>

                @error('custom_theme.*')
                    <p class="text-sm text-error">{{ $message }}</p>
                @enderror
            </div>
        </section>

        <section class="grid gap-5 lg:grid-cols-2">
            <div class="card card-border bg-base-100 shadow-sm">
                <div class="card-body">
                    <h2 class="card-title text-2xl">Fuente</h2>
                    <select name="font_family" class="select select-bordered mt-4 w-full" data-font-select>
                        @foreach ($fontOptions as $fontValue => $fontLabel)
                            <option value="{{ $fontValue }}" @selected($fontFamily === $fontValue)>
                                {{ $fontLabel }}
                            </option>
                        @endforeach
                    </select>
                    <div class="mt-4 rounded-box border border-base-300 bg-base-200 p-5" data-font-preview style="{{ $fontFamily ? 'font-family: '.$fontFamily : '' }}">
                        <p class="text-sm font-semibold text-base-content/55">Vista previa</p>
                        <p class="mt-2 text-2xl font-black tracking-tight">TecnoComerce</p>
                        <p class="mt-2 text-sm leading-6 text-base-content/70">Gestion de ventas, inventario, caja y reportes para tu tienda.</p>
                        <p class="mt-3 text-lg font-semibold text-primary">Bs 8,420.00</p>
                    </div>
                    @error('font_family')
                        <p class="mt-2 text-sm text-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="card card-border bg-base-100 shadow-sm">
                <div class="card-body gap-4">
                    <h2 class="card-title text-2xl">Bordes</h2>
                    <div class="grid gap-3 sm:grid-cols-3">
                        @foreach ([
                            'radius_selector' => 'Selectores',
                            'radius_field' => 'Campos',
                            'radius_box' => 'Cajas',
                        ] as $field => $label)
                            <label class="form-control">
                                <span class="label-text font-medium">{{ $label }}</span>
                                <select name="{{ $field }}" class="select select-bordered mt-1 w-full">
                                    <option value="">Tema base</option>
                                    @foreach ($radiusOptions as $radiusValue => $radiusLabel)
                                        <option value="{{ $radiusValue }}" @selected(old($field, $preference->{$modePrefix.'_'.$field}) === $radiusValue)>
                                            {{ $radiusLabel }}
                                        </option>
                                    @endforeach
                                </select>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <div class="sticky bottom-4 z-10 flex justify-end">
            <div class="rounded-box border border-base-300 bg-base-100/90 p-2 shadow-xl backdrop-blur">
                <button class="btn btn-primary">Guardar configuracion</button>
            </div>
        </div>
    </form>
</x-layouts.app>
