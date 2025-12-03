<nav x-data="{ open: false }" class="bg-blue-600 shadow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="flex items-center text-white font-bold text-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m0-8h8m-8 0H5" />
                    </svg>
                    ms encomendas
                </a>
            </div>

            <!-- Links principais -->
            <div class="hidden sm:flex sm:space-x-6">
                <a href="{{ route('packages.index') }}" class="flex items-center text-white hover:text-blue-200 transition">
                    <span class="ml-1">Pacotes</span>
                </a>
                <a href="{{ route('routes.index') }}" class="flex items-center text-white hover:text-blue-200 transition">
                    <span class="ml-1">Rotas</span>
                </a>
                <a href="{{ route('vehicles.index') }}" class="flex items-center text-white hover:text-blue-200 transition">
                    <span class="ml-1">Veículos</span>
                </a>
                <a href="{{ route('drivers.index') }}" class="flex items-center text-white hover:text-blue-200 transition">
                    <span class="ml-1">Motoristas</span>
                </a>
            </div>

            <!-- Usuário -->
            <div class="hidden sm:flex sm:items-center">
                <div class="flex items-center text-white">
                    <span class="mr-3">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded transition">
                            Sair
                        </button>
                    </form>
                </div>
            </div>

            <!-- Hamburger mobile -->
            <div class="sm:hidden flex items-center">
                <button @click="open = ! open" class="text-white focus:outline-none">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu responsivo -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-blue-700">
        <div class="px-4 py-3 space-y-2 text-white">
            <a href="{{ route('packages.index') }}" class="block">📦 Pacotes</a>
            <a href="{{ route('routes.index') }}" class="block">🛣️ Rotas</a>
            <a href="{{ route('vehicles.index') }}" class="block">🚚 Veículos</a>
            <a href="{{ route('drivers.index') }}" class="block">👨‍✈️ Motoristas</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left bg-red-500 hover:bg-red-600 px-3 py-1 rounded">
                    Sair
                </button>
            </form>
        </div>
    </div>
</nav>
