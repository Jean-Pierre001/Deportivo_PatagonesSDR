<header class="h-20 shadow-sm flex items-center justify-between px-6 border-b border-border-light/70">
    <!-- Botón hamburguesa para móvil -->
    <button id="mobile-menu-btn" class="block lg:hidden p-2 rounded hover:bg-gray-100 text-patagones-text-dark/70">
        <i class="fas fa-bars text-lg"></i>
    </button>

    <!-- Título -->
    <div class="flex items-center space-x-4">
        <h1 class="text-lg font-semibold text-patagones-text-dark">Sistema De Reservacion</h1>
    </div>

    <!-- Lado derecho: iconos y perfil -->
    <div class="flex items-center space-x-4">
        <button class="relative p-2 rounded-full hover:bg-gray-100 text-patagones-text-dark/70">
            <i class="fas fa-bell"></i>
            <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full border border-white"></span>
        </button>

        <button class="relative p-2 rounded-full hover:bg-gray-100 text-patagones-text-dark/70">
            <i class="fas fa-envelope"></i>
            <span class="absolute top-0 right-0 w-2 h-2 bg-green-500 rounded-full border border-white"></span>
        </button>

        <div class="relative">
            <button class="flex items-center space-x-2 p-2 rounded-full hover:bg-gray-100 border border-border-light">
                <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-patagones-text-dark/70">
                    <i class="fas fa-user"></i>
                </div>
                <span class="text-sm font-medium text-patagones-text-dark">Admin</span>
                <i class="fas fa-chevron-down text-xs text-gray-400"></i>
            </button>
        </div>
    </div>
</header>
