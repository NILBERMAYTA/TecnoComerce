<x-layouts.app :title="$title" :heading="$title" :subheading="$subtitle">
    <div class="grid gap-6 xl:grid-cols-[1fr_0.8fr]">
        <section class="space-y-6">
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <div class="badge badge-primary badge-soft">{{ $badge }}</div>
                            <h2 class="card-title mt-3 text-3xl">{{ $title }}</h2>
                            <p class="text-base-content/65">{{ $subtitle }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card bg-base-100 shadow-sm">
                <div class="card-body">
                    <h3 class="card-title">Checklist de integracion</h3>
                    <ul class="steps steps-vertical">
                        <li class="step step-primary">Ruta protegida por rol o permiso</li>
                        <li class="step step-primary">Visible en sidebar solo si corresponde</li>
                        <li class="step step-primary">Topbar unificada con contexto de usuario</li>
                        <li class="step">Listo para conectar Livewire CRUD</li>
                    </ul>
                </div>
            </div>
        </section>

        <aside class="space-y-6">
            <div class="card bg-neutral text-neutral-content shadow-xl">
                <div class="card-body">
                    <h3 class="card-title">Puntos de arranque</h3>
                    <div class="space-y-3">
                        @foreach ($highlights as $item)
                            <div class="rounded-box bg-white/5 px-4 py-3">
                                {{ $item }}
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </aside>
    </div>
</x-layouts.app>
