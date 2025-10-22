<!-- Overlay para móvil -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>

<aside id="sidebar"
       class="bg-sidebar-bg text-white shadow-xl w-60 lg:relative lg:flex-shrink-0
              fixed top-0 left-0 h-full z-50
              transform -translate-x-full lg:translate-x-0 transition-all duration-300 flex flex-col">

    <!-- Header -->
    <div class="p-9 py-6 border-gray-700/50 flex-shrink-0 flex items-center justify-center">
        <img src="assets/img/logooficial.png" alt="Deportivo Patagones" class="sidebar-logo sidebar-title" style="height:40px;">
        <span class="font-semibold sidebar-title-collapsed hidden">
        <span style="color:white">D</span>
        <span style="color:white">P</span>
        </span>
    </div>

    <!-- Navegación -->
    <nav class="p-4 pt-5 flex-1 space-y-1">
        <!-- Links principales -->
        <div class="space-y-1">
            <a href="index.php" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">
                <i class="fas fa-home w-4 h-4 mr-3"></i>
                <span class="sidebar-text">Inicio</span>
            </a>
            <a href="users.php" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">
                <i class="fas fa-user w-4 h-4 mr-3"></i>
                <span class="sidebar-text">Usuarios</span>
            </a>
            <a href="customers_admin.php" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">
                <i class="fas fa-users w-4 h-4 mr-3"></i>
                <span class="sidebar-text">Clientes</span>
            </a>
        </div>

        <!-- Gestión de Espacios -->
        <div class="pt-5 pb-1 border-t border-gray-700/50 mt-4">
            <button class="flex items-center nav-item px-3 w-full text-left text-gray-400 text-xs font-semibold uppercase tracking-wider accordion-btn">
                <i class="fas fa-cube w-4 h-4 mr-3"></i>
                <span class="sidebar-text">GESTIÓN DE ESPACIOS</span>
                <i class="fas fa-chevron-down ml-auto w-3 h-3 accordion-icon"></i>
            </button>
        </div>
        <div class="space-y-1 accordion-content">
            <a href="categories.php" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">
                <i class="fas fa-list w-4 h-4 mr-3"></i>
                <span class="sidebar-text">Categorías</span>
            </a>
            <a href="subcategories.php" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">
                <i class="fas fa-list-alt w-4 h-4 mr-3"></i>
                <span class="sidebar-text">Subcategorías</span>
            </a>
            <a href="spaces.php" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">
                <i class="fas fa-building w-4 h-4 mr-3"></i>
                <span class="sidebar-text">Espacios deportivos</span>
            </a>
        </div>

        <!-- Gestión de Reservas -->
        <div class="pt-5 pb-1 border-t border-gray-700/50 mt-4">
            <button class="flex items-center nav-item px-3 w-full text-left text-gray-400 text-xs font-semibold uppercase tracking-wider accordion-btn">
                <i class="fas fa-calendar w-4 h-4 mr-3"></i>
                <span class="sidebar-text">GESTIÓN DE RESERVAS</span>
                <i class="fas fa-chevron-down ml-auto w-3 h-3 accordion-icon"></i>
            </button>
        </div>
        <div class="space-y-1 accordion-content">
            <a href="pending.php" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">
                <i class="fas fa-clock w-4 h-4 mr-3"></i>
                <span class="sidebar-text">Reservas pendientes</span>
            </a>
            <a href="confirmed.php" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">
                <i class="fas fa-check w-4 h-4 mr-3"></i>
                <span class="sidebar-text">Reservas confirmadas</span>
            </a>
            <a href="record.php" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">
                <i class="fas fa-history w-4 h-4 mr-3"></i>
                <span class="sidebar-text">Historial de turnos</span>
            </a>
            <a href="calendar.php" class="flex items-center nav-item px-3 rounded-lg text-gray-300 hover:bg-nav-item-hover/70 text-sm">
                <i class="fas fa-calendar w-4 h-4 mr-3"></i>
                <span class="sidebar-text">Calendario de turnos</span>
            </a>
        </div>
    </nav>

    <!-- Botón de colapsar solo en escritorio -->
    <div class="absolute bottom-4 w-full flex justify-center hidden lg:flex">
        <button id="collapse-btn" class="p-2 bg-gray-700 hover:bg-gray-600 rounded-full text-white">
            <i class="fas fa-angle-double-left"></i>
        </button>
    </div>
</aside>