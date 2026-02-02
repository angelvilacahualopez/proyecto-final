<x-layouts.app-admin title="Pagos" header="Verificación de pagos (QR)">
    @if (session('ok'))
        <div class="mb-4 p-3 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm font-semibold">
            {{ session('ok') }}
        </div>
    @endif
    <livewire:admin.pagos-verificacion />
</x-layouts.app-admin>
