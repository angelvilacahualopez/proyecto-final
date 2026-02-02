<div class="space-y-4">

    @if (session('ok'))
        <div class="bg-white border rounded-2xl p-4 text-sm font-semibold text-green-700">
             {{ session('ok') }}
        </div>
    @endif

    <div class="bg-white border rounded-2xl p-4 flex flex-col md:flex-row gap-3 md:items-center md:justify-between">
        <div class="flex-1">
            <label class="block text-xs font-bold text-slate-600 mb-1">Buscador</label>
            <input type="text"wire:model.live.debounce.400ms="q" class="w-full border rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-200">
        </div>
        <div class="md:pt-6">
            <button wire:click="openCreate"class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:opacity-90">
                agregar</button>
        </div>
    </div>
    <div class="bg-white border rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50">
                    <tr class="text-left">
                        <th class="p-3 font-extrabold">Documento</th>
                        <th class="p-3 font-extrabold">Categoría</th>
                        <th class="p-3 font-extrabold">Precio</th>
                        <th class="p-3 font-extrabold">PDF</th>
                        <th class="p-3 font-extrabold">Vistas</th>
                        <th class="p-3 font-extrabold">Estado</th>
                        <th class="p-3 font-extrabold text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($docs as $d)
                        <tr class="border-t">
                            <td class="p-3">
                                <div class="font-extrabold">{{ $d->nombre }}</div>
                                <div class="text-xs text-slate-500">
                                    @if($d->version) v{{ $d->version }} @else (sin versión) @endif
                                </div>
                            </td>
                            <td class="p-3">{{ $d->categoria }}</td>
                            <td class="p-3 font-bold">{{ number_format($d->precio, 2) }} Bs</td>
                            <td class="p-3">
                                @if($d->pdf_path)
                                    <span class="px-2 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-semibold">PDF SI</span>
                                @else
                                    <span class="px-2 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-semibold">PDF NO</span>
                                @endif
                            </td>
                            <td class="p-3 font-bold">{{ $d->views_count }}</td>
                            <td class="p-3">
                                @if($d->activo)
                                    <span class="px-2 py-1 rounded-full bg-green-100 text-green-800 text-xs font-semibold">Activo</span>
                                @else
                                    <span class="px-2 py-1 rounded-full bg-red-100 text-red-800 text-xs font-semibold">Inactivo</span>
                                @endif
                            </td>
                            <td class="p-3">
                                <div class="flex justify-end gap-2">
                                    <button wire:click="toggleActivo({{ $d->id }})"
                                            class="px-3 py-2 rounded-xl border text-xs font-bold hover:bg-slate-50">
                                        {{ $d->activo ? 'Desactivar' : 'Activar' }}
                                    </button>

                                    <button wire:click="openEdit({{ $d->id }})"
                                            class="px-3 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold hover:opacity-90">
                                        Editar
                                    </button>

                                    <button wire:click="deleteDoc({{ $d->id }})"
                                            onclick="return confirm('¿Eliminar este documento?')"
                                            class="px-3 py-2 rounded-xl bg-red-600 text-white text-xs font-bold hover:opacity-90">
                                        Eliminar
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="p-4 text-slate-600" colspan="7"></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3">
            {{ $docs->links() }}
        </div>
    </div>
    @if($modal)
        <div class="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
            <div class="bg-white w-full max-w-2xl rounded-2xl border p-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="text-lg font-extrabold">
                            {{ $editId ? 'Editar documento' : 'Nuevo documento' }}
                        </div>
                        <div class="text-xs text-slate-500">
                            Admin puede subir PDF y activar desactivar
                        </div>
                    </div>

                    <button wire:click="closeModal" class="text-sm font-bold px-3 py-2 rounded-xl border hover:bg-slate-50">
                        Cerrar
                    </button>
                </div>

                <div class="mt-4 grid md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Nombre</label>
                        <input wire:model="nombre" class="w-full border rounded-xl px-3 py-2 text-sm"/>
                        @error('nombre') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Version</label>
                        <input wire:model="version" class="w-full border rounded-xl px-3 py-2 text-sm"/>
                        @error('version') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Categoria</label>
                        <input wire:model="categoria" class="w-full border rounded-xl px-3 py-2 text-sm"/>
                        @error('categoria') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Precio (Bs)</label>
                        <input wire:model="precio" class="w-full border rounded-xl px-3 py-2 text-sm"/>
                        @error('precio') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-600 mb-1">Descripcion</label>
                        <textarea wire:model="descripcion" rows="3" class="w-full border rounded-xl px-3 py-2 text-sm"></textarea>
                        @error('descripcion') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-600 mb-1">PDF</label>
                        <input type="file" wire:model="pdf" accept="application/pdf" class="w-full border rounded-xl px-3 py-2 text-sm"/>
                        @error('pdf') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror
                        
                    </div>
                </div>

                <div class="mt-5 flex justify-end gap-2">
                    <button wire:click="closeModal" class="px-4 py-2 rounded-xl border font-bold text-sm hover:bg-slate-50">
                        Cancelar
                    </button>

                    <button wire:click="save" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-bold text-sm hover:opacity-90">
                        Guardar
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
