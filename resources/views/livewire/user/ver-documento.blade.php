<div class="space-y-4">
    <div class="bg-white border rounded-2xl p-5">
        <div class="text-xs text-slate-500 font-semibold">Documento</div>
        <div class="text-xl font-extrabold">{{ $document->nombre }}</div>
        <div class="text-sm text-slate-600 mt-1">
            Categoría: <span class="font-semibold">{{ $document->categoria }}</span>
            @if($document->version)
                | Versión: <span class="font-semibold">{{ $document->version }}</span>
            @endif
        </div>
    </div>

    @if(!$allowed)
        <div class="bg-white border rounded-2xl p-6">
            <div class="text-lg font-extrabold">🔒 Acceso bloqueado</div>

            <div class="mt-4">
                <a href="{{ route('comprar', $document->id) }}"
                   class="inline-flex px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-extrabold hover:opacity-90">
                    Comprar por qr
                </a>
            </div>
        </div>
    @else
        @if(!$document->pdf_path)
            <div class="bg-white border rounded-2xl p-6">
                <div class="text-lg font-extrabold">PDF no disponible</div>
            </div>
        @else
            <div class="bg-white border rounded-2xl p-4">
                <div class="flex items-center justify-between gap-3">
                    <a href="{{ asset('storage/'.$document->pdf_path) }}" target="_blank"
                       class="px-4 py-2 rounded-xl border text-sm font-extrabold hover:bg-slate-50">
                        Descargar
                    </a>
                </div>

                <div class="mt-3 border rounded-2xl overflow-hidden bg-slate-50">
                    <iframe
                        src="{{ asset('storage/'.$document->pdf_path) }}"
                        class="w-full"
                        style="height: 75vh;"
                    ></iframe>
                </div>
            </div>
        @endif
    @endif
</div>
