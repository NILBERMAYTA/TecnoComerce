<x-layouts.auth title="Doble factor" heading="Codigo de seguridad" subheading="Ingresa tu codigo de autenticacion o uno de recuperacion.">
    <form method="POST" action="{{ route('two-factor.login') }}" class="space-y-4">
        @csrf
        <label class="floating-label"><input type="text" name="code" class="input input-bordered w-full" placeholder="123456" autocomplete="one-time-code" /><span>Codigo de autenticacion</span></label>
        <div class="divider">o</div>
        <label class="floating-label"><input type="text" name="recovery_code" class="input input-bordered w-full" placeholder="Codigo de recuperacion" /><span>Codigo de recuperacion</span></label>
        <button class="btn btn-primary w-full">Validar acceso</button>
    </form>
</x-layouts.auth>
