<x-layouts.auth title="Restablecer contrasena" heading="Nueva contrasena" subheading="Define una contrasena segura para tu cuenta.">
    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <label class="floating-label"><input type="email" name="email" value="{{ old('email', $request->email) }}" class="input input-bordered w-full" placeholder="correo@empresa.com" required /><span>Correo electronico</span></label>
        <label class="floating-label"><input type="password" name="password" class="input input-bordered w-full" placeholder="********" required /><span>Nueva contrasena</span></label>
        <label class="floating-label"><input type="password" name="password_confirmation" class="input input-bordered w-full" placeholder="********" required /><span>Confirmar contrasena</span></label>
        <button class="btn btn-primary w-full">Restablecer contrasena</button>
    </form>
</x-layouts.auth>
