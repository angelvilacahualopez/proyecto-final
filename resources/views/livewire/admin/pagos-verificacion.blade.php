<div class="space-y-4">

    @if(session('ok'))
        <div class="bg-white border rounded-2xl p-4 text-sm font-semibold text-green-700">
            {{ session('ok') }}
        </div>
    @endif

    <div class="bg-white border rounded-2xl p-4">
        <label class="block text-xs font-bold text-slate-600 mb-1">Buscar</label>
        <input wire:model.live.debounce.400ms="q"class="w-full border rounded-xl px-3 py-2 text-sm">
    </div>

    <div class="grid md:grid-cols-3 gap-4">
        <div class="md:col-span-2 bg-white border rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50">
                        <tr class="text-left">
                            <th class="p-3 font-extrabold">Usuario</th>
                            <th class="p-3 font-extrabold">Documento</th>
                            <th class="p-3 font-extrabold">Monto</th>
                            <th class="p-3 font-extrabold">Estado</th>
                            <th class="p-3 font-extrabold text-right">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pagos as $p)
                            <tr class="border-t">
                                <td class="p-3">
                                    <div class="font-bold">{{ $p->user->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $p->user->email }}</div>
                                </td>

                                <td class="p-3">
                                    <div class="font-bold">{{ $p->document->nombre }}</div>
                                    <div class="text-xs text-slate-500">{{ $p->document->categoria }}</div>
                                </td>

                                <td class="p-3 font-extrabold">{{ number_format($p->amount, 2) }} Bs</td>

                                <td class="p-3">
                                    @if($p->status === 'pending')
                                        <span class="px-2 py-1 rounded-full bg-yellow-100 text-yellow-800 text-xs font-bold">Pendiente</span>
                                    @elseif($p->status === 'approved')
                                        <span class="px-2 py-1 rounded-full bg-green-100 text-green-800 text-xs font-bold">Aprobado</span>
                                    @else
                                        <span class="px-2 py-1 rounded-full bg-red-100 text-red-800 text-xs font-bold">Rechazado</span>
                                    @endif
                                </td>

                                <td class="p-3 text-right">
                                    <button wire:click="seleccionar({{ $p->id }})"
                                            class="px-3 py-2 rounded-xl border text-xs font-bold hover:bg-slate-50">
                                        Ver
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="p-4 text-slate-600" colspan="5">No hay pagos</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3">
                {{ $pagos->links() }}
            </div>
        </div>

        <div class="bg-white border rounded-2xl p-4">
            <div class="font-extrabold">Detalle</div>

            @if(!$selected)
            @else
                <div class="mt-3 text-sm">
                    <div class="font-bold">{{ $selected->user->name }}</div>
                    <div class="text-xs text-slate-500">{{ $selected->user->email }}</div>
                    <div class="mt-2 font-bold">{{ $selected->document->nombre }}</div>
                    <div class="text-xs text-slate-500">{{ $selected->document->categoria }}</div>
                    <div class="mt-2 font-extrabold">{{ number_format($selected->amount, 2) }} Bs</div>
                </div>

                <div class="mt-3">
                    <div class="text-xs text-slate-500 font-semibold mb-1">Comprobante</div>
                    @if($selected->receipt_path)
                        <img src="{{ asset('storage/'.$selected->receipt_path) }}" class="rounded-2xl border w-full">
                    @else
                    @endif
                </div>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <button wire:click="aprobar({{ $selected->id }})" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-extrabold hover:opacity-90">
                        Aprobar
                    </button>
                    <button wire:click="rechazar({{ $selected->id }})" class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-500 text-white font-bold">
                        Rechazar
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>
