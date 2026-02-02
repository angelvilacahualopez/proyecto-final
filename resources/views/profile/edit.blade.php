<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Perfil
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <section>
                    <header>
                        <h2 class="text-lg font-medium text-gray-900">Datos del perfil</h2>
                        <p class="mt-1 text-sm text-gray-600">Actualiza</p>
                    </header>

                    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-4">
                        @csrf
                        @method('patch')

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nombre</label>
                            <input name="name" value="{{ old('name', $user->name) }}"
                                   class="mt-1 block w-full border rounded-lg px-3 py-2" />
                            @error('name') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Correo</label>
                            <input name="email" value="{{ old('email', $user->email) }}"
                                   class="mt-1 block w-full border rounded-lg px-3 py-2" />
                            @error('email') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <button class="px-4 py-2 rounded-lg bg-gray-900 text-white font-semibold">
                            Guardar
                        </button>
                    </form>
                </section>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <section>
                    <header>
                        <h2 class="text-lg font-medium text-gray-900">Eliminar cuenta</h2>
                        <p class="mt-1 text-sm text-gray-600">Acción irreversible</p>
                    </header>

                    <form method="post" action="{{ route('profile.destroy') }}" class="mt-6 space-y-4">
                        @csrf
                        @method('delete')

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Contraseña</label>
                            <input type="password" name="password"
                                   class="mt-1 block w-full border rounded-lg px-3 py-2" />
                            @error('password') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <button class="px-4 py-2 rounded-lg bg-red-600 text-white font-semibold">
                            Eliminar mi cuenta
                        </button>
                    </form>
                </section>
            </div>

        </div>
    </div>
</x-app-layout>
