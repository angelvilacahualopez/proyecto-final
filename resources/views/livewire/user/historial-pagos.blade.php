<div class="space-y-4">
   

    <div class="bg-white border rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50">
                <tr class="text-left">
                    <th class="p-3 font-extrabold">Documento</th>
                    <th class="p-3 font-extrabold">Monto</th>
                    <th class="p-3 font-extrabold">Estado</th>
                    <th class="p-3 font-extrabold">Fecha</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pagos as $p)
                    <tr class="border-t">
                        <td class="p-3">
                            <div class="font-extrabold">{{ $p->document->nombre }}</div>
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
                        <td class="p-3 text-slate-600">{{ $p->created_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                @endforelse
            </tbody>
        </table>

        <div class="p-3">
            {{ $pagos->links() }}
        </div>
    </div>
</div>

