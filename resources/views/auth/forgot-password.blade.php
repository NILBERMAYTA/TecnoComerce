<x-layouts.auth title="Recuperar contrasena">
    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <label class="input input-bordered flex w-full items-center gap-3 border-white/15 bg-white/14 text-neutral-content placeholder:text-neutral-content/45">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-4 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16v12H4z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6" />
            </svg>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="grow"
                placeholder="Correo electronico"
                autocomplete="email"
                required
                autofocus
            />
        </label>

        <button class="btn btn-primary w-full">Enviar enlace</button>

        <a href="{{ route('login') }}" wire:navigate class="btn btn-ghost w-full text-neutral-content">
            Volver
        </a>
    </form>
</x-layouts.auth>
