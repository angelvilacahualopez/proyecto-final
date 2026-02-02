<x-layouts.app-dashboard :title="'Inicio'" :header="'Inicio'">
    <div class="grid md:grid-cols-3 gap-4">
        <a href="{{ route('catalogo') }}" class="bg-white border rounded-2xl p-5 hover:bg-slate-50">
            <div class="text-sm text-slate-500 font-semibold">Catalogo</div>
            <div class="text-lg font-extrabold mt-1">Ver documentos disponibles</div>
        </a>

        <a href="{{ route('mis-documentos') }}" class="bg-white border rounded-2xl p-5 hover:bg-slate-50">
            <div class="text-sm text-slate-500 font-semibold">Mis documentos</div>
            <div class="text-lg font-extrabold mt-1">Documentos comprados</div>
        </a>

        <a href="{{ route('historial-pagos') }}" class="bg-white border rounded-2xl p-5 hover:bg-slate-50">
            <div class="text-sm text-slate-500 font-semibold">Pagos</div>
            <div class="text-lg font-extrabold mt-1">Historial y estado</div>
        </a>
    </div>
</x-layouts.app-dashboard>
