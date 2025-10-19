<header class="h-20 shadow-sm flex items-center justify-between px-6 border-b border-border-light/70 bg-white relative z-50">
    <!-- Botón hamburguesa para móvil -->
    <button id="mobile-menu-btn" class="block lg:hidden p-2 rounded hover:bg-gray-100 text-patagones-text-dark/70">
        <i class="fas fa-bars text-lg"></i>
    </button>

    <!-- Título -->
    <div class="flex items-center space-x-4">
        <h1 class="text-lg font-semibold text-patagones-text-dark">Sistema De Reservación</h1>
    </div>

    <!-- Lado derecho: iconos y perfil -->
    <div class="flex items-center space-x-4">
        <!-- Notificaciones -->
        <button class="relative p-2 rounded-full hover:bg-gray-100 text-patagones-text-dark/70">
            <i class="fas fa-bell"></i>
            <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full border border-white"></span>
        </button>

        <!-- Mensajes -->
        <button class="relative p-2 rounded-full hover:bg-gray-100 text-patagones-text-dark/70">
            <i class="fas fa-envelope"></i>
            <span class="absolute top-0 right-0 w-2 h-2 bg-green-500 rounded-full border border-white"></span>
        </button>

        <!-- Perfil con acordeón -->
        <div class="relative">
            <button id="profileMenuBtn" class="flex items-center space-x-2 p-2 rounded-full hover:bg-gray-100 border border-border-light focus:outline-none transition">
                <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-patagones-text-dark/70">
                    <i class="fas fa-user"></i>
                </div>
                <span class="text-sm font-medium text-patagones-text-dark">
                    <?= htmlspecialchars($_SESSION['username'] ?? 'Usuario'); ?>
                </span>
                <i class="fas fa-chevron-down text-xs text-gray-400"></i>
            </button>

            <!-- Acordeón -->
            <div id="profileDropdown"
                 class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg hidden animate-fade-in">
                <button onclick="openEditProfileModal()" 
                        class="w-full text-left flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">
                    <i class="fas fa-user-edit mr-2 text-gray-500"></i> Editar Perfil
                </button>
                <a href="includes/logout.php" 
                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">
                    <i class="fas fa-sign-out-alt mr-2 text-gray-500"></i> Cerrar Sesión
                </a>
            </div>
        </div>
    </div>
</header>

<!-- Modal Editar Perfil -->
<div id="editProfileModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
        <h3 class="text-xl font-semibold mb-4">Editar Perfil</h3>
        <form action="users_back/update_profile.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nombre</label>
                <input type="text" name="name" value="<?= htmlspecialchars($_SESSION['username'] ?? '') ?>" 
                       required class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Correo</label>
                <input type="email" name="email" value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>" 
                       required class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Nueva Contraseña (opcional)</label>
                <input type="password" name="password" placeholder="Dejar vacío para no cambiar" 
                       class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
            </div>

            <div class="flex justify-end gap-2 mt-4">
                <button type="button" onclick="closeEditProfileModal()" 
                        class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancelar</button>
                <button type="submit" 
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>
