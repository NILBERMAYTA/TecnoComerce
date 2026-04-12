<x-layouts.auth title="Recuperar contrasena" heading="Recuperar contrasena" subheading="Te enviaremos un enlace para restablecer tu acceso.">
    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <label class="floating-label"><input type="email" name="email" value="{{ old('email') }}" class="input input-bordered w-full" placeholder="correo@empresa.com" required autofocus /><span>Correo electronico</span></label>
        <button class="btn btn-primary w-full">Enviar enlace</button>
    </form>
    <a href="{{ route('login') }}" wire:navigate class="btn btn-ghost w-full">Volver al login</a>
</x-layouts.auth>
