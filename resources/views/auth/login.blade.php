<x-layouts.auth title="Iniciar sesion" heading="Iniciar sesion" subheading="Accede con tu cuenta para continuar en el panel de TecNova.">
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <label class="floating-label">
            <input type="email" name="email" value="{{ old('email') }}" class="input input-bordered w-full" placeholder="correo@empresa.com" required autofocus />
            <span>Correo electronico</span>
        </label>
        <label class="floating-label">
            <label class="input input-bordered w-full">
                <input type="password" name="password" class="grow" placeholder="********" required data-password-input />
                <button type="button" class="btn btn-ghost btn-xs btn-circle" data-password-toggle aria-label="Mostrar contrasena">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                </button>
            </label>
            <span>Contrasena</span>
        </label>
        <div class="flex items-center justify-between gap-3 text-sm">
            <label class="label cursor-pointer gap-2"><input type="checkbox" name="remember" class="checkbox checkbox-sm" /><span>Recordarme</span></label>
            <a href="{{ route('password.request') }}" wire:navigate class="link link-primary">Olvide mi contrasena</a>
        </div>
        <button class="btn btn-primary w-full">Iniciar sesion</button>
    </form>
    <div class="divider my-1">o</div>
    <a href="{{ route('register') }}" wire:navigate class="btn btn-outline w-full">Crear cuenta</a>
</x-layouts.auth>
