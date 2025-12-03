<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard de Gerenciamento</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F3EDE4] min-h-screen p-6">

    
    <nav class="bg-[#FAF6F0] shadow-md border border-[#D9CBBE] rounded-lg mb-8">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">

                
                <div>
                    <a href="{{ route('dashboard') }}" 
                       class="text-[#4B3A2F] font-bold text-xl hover:text-[#A67356] transition">
                        Ms Encomendas
                    </a>
                </div>

                
                <div class="flex space-x-6 items-center">
                    <a href="{{ route('dashboard') }}" class="text-[#5A4638] hover:text-[#A67356] font-medium transition">Dashboard</a>
                    <a href="{{ route('vehicles.index') }}" class="text-[#5A4638] hover:text-[#A67356] font-medium transition">Veículos</a>
                    <a href="{{ route('routes.index') }}" class="text-[#5A4638] hover:text-[#A67356] font-medium transition">Rotas</a>
                    <a href="{{ route('drivers.index') }}" class="text-[#5A4638] hover:text-[#A67356] font-medium transition">Motoristas</a>
                    <a href="{{ route('clients.index') }}" class="text-[#5A4638] hover:text-[#A67356] font-medium transition">Clientes</a>
                    <a href="{{ route('packages.index') }}" class="text-[#5A4638] hover:text-[#A67356] font-medium transition">Encomendas</a>

                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" 
                            class="bg-[#B85742] hover:bg-[#a04636] text-white font-semibold py-2 px-4 rounded-lg shadow-md transition">
                            Sair
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#FAF6F0] overflow-hidden shadow-xl sm:rounded-xl border border-[#D9CBBE]">
                <div class="p-8 text-[#4B3A2F]">

                    <h3 class="text-2xl font-extrabold mb-8 border-b-2 pb-3">📊 Resumo de Quantidade</h3>

                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">

                        
                        <a href="{{ route('packages.index') }}"
                           class="flex flex-col items-center justify-center p-6 bg-[#A67356] text-white rounded-xl shadow-xl hover:shadow-2xl hover:bg-[#8C5F45] transition duration-300 transform hover:scale-105">
                            <span class="font-bold text-center">Encomendas</span>
                            <span class="mt-2 text-sm">Total: {{ \App\Models\Package::count() }}</span>
                        </a>

                        
                        <a href="{{ route('routes.index') }}"
                           class="flex flex-col items-center justify-center p-6 bg-[#C49A6C] text-white rounded-xl shadow-xl hover:shadow-2xl hover:bg-[#A67C52] transition duration-300 transform hover:scale-105">
                            <span class="font-bold text-center">Rotas</span>
                            <span class="mt-2 text-sm">Total: {{ \App\Models\Route::count() }}</span>
                        </a>

                        
                        <a href="{{ route('vehicles.index') }}"
                           class="flex flex-col items-center justify-center p-6 bg-[#7B4F32] text-white rounded-xl shadow-xl hover:shadow-2xl hover:bg-[#5A3A24] transition duration-300 transform hover:scale-105">
                            <span class="font-bold text-center">Veículos</span>
                            <span class="mt-2 text-sm">Total: {{ \App\Models\Vehicle::count() }}</span>
                        </a>

                        
                        <a href="{{ route('drivers.index') }}"
                           class="flex flex-col items-center justify-center p-6 bg-[#B85742] text-white rounded-xl shadow-xl hover:shadow-2xl hover:bg-[#a04636] transition duration-300 transform hover:scale-105">
                            <span class="font-bold text-center">Motoristas</span>
                            <span class="mt-2 text-sm">Total: {{ \App\Models\Driver::count() }}</span>
                        </a>

                        
                        <a href="{{ route('clients.index') }}"
                           class="flex flex-col items-center justify-center p-6 bg-[#6B5A4A] text-white rounded-xl shadow-xl hover:shadow-2xl hover:bg-[#4B3A2F] transition duration-300 transform hover:scale-105">
                            <span class="font-bold text-center">Clientes</span>
                            <span class="mt-2 text-sm">Total: {{ \App\Models\Client::count() }}</span>
                        </a>

                    </div>

                </div>
            </div>
        </div>
    </div>
</body>
</html>

