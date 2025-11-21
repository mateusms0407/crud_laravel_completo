<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-lg font-semibold mb-4">Selecione uma opção:</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        <!-- Packages -->
                        <a href="{{ route('packages.index') }}"
                           class="block p-6 bg-blue-600 text-white rounded-lg text-center hover:bg-blue-700 transition">
                            📦 Gerenciar Pacotes
                        </a>

                        <!-- Routes -->
                        <a href="{{ route('routes.index') }}"
                           class="block p-6 bg-green-600 text-white rounded-lg text-center hover:bg-green-700 transition">
                            🛣️ Gerenciar Rotas
                        </a>

                        <!-- Vehicles -->
                        <a href="{{ route('vehicles.index') }}"
                           class="block p-6 bg-yellow-500 text-white rounded-lg text-center hover:bg-yellow-600 transition">
                            🚚 Gerenciar Veículos
                        </a>

                        <a href="{{ route('drivers.index') }}"
                           class="block p-6 bg-yellow-500 text-white rounded-lg text-center hover:bg-yellow-600 transition">
                            🚚 Gerenciar motoristas
                        </a>

                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
