<div class="space-y-4">
    <div class="bg-white border rounded-2xl p-4">
        <div class="grid md:grid-cols-3 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Buscar</label>
                <input type="text"
                       wire:model.live.debounce.400ms="q"
                       class="w-full border rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-200">
            </div>
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-4">
        @forelse($docs as $d)

            @php
                $tieneAcceso = \App\Models\DocumentAccess::query()
                    ->where('user_id', auth()->id())
                    ->where('document_id', $d->id)
                    ->where('status', 'active')
                    ->exists();

                $pagoPendiente = \App\Models\Payment::query()
                    ->where('user_id', auth()->id())
                    ->where('document_id', $d->id)
                    ->where('status', 'pending')
                    ->exists();
            @endphp

            <div class="bg-white border rounded-2xl p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="font-extrabold text-lg">
                            {{ $d->nombre }}
                            @if($d->version)
                                <span class="text-xs text-slate-500 font-semibold">{{ $d->version }}</span>
                            @endif
                        </div>

                        <div class="text-sm text-slate-700 mt-2 font-bold">
                            {{ number_format($d->precio, 2) }} Bs
                        </div>
                    </div>

                    <div class="text-right">
                        @if($tieneAcceso)
                            <div class="text-[11px] text-slate-500 font-semibold">Comprado</div>
                        @else
                            <div class="text-[11px] text-slate-500 font-semibold">No comprado</div>
                        @endif
                    </div>
                </div>

                @if($d->descripcion)
                    <div class="text-sm text-slate-600 mt-3 line-clamp-3">
                        {{ $d->descripcion }}
                    </div>
                @endif

                <div class="mt-4 space-y-2">

                    @if($tieneAcceso)
                        <a href="{{ route('documento.ver', $d) }}"
                           class="inline-flex w-full justify-center px-4 py-2 rounded-xl bg-gray-800 hover:bg-gray-700 text-white text-sm font-bold">
                            Ver
                        </a>
                    @else
                        <a href="{{ route('comprar', $d) }}"
                           class="inline-flex w-full justify-center px-4 py-2 rounded-xl bg-gray-800 hover:bg-gray-700 text-white text-sm font-bold">
                            Comprar(QR)
                        </a>

                        @if($pagoPendiente)
                            <div class="text-[11px] text-yellow-700 font-semibold">
                                pago en verificacion
                            </div>
                        @else
                        @endif
                    @endif

                </div>
            </div>
        @empty
        @endforelse
    </div>
    <div class="bg-white border rounded-2xl p-3">
        {{ $docs->links() }}
    </div>
</div>
