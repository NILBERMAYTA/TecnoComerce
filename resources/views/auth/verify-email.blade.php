<x-layouts.auth title="Verificar correo" heading="Verifica tu correo" subheading="Antes de continuar, revisa tu bandeja y confirma tu cuenta.">
    <div class="space-y-4">
        <div role="alert" class="alert alert-info alert-soft text-sm"><span>Si no recibiste el correo, puedes solicitar uno nuevo.</span></div>
        <form method="POST" action="{{ route('verification.send') }}">@csrf <button class="btn btn-primary w-full">Reenviar correo de verificacion</button></form>
        <form method="POST" action="{{ route('logout') }}">@csrf <button class="btn btn-ghost w-full">Cerrar sesion</button></form>
    </div>
</x-layouts.auth>
