<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Proyecto</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900">
    <main class="max-w-6xl mx-auto px-4 py-10">
        <section class="bg-white border rounded-2xl p-6 md:p-10">
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">
                        Acceso digital a normas ISO
                    </h1>
                    <p class="mt-3 text-slate-600">
                        Compra accesos por pago con QR
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-sm">Acceso seguro</span>
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-sm">Documentos actualizados</span>
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-sm">Compra en linea</span>
                    </div>

                    <div class="mt-6 flex gap-2">
                        @guest
                            <a href="{{ route('register') }}"
                               class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold hover:opacity-90">
                                Crear cuenta
                            </a>
                            <a href="{{ route('login') }}"
                               class="px-4 py-2 rounded-lg border text-sm font-semibold hover:bg-slate-100">
                                Ya tengo cuenta
                            </a>
                        @endguest
                        @auth
                        @endauth
                    </div>
                </div>

                <div class="rounded-2xl border bg-slate-50 p-5">
                    <div class="text-sm font-bold text-slate-700">Preview del catalogo</div>

                    <div class="mt-4 grid gap-3">
                        @forelse($docs as $d)
                            <div class="bg-white border rounded-xl p-4 flex items-start justify-between gap-3">
                                <div>
                                    <div class="font-bold">{{ $d->nombre }}
                                        @if($d->version)
                                            <span class="text-xs text-slate-500 font-semibold">{{ $d->version }}</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-500 mt-1">
                                        Categoría: <span class="font-semibold">{{ $d->categoria }}</span>
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        Precio: <span class="font-semibold">{{ number_format($d->precio, 2) }} Bs</span>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <div class="text-[11px] text-slate-500 font-semibold">Acceso restringido</div>
                                </div>
                            </div>
                        @empty
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
        <footer class="mt-8 text-sm text-slate-500">
            <div class="flex flex-wrap gap-3 justify-center">
                <a href="#" class="hover:text-slate-700">Terminos</a>
                <span>•</span>
                <a href="#" class="hover:text-slate-700">Política de privacidad</a>
                <span>•</span>
                <a href="#" class="hover:text-slate-700">Contacto</a>
            </div>
            <div class="text-center mt-2 text-xs">
                Proyecto Final {{ date('Y') }} 
            </div>
        </footer>
    </main>
</body>
</html>
