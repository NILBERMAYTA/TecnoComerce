<x-layouts.auth title="Iniciar sesion" heading="Iniciar sesion" subheading="Accede con tu cuenta para continuar en el panel de TecNova.">
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <label class="floating-label">
            <input type="email" name="email" value="{{ old('email') }}" class="input input-bordered w-full" placeholder="correo@empresa.com" required autofocus />
            <span>Correo electronico</span>
        </label>
        <label class="floating-label">
            <input type="password" name="password" class="input input-bordered w-full" placeholder="********" required />
            <span>Contrasena</span>
        </label>
        <div class="flex items-center justify-between gap-3 text-sm">
            <label class="label cursor-pointer gap-2"><input type="checkbox" name="remember" class="checkbox checkbox-sm" /><span>Recordarme</span></label>
            <a href="{{ route('password.request') }}" class="link link-primary">Olvide mi contrasena</a>
        </div>
        <button class="btn btn-primary w-full">Iniciar sesion</button>
    </form>
    <div class="divider my-1">o</div>
    <a href="{{ route('register') }}" class="btn btn-outline w-full">Crear cuenta</a>
</x-layouts.auth>
