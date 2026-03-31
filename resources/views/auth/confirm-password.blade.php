<x-layouts.auth title="Confirmar contrasena" heading="Confirmar contrasena" subheading="Por seguridad, confirma tu contrasena antes de continuar.">
    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf
        <label class="floating-label"><input type="password" name="password" class="input input-bordered w-full" placeholder="********" required autofocus /><span>Contrasena actual</span></label>
        <button class="btn btn-primary w-full">Confirmar</button>
    </form>
</x-layouts.auth>
