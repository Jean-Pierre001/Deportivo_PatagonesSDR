<!-- Overlay para móvil -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>

<aside id="sidebar"
       class="bg-sidebar-bg text-white shadow-xl w-58 lg:relative lg:flex-shrink-0
              fixed top-0 left-0 h-full z-50
              transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
    <div class="p-11 py-6 border-b border-gray-700/50">
        <h1 class="text-xl font-semibold text-gray-100">Patagones Depo</h1>
    </div>

    <nav class="p-4 pt-5 space-y-1">
        <!-- Links principales -->
        <div class="space-y-1">
            <a href="index.php" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">
                <i class="fas fa-home w-4 h-4 mr-3"></i>Inicio
            </a>
            <a href="#" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">
                <i class="fas fa-dollar-sign w-4 h-4 mr-3"></i>Reporte De Ventas
            </a>
            <a href="#" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">
                <i class="fas fa-users w-4 h-4 mr-3"></i>Usuarios
            </a>
        </div>

        <!-- Gestión de Espacios -->
        <div class="pt-5 pb-1 border-t border-gray-700/50 mt-4">
            <button class="flex items-center nav-item px-3 w-full text-left text-gray-400 text-xs font-semibold uppercase tracking-wider">
                GESTIÓN DE ESPACIOS <i class="fas fa-chevron-down ml-auto w-3 h-3"></i>
            </button>
        </div>
        <div class="space-y-1">
            <a href="categories.php" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">Categorias de Espacios</a>
            <a href="subcategories.php" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">Subcategorias de Espacios</a>
            <a href="spaces.php" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">Espacios Deportivos</a>
        </div>

        <!-- Gestión de Reservas -->
        <div class="pt-5 pb-1 border-t border-gray-700/50 mt-4">
            <button class="flex items-center nav-item px-3 w-full text-left text-gray-400 text-xs font-semibold uppercase tracking-wider">
                GESTIÓN DE RESERVAS <i class="fas fa-chevron-down ml-auto w-3 h-3"></i>
            </button>
        </div>
        <div class="space-y-1">
            <a href="#" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">Reservas Pendientes</a>
            <a href="#" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">Reservas Confirmadas</a>
            <a href="#" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">Historial de Turnos</a>
        </div>
    </nav>
</aside>
