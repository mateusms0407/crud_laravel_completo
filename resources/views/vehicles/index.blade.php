<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veículos</title>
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

                
                <div class="flex space-x-6">
                    <a href="{{ route('dashboard') }}" 
                       class="text-[#5A4638] hover:text-[#A67356] font-medium transition">Dashboard</a>
                    <a href="{{ route('vehicles.index') }}" 
                       class="text-[#5A4638] hover:text-[#A67356] font-medium transition">Veículos</a>
                    <a href="{{ route('routes.index') }}" 
                       class="text-[#5A4638] hover:text-[#A67356] font-medium transition">Rotas</a>
                    <a href="{{ route('drivers.index') }}" 
                       class="text-[#5A4638] hover:text-[#A67356] font-medium transition">Motoristas</a>
                    <a href="{{ route('clients.index') }}" 
                       class="text-[#5A4638] hover:text-[#A67356] font-medium transition">Clientes</a>
                    <a href="{{ route('packages.index') }}" 
                       class="text-[#5A4638] hover:text-[#A67356] font-medium transition">Encomendas</a>
                </div>
            </div>
        </div>
    </nav>

    
    <div class="max-w-5xl mx-auto">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-[#4B3A2F]">Veículos </h1>
            <a href="{{ route('vehicles.create') }}" 
               class="bg-[#A67356] hover:bg-[#8C5F45] text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-300">
                Criar Veículo
            </a>
        </div>

        <div class="overflow-x-auto bg-[#FAF6F0] shadow-xl rounded-lg border border-[#D9CBBE]">
            <table class="w-full text-left">
                <thead class="bg-[#E8DFD3] text-[#4B3A2F] uppercase text-sm font-semibold">
                    <tr>
                        <th class="py-3 px-4">Placa</th>
                        <th class="py-3 px-4">Modelo</th>
                        <th class="py-3 px-4">Capacidade</th>
                        <th class="py-3 px-4">Tipo</th>
                        <th class="py-3 px-4 text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($vehicles as $vehicle)
                    <tr class="border-b border-[#E4D8CC] hover:bg-[#F1E9E0] transition">
                        <td class="py-3 px-4 text-[#5A4638] font-medium">{{ $vehicle->plate }}</td>
                        <td class="py-3 px-4 text-[#5A4638]">{{ $vehicle->model }}</td>
                        <td class="py-3 px-4 text-[#5A4638]">{{ $vehicle->capacity }}</td>
                        <td class="py-3 px-4 text-[#5A4638]">{{ $vehicle->type }}</td>
                        <td class="py-3 px-4 text-center">
                            <a href="{{ route('vehicles.edit', $vehicle->id) }}" 
                               class="inline-block border border-[#7B4F32] text-[#7B4F32] hover:bg-[#7B4F32] hover:text-white
                                      transition py-1 px-3 rounded text-sm">Editar</a>
                            <form action="{{ route('vehicles.destroy', $vehicle->id) }}" method="post" class="inline-block"
                                  onsubmit="return confirm('Tem certeza que deseja excluir este veículo?');">
                                @method("delete")
                                @csrf
                                <button type="submit"
                                        class="bg-[#B85742] hover:bg-[#a04636] text-white py-1 px-3 rounded text-sm shadow transition">
                                    Excluir
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if (count($vehicles) === 0)
        <p class="text-center text-[#6B5A4A] mt-8 p-4 bg-[#FAF6F0] rounded-lg shadow">
            Nenhum veículo cadastrado. Comece criando um novo!
        </p>
        @endif

    </div>

</body>
</html>
