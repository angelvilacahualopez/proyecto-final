@php
    $usuarios = \App\Models\User::count();
    $docs = \App\Models\Document::count();
    $docsActivos = \App\Models\Document::where('activo', true)->count();
    $viewsTotales = \App\Models\DocumentView::count();
@endphp

<x-layouts.app-admin :title="'Dashboard'" :header="'Control'">
    <div class="grid md:grid-cols-4 gap-4">
        <div class="bg-white border rounded-2xl p-5">
            <div class="text-xs text-slate-500 font-semibold">Usuarios</div>
            <div class="text-2xl font-extrabold mt-1">{{ $usuarios }}</div>
        </div>
        <div class="bg-white border rounded-2xl p-5">
            <div class="text-xs text-slate-500 font-semibold">Documentos</div>
            <div class="text-2xl font-extrabold mt-1">{{ $docs }}</div>
        </div>
        <div class="bg-white border rounded-2xl p-5">
            <div class="text-xs text-slate-500 font-semibold">Docs activos</div>
            <div class="text-2xl font-extrabold mt-1">{{ $docsActivos }}</div>
        </div>

        <div class="bg-white border rounded-2xl p-5">
            <div class="text-xs text-slate-500 font-semibold">Visualizaciones</div>
            <div class="text-2xl font-extrabold mt-1">{{ $viewsTotales }}</div>
        </div>
    </div>
</x-layouts.app-admin>
