    <!-- Navbar - Initially Hidden -->
    <nav id="mainNav" class="fixed w-full text-white z-50 nav-hidden">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <img src="http://static.photos/sport/200x200/1" alt="Escudo C. S. y D. P." class="w-10 h-10 object-contain rounded-full bg-white p-1">
                    <span class="text-xl font-bold hidden md:block">Patagones Sports</span>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="#" class="hover:text-green-400 transition font-medium">Inicio</a>
                    <a href="#instalaciones" class="hover:text-green-400 transition font-medium">Instalaciones</a>
                    <a href="#contacto" class="hover:text-green-400 transition font-medium">Contacto</a>
                    <a href="perfil_pagos.html" class="block px-3 py-2 hover:text-green-400 transition font-medium">Mis reservas</a>
                    <a href="admin/includes/logout.php" class="block px-3 py-2 hover:text-green-400 transition font-medium">Cerrar Sesion</a>
                    <button class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded-lg font-medium transition shadow-lg hover:shadow-xl">
                        Mi Cuenta
                    </button>
                </div>
                
                <!-- Mobile Menu Button -->
                <button id="mobileMenuButton" class="md:hidden focus:outline-none">
                    <div class="hamburger w-6 flex flex-col justify-between items-end h-5">
                        <span class="block w-full h-0.5 bg-white rounded transform transition duration-300"></span>
                        <span class="block w-4/5 h-0.5 bg-white rounded transform transition duration-300"></span>
                        <span class="block w-full h-0.5 bg-white rounded transform transition duration-300"></span>
                    </div>
                </button>
            </div>
            
            <!-- Mobile Navigation -->
            <div id="mobileMenu" class="mobile-menu md:hidden">
                <div class="pt-4 pb-2 space-y-3">
                    <a href="#" class="block px-3 py-2 hover:text-green-400 transition font-medium">Inicio</a>
                    <a href="#instalaciones" class="block px-3 py-2 hover:text-green-400 transition font-medium">Instalaciones</a>
                    <a href="#contacto" class="block px-3 py-2 hover:text-green-400 transition font-medium">Contacto</a>
                    <a href="perfil_pagos.php" class="block px-3 py-2 hover:text-green-400 transition font-medium">Mis reservas</a>
                    <button class="w-full bg-green-600 hover:bg-green-700 px-4 py-2 rounded-lg font-medium transition shadow-lg hover:shadow-xl mt-2">
                        Mi Cuenta
                    </button>
                </div>
            </div>
        </div>  
    </nav>