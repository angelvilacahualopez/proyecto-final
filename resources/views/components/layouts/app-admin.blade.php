@props([
    'title' => 'Admin',
    'header' => 'Administración',
])

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>{{ $title }}Proyecto</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-100 text-slate-900">
    <div class="min-h-screen flex">
        <aside class="w-64 bg-white border-r hidden md:flex md:flex-col">
            <div class="p-5 border-b">
                <div class="flex items-center gap-3">
                    <div>
                        <div class="font-extrabold leading-5">Panel Admin</div>
                    </div>
                </div>
            </div>
            <nav class="p-3 flex-1 space-y-1">
                <div class="px-2 pt-2 pb-1 text-[11px] uppercase tracking-wider text-slate-400 font-extrabold">
                    Administracion
                </div>
                <a href="{{ route('admin.dashboard') }}"
                   class="block px-3 py-2 rounded-lg text-sm font-semibold hover:bg-slate-100 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-100' : '' }}">
                    INICIO
                </a>
                <a href="{{ route('admin.documentos') }}"
                   class="block px-3 py-2 rounded-lg text-sm font-semibold hover:bg-slate-100 {{ request()->routeIs('admin.documentos') ? 'bg-slate-100' : '' }}">
                    DOCUMENTOS
                </a>
                @if(\Illuminate\Support\Facades\Route::has('admin.pagos'))
                    <a href="{{ route('admin.pagos') }}"
                       class="block px-3 py-2 rounded-lg text-sm font-semibold hover:bg-slate-100 {{ request()->routeIs('admin.pagos') ? 'bg-slate-100' : '' }}">
                        PAGOS (QR)
                    </a>
                @else
                    <div class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-400 cursor-not-allowed">
                        PAGOS (QR)
                        <span class="text-[11px] font-bold ml-1">(no creado)</span>
                    </div>
                @endif
            </nav>
            <div class="p-3 border-t">
                <div class="text-xs text-slate-500 mb-2">
                    Admin: <span class="font-semibold text-slate-700">{{ auth()->user()->name }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full px-3 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold hover:opacity-90">
                        Cerrar sesion
                    </button>
                </form>
            </div>
        </aside>
        <main class="flex-1">
            <div class="md:hidden bg-white border-b p-4 flex items-center justify-between">
                <div class="font-extrabold">Admin</div>
                <div class="text-xs text-slate-500 font-semibold">{{ $title }}</div>
            </div>
            <div class="max-w-6xl mx-auto p-4 md:p-8">
                <h1 class="text-xl md:text-2xl font-extrabold mb-4">
                    {{ $header }}
                </h1>
                {{ $slot }}
            </div>
        </main>
    </div>
    @livewireScripts
</body>
</html>
