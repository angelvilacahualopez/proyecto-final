<div class="space-y-4">
  

    <div class="bg-white border rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50">
                <tr class="text-left">
                    <th class="p-3 font-extrabold">Documento</th>
                    <th class="p-3 font-extrabold">Estado</th>
                    <th class="p-3 font-extrabold text-right">Accion</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $a)
                    <tr class="border-t">
                        <td class="p-3">
                            <div class="font-extrabold">{{ $a->document->nombre }}</div>
                            <div class="text-xs text-slate-500">{{ $a->document->categoria }}</div>
                        </td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded-full bg-green-100 text-green-800 text-xs font-bold">
                                Activo
                            </span>
                        </td>
                        <td class="p-3 text-right">
                            <a href="{{ route('documento.ver', $a->document->id) }}"
                               class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-extrabold hover:opacity-90">
                                Ver documento
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="p-4 text-slate-600" colspan="3">No tienes documentos comprados</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-3">
            {{ $items->links() }}
        </div>
    </div>
</div>
