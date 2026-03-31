<div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
    <fieldset class="fieldset">
        <legend class="fieldset-legend">Codigo interno</legend>
        <input wire:model="codigo_interno" type="text" class="input input-bordered w-full" placeholder="PRD-001" />
        @error('codigo_interno') <span class="label text-error">{{ $message }}</span> @enderror
    </fieldset>

    <fieldset class="fieldset">
        <legend class="fieldset-legend">Codigo de barras</legend>
        <div class="flex gap-2">
            <input wire:model="codigo_barras" type="text" class="input input-bordered w-full" placeholder="Opcional" data-barcode-input />
            <button type="button" class="btn btn-outline shrink-0" data-barcode-scan-trigger>
                Escanear
            </button>
        </div>
        @error('codigo_barras') <span class="label text-error">{{ $message }}</span> @enderror

        <dialog class="modal" data-barcode-scanner>
            <div class="modal-box max-w-lg rounded-[1.75rem] p-0">
                <div class="border-b border-base-300/70 px-5 py-4">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-black">Escanear codigo de barras</h3>
                            <p class="mt-1 text-sm text-base-content/60">Apunta la camara al codigo y el campo se completara automaticamente.</p>
                        </div>
                        <button type="button" class="btn btn-ghost btn-sm btn-circle" data-barcode-close aria-label="Cerrar">X</button>
                    </div>
                </div>

                <div class="space-y-4 p-5">
                    <div class="relative overflow-hidden rounded-[1.5rem] bg-neutral">
                        <video class="h-72 w-full object-cover sm:h-80" autoplay playsinline muted data-barcode-video></video>
                        <div class="pointer-events-none absolute inset-0 flex items-center justify-center">
                            <div class="barcode-scanner-frame h-28 w-4/5 max-w-xs rounded-2xl"></div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-base-300/70 bg-base-200/70 px-4 py-3 text-sm text-base-content/70" data-barcode-status>
                        Preparando camara...
                    </div>

                    <div class="flex justify-end">
                        <button type="button" class="btn btn-ghost" data-barcode-close>Cerrar</button>
                    </div>
                </div>
            </div>
            <form method="dialog" class="modal-backdrop">
                <button type="submit" data-barcode-close>Cerrar</button>
            </form>
        </dialog>
    </fieldset>

    <fieldset class="fieldset md:col-span-2 xl:col-span-1">
        <legend class="fieldset-legend">Nombre</legend>
        <input wire:model="nombre" type="text" class="input input-bordered w-full" placeholder="Nombre del producto" />
        @error('nombre') <span class="label text-error">{{ $message }}</span> @enderror
    </fieldset>

    <fieldset class="fieldset md:col-span-2 xl:col-span-3">
        <legend class="fieldset-legend">Descripcion</legend>
        <textarea wire:model="descripcion" class="textarea textarea-bordered min-h-28 w-full" placeholder="Descripcion comercial o tecnica"></textarea>
        @error('descripcion') <span class="label text-error">{{ $message }}</span> @enderror
    </fieldset>

    <fieldset class="fieldset">
        <legend class="fieldset-legend">Categoria</legend>
        <select wire:model="categoria_id" class="select select-bordered w-full">
            <option value="">Selecciona una categoria</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
            @endforeach
        </select>
        @error('categoria_id') <span class="label text-error">{{ $message }}</span> @enderror
    </fieldset>

    <fieldset class="fieldset">
        <legend class="fieldset-legend">Marca</legend>
        <select wire:model="marca_id" class="select select-bordered w-full">
            <option value="">Sin marca</option>
            @foreach ($marcas as $marca)
                <option value="{{ $marca->id }}">{{ $marca->nombre }}</option>
            @endforeach
        </select>
        @error('marca_id') <span class="label text-error">{{ $message }}</span> @enderror
    </fieldset>

    <fieldset class="fieldset">
        <legend class="fieldset-legend">Color</legend>
        <input wire:model="color" type="text" class="input input-bordered w-full" placeholder="Opcional" />
        @error('color') <span class="label text-error">{{ $message }}</span> @enderror
    </fieldset>

    <fieldset class="fieldset">
        <legend class="fieldset-legend">Stock minimo</legend>
        <input wire:model="stock_minimo" type="number" min="0" class="input input-bordered w-full" />
        @error('stock_minimo') <span class="label text-error">{{ $message }}</span> @enderror
    </fieldset>

    <div class="md:col-span-2 xl:col-span-3 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
        <label class="label cursor-pointer justify-start gap-3 rounded-2xl border border-base-300 bg-base-100 px-4 py-3">
            <input wire:model="requiere_serial" type="checkbox" class="checkbox checkbox-primary" />
            <span class="font-medium">Requiere serial</span>
        </label>
        <label class="label cursor-pointer justify-start gap-3 rounded-2xl border border-base-300 bg-base-100 px-4 py-3">
            <input wire:model="requiere_imei" type="checkbox" class="checkbox checkbox-primary" />
            <span class="font-medium">Requiere IMEI</span>
        </label>
        <label class="label cursor-pointer justify-start gap-3 rounded-2xl border border-base-300 bg-base-100 px-4 py-3">
            <input wire:model="activo" type="checkbox" class="checkbox checkbox-primary" />
            <span class="font-medium">Activo</span>
        </label>
    </div>
</div>
