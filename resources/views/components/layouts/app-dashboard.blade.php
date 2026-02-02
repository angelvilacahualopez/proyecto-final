@props([
    'title' => 'Sistema',
    'header' => 'Sistema',
])

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}proyecto</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100 text-gray-900">
<div x-data="{ openMenu: false }" class="min-h-screen">
    <header class="sticky top-0 z-40 bg-white border-b">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
        
            <nav class="hidden md:flex items-center gap-2 text-sm font-semibold">
                <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('dashboard') ? 'bg-gray-100' : '' }}">
                    Inicio
                </a>
                <a href="{{ route('catalogo') }}" class="px-3 py-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('catalogo') ? 'bg-gray-100' : '' }}">
                    Catalogo
                </a>
                <a href="{{ route('mis-documentos') }}" class="px-3 py-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('mis-documentos') ? 'bg-gray-100' : '' }}">
                    Mis documentos
                </a>
                <a href="{{ route('historial-pagos') }}" class="px-3 py-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('historial-pagos') ? 'bg-gray-100' : '' }}">
                    Pagos
                </a>
            </nav>
            <div class="flex items-center gap-3">
                <div class="hidden sm:block text-right">
                    <div class="text-sm font-extrabold">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-gray-500">{{ auth()->user()->email }}</div>
                </div>

                <a href="{{ route('profile.edit') }}" class="hidden sm:inline-flex px-3 py-2 rounded-lg border bg-white hover:bg-gray-50 text-sm font-semibold">
                    Perfil
                </a>
                <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                    @csrf
                    <button class="px-3 py-2 rounded-lg bg-gray-800 hover:bg-gray-700 text-white text-sm font-semibold">
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </header>
    <div x-show="openMenu" x-transition.opacity class="fixed inset-0 z-50" style="display:none;">
        <div class="absolute inset-0 bg-black/50" @click="openMenu = false"></div>

            <div class="p-4">
                <div class="text-xs uppercase tracking-wider text-slate-400 font-extrabold mb-2">
                    Navegación
                </div>
                <div class="mt-6 border-t border-slate-800 pt-4">
                    <div class="text-xs text-slate-400">Sesión</div>
                    <div class="text-sm font-extrabold">{{ auth()->user()->name }}</div>

                    <form method="POST" action="{{ route('logout') }}" class="mt-3">
                        @csrf
                        <button class="w-full px-3 py-2 rounded-lg bg-gray-800 hover:bg-gray-700 text-white text-sm font-semibold">
                            Cerrar sesión
                        </button>
                    </form>
                </div>
            </div>
        </aside>
    </div>
    <main class="max-w-6xl mx-auto p-4 md:p-6">
        <h1 class="text-xl md:text-2xl font-extrabold mb-4">{{ $header }}</h1>
        {{ $slot }}
    </main>
</div>
@livewireScripts
</body>
</html>
