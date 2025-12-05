<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F3EDE4] min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-lg bg-[#FAF6F0] shadow-xl rounded-lg p-6 border border-[#D9CBBE]">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-[#4B3A2F]">Editar Cliente</h1>
            <a href="{{ route('clients.index') }}" 
               class="text-[#A67356] hover:text-[#8C5F45] transition font-semibold">
                Voltar
            </a>
        </div>

        {{-- Lista geral de erros --}}
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-700 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('clients.update', $client->id) }}" method="post" class="space-y-4">
            @csrf
            @method("put")

            <div>
                <label class="block text-[#5A4638] font-medium mb-1" for="name">Nome</label>
                <input type="text" name="name" id="name" 
                       value="{{ old('name', $client->name) }}" 
                       class="w-full border border-[#D9CBBE] rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#A67356]">
                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-[#5A4638] font-medium mb-1" for="telephone">Telefone</label>
                <input type="text" name="telephone" id="telephone" 
                       value="{{ old('telephone', $client->telephone) }}" 
                       class="w-full border border-[#D9CBBE] rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#A67356]">
                @error('telephone')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-[#5A4638] font-medium mb-1" for="address">Endereço</label>
                <input type="text" name="address" id="address" 
                       value="{{ old('address', $client->address) }}" 
                       class="w-full border border-[#D9CBBE] rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#A67356]">
                @error('address')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" 
                        class="bg-[#A67356] hover:bg-[#8C5F45] text-white font-semibold px-4 py-2 rounded shadow transition">
                    Atualizar
                </button>
            </div>

        </form>

    </div>

</body>
</html>
