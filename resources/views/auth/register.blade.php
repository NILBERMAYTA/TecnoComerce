<x-layouts.auth title="Crear cuenta" heading="Registrar usuario" subheading="Crea una cuenta nueva en TecNova.">
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <label class="floating-label"><input type="text" name="name" value="{{ old('name') }}" class="input input-bordered w-full" placeholder="Nombre completo" required /><span>Nombre completo</span></label>
        <label class="floating-label"><input type="text" name="telefono" value="{{ old('telefono') }}" class="input input-bordered w-full" placeholder="Telefono" /><span>Telefono</span></label>
        <label class="floating-label"><input type="email" name="email" value="{{ old('email') }}" class="input input-bordered w-full" placeholder="correo@empresa.com" required /><span>Correo electronico</span></label>
        <label class="floating-label"><input type="password" name="password" class="input input-bordered w-full" placeholder="********" required /><span>Contrasena</span></label>
        <label class="floating-label"><input type="password" name="password_confirmation" class="input input-bordered w-full" placeholder="********" required /><span>Confirmar contrasena</span></label>
        <button class="btn btn-primary w-full">Crear cuenta</button>
    </form>
    <div class="divider my-1">o</div>
    <a href="{{ route('login') }}" wire:navigate class="btn btn-outline w-full">Ya tengo cuenta</a>
</x-layouts.auth>
