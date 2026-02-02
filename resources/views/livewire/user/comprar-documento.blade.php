<div class="bg-white border rounded-2xl p-5 space-y-4">

    @if(session('ok'))
        <div class="p-3 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm font-semibold">
            {{ session('ok') }}
        </div>
    @endif

    <div>
        <div class="text-xl font-extrabold">{{ $document->nombre }}
            @if($document->version)
                <span class="text-xs text-gray-500 font-semibold">v{{ $document->version }}</span>
            @endif
        </div>
        <div class="text-sm text-gray-600 mt-1">{{ $document->categoria }}</div>
        <div class="text-lg font-extrabold mt-2">{{ number_format($document->precio,2) }} Bs</div>
        @if($document->descripcion)
            <div class="text-sm text-gray-600 mt-2">{{ $document->descripcion }}</div>
        @endif
    </div>
    <div class="border rounded-2xl p-4 bg-gray-50">
        <div class="font-bold mb-2">Pago por QR</div>
        <div class="text-sm text-gray-600 mb-3">Escanea el QR y luego suba el comprobante</div>
        <div class="flex justify-center">
            <img src="{{ asset('qr.png') }}" class="w-64 rounded-xl shadow border" alt="QR de pago">
        </div>
    </div>
    <form wire:submit.prevent="enviarPago" class="space-y-3">

        <div>
            <label class="block text-xs font-bold text-gray-600 mb-1">Subir comprobante</label>
            <input type="file" wire:model="comprobante"
                   class="w-full border rounded-xl px-3 py-2 text-sm bg-white">
            @error('comprobante')
                <div class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit"
                class="w-full px-4 py-2 rounded-xl bg-gray-800 hover:bg-gray-700 text-white font-bold">
            Enviar pago
        </button>
        <div class="text-xs text-gray-500">
        El acceso se habilita cuando el admin apruebe el pago
        </div>
    </form>
</div>
