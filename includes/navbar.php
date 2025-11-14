<?php
// Asegurar que la sesión esté iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!-- Navbar -->
<nav class="fixed w-full z-50 text-white bg-gray-900 shadow-md">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center">

        <!-- Logo -->
        <div id="club-logo" class="flex items-center space-x-3 opacity-0 translate-y-4 transition-all duration-75 ease-linear">
            <img src="assets/img/escudo.png" alt="Escudo C. S. y D. P." class="w-10 h-10 object-contain rounded-full bg-white p-1">
            <span class="text-xl font-bold hidden md:block">Club Social y Deportivo Patagones</span>
        </div>

        <!-- Desktop Navigation -->
        <div class="hidden md:flex items-center space-x-6">
            <!-- From Uiverse.io by TISEPSE -->
            <a href="index.php" class="spn2"> 
                <button class="btn2">
                    <span class="spn2">Inicio</span>
                </button>
            </a>
            <a href="#contacto">
                <button class="btn2">
                    <span class="spn2">Contacto</span>
                </button>
            </a>

            <?php if (isset($_SESSION['customer_id'])): ?>
                <a href="customers.php">
                <button class="btn2">
                <span class="spn2">Mi cuenta</span>
                </button>
                </a>
                <button class="Btn-logout">
                    <div class="sign"><i class="fa fa-sign-in" aria-hidden="true"></i></div>
                    <a href="includes/logout.php" class="text">Cerrar sesión</a>
                </button>
                <?php else: ?>
                    <!-- From Uiverse.io by vinodjangid07 --> 
                    <button id="openAccountModal" class="Btn-login">
                        <div class="sign"><i class="fa fa-sign-in" aria-hidden="true"></i></div>
                        <a class="text">Iniciar sesión</a>
                    </button>
            <?php endif; ?>
        </div>

        <!-- Mobile Menu Checkbox -->
        <div class="md:hidden relative">
            <input type="checkbox" id="mobileToggle" class="peer absolute top-0 right-0 w-6 h-6 opacity-0 z-20 cursor-pointer">
            
            <!-- Hamburger Icon -->
            <div class="flex flex-col justify-between h-5 w-6 z-10 pointer-events-none">
                <span class="block w-full h-0.5 bg-white rounded transition-transform duration-300 peer-checked:rotate-45 peer-checked:translate-y-2"></span>
                <span class="block w-full h-0.5 bg-white rounded transition-opacity duration-300 peer-checked:opacity-0"></span>
                <span class="block w-full h-0.5 bg-white rounded transition-transform duration-300 peer-checked:-rotate-45 peer-checked:-translate-y-2"></span>
            </div>

            <!-- Mobile Menu -->
            <div class="absolute right-0 mt-2 w-48 bg-black flex flex-col space-y-3 p-3 rounded-lg opacity-0 scale-95 transform transition-all duration-300 peer-checked:opacity-100 peer-checked:scale-100 peer-checked:translate-y-0">
                <a href="index.php" class="px-3 py-2 hover:text-green-400 transition font-medium">Inicio</a>
                <a href="#instalaciones" class="px-3 py-2 hover:text-green-400 transition font-medium">Instalaciones</a>
                <a href="#contacto" class="px-3 py-2 hover:text-green-400 transition font-medium">Contacto</a>

                <?php if (isset($_SESSION['customer_id'])): ?>
                    <a href="customers.php" class="px-3 py-2 hover:text-green-400 transition font-medium">Mi cuenta</a>
                    <a href="admin/includes/logout.php" class="px-3 py-2 hover:text-red-400 transition font-medium">Cerrar sesión</a>
                <?php else: ?>
                    <button id="openAccountModalMobile" class="w-full bg-green-600 hover:bg-green-500 px-4 py-2 rounded-lg font-medium transition shadow-lg mt-2">Iniciar sesión</button>
                <?php endif; ?>
            </div>
        </div>

    </div>
</nav>

<!-- Modal Login / Registro -->
<div id="accountModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 transition-opacity duration-300">
    <div class="bg-white rounded-2xl shadow-2xl w-11/12 max-w-md p-6 relative transform scale-95 transition-transform duration-300">
        <!-- Cerrar -->
        <button id="closeModal" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-2xl font-bold">&times;</button>
        <h2 class="text-2xl font-bold text-center mb-4 text-green-600">Bienvenido</h2>

        <!-- Tabs -->
        <div class="flex justify-around mb-6 border-b-2 border-gray-200">
        <button id="loginTab"
            class="font-semibold border-b-2 pb-2 text-green-600 border-green-600 transition">
            Iniciar sesión
        </button>
        <button id="registerTab"
            class="font-semibold border-b-2 pb-2 text-gray-600 border-gray-300 transition">
            Registrarse
        </button>
        </div>



        <!-- Login -->
        <div id="loginContent">
            <form action="customers_back/login_process.php" method="POST" class="space-y-4">
                <input type="email" name="email" placeholder="Correo electrónico" class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-green-400" required>
                <input type="password" name="password" placeholder="Contraseña" class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-green-400" required>
                <button type="submit" class="w-full bg-green-600 hover:bg-green-500 py-3 rounded-xl text-white font-semibold transition shadow-md hover:shadow-lg">Iniciar sesión</button>
            </form>
        </div>

        <!-- Registro -->
        <div id="registerContent" class="hidden">
            <form action="customers_back/register_process.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="email" name="email" placeholder="Correo Electronico" class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-green-400" required>
                <input type="password" name="password" placeholder="Contraseña" class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-green-400" required>
                <input type="text" name="full_name" placeholder="Nombre completo" class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-green-400" required>
                <input type="text" name="phone" placeholder="Teléfono" class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-green-400" required>
                <input type="file" name="profile_photo" accept="image/*" class="w-full border p-2 rounded-xl">
                <button type="submit" class="w-full bg-green-600 hover:bg-green-500 py-3 rounded-xl text-white font-semibold transition shadow-md hover:shadow-lg">Crear cuenta</button>
            </form>
        </div>
    </div>
</div>

<!-- JS seguro -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById("accountModal");
    const openButtons = [
        document.getElementById("openAccountModal"),
        document.getElementById("openAccountModalMobile")
    ];
    const closeModal = document.getElementById("closeModal");
    const loginTab = document.getElementById("loginTab");
    const registerTab = document.getElementById("registerTab");
    const loginContent = document.getElementById("loginContent");
    const registerContent = document.getElementById("registerContent");

    // Abrir modal
    openButtons.forEach(btn => {
        if(btn) {
            btn.addEventListener("click", () => {
                if(modal) {
                    modal.classList.remove("hidden");
                    setTimeout(() => modal.classList.add("opacity-100"), 10);
                }
            });
        }
    });

    // Cerrar modal
    if(closeModal && modal){
        closeModal.addEventListener("click", () => {
            modal.classList.remove("opacity-100");
            setTimeout(() => modal.classList.add("hidden"), 300);
        });
    }

    // Tabs
    if (loginTab && registerTab && loginContent && registerContent) {
    const setActive = (active, inactive, show, hide) => {
        active.classList.add("text-green-600", "border-green-600");
        active.classList.remove("text-gray-600");
        inactive.classList.remove("text-green-600", "border-green-600");
        inactive.classList.add("text-gray-600");
        show.classList.remove("hidden");
        hide.classList.add("hidden");
    };

    // Estado inicial
    setActive(loginTab, registerTab, loginContent, registerContent);

    loginTab.onclick = () =>
        setActive(loginTab, registerTab, loginContent, registerContent);
    registerTab.onclick = () =>
        setActive(registerTab, loginTab, registerContent, loginContent);
    }
});


document.addEventListener('DOMContentLoaded', function () {
    const logo = document.getElementById('club-logo');
    const target = document.getElementById('instalaciones');

    // Si el logo no existe, no hacemos nada
    if (!logo) return;

    // Si la sección #instalaciones no está presente, mostramos el logo siempre
    if (!target) {
        logo.style.opacity = 1;
        logo.style.transform = 'translateY(0)';
        return;
    }

    function checkScroll() {
        const rect = target.getBoundingClientRect();
        const windowHeight = window.innerHeight;

        // Definimos un rango en el que el logo pasa de invisible a visible
        const fadeStart = windowHeight * 0.2;  // cuando la sección empieza a acercarse
        const fadeEnd = windowHeight * 0.8;    // cuando ya está visible

        // Calcula el progreso entre 0 y 1
        const distance = rect.top;
        let progress = 1 - (distance - fadeStart) / (fadeEnd - fadeStart);
        progress = Math.min(Math.max(progress, 0), 1); // limitar entre 0 y 1

        // Aplica opacidad y desplazamiento gradual
        logo.style.opacity = progress;
        logo.style.transform = `translateY(${(1 - progress) * 16}px)`; // 16px ≈ translate-y-4
    }

    window.addEventListener('scroll', checkScroll);
    checkScroll(); // ejecutar una vez al cargar
});
</script>
