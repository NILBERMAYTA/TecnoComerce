<x-layouts.auth title="Iniciar sesion">
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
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

        <label class="input input-bordered flex w-full items-center gap-3 border-white/15 bg-white/14 text-neutral-content placeholder:text-neutral-content/45">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-4 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect width="14" height="10" x="5" y="11" rx="2" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 11V8a4 4 0 0 1 8 0v3" />
            </svg>
            <input
                type="password"
                name="password"
                class="grow"
                placeholder="Contrasena"
                autocomplete="current-password"
                required
                data-password-input
            />
            <button type="button" class="btn btn-ghost btn-xs btn-circle text-neutral-content" data-password-toggle aria-label="Mostrar contrasena">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.46 12C3.73 7.94 7.52 5 12 5s8.27 2.94 9.54 7c-1.27 4.06-5.06 7-9.54 7s-8.27-2.94-9.54-7Z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
            </button>
        </label>

        <div class="flex items-center justify-between gap-3 text-sm">
            <label class="flex cursor-pointer items-center gap-2 text-neutral-content/68">
                <input type="checkbox" name="remember" class="checkbox checkbox-sm border-white/20" />
                <span>Recordarme</span>
            </label>
            <a href="{{ route('password.request') }}" wire:navigate class="font-semibold text-neutral-content hover:underline">Olvide mi contrasena</a>
        </div>

        <button class="btn btn-primary w-full">Ingresar</button>
    </form>

</x-layouts.auth>
