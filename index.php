<?php include 'includes/conn.php'; ?>
<?php include 'includes/header.php'; ?>
    <link rel="stylesheet" href="assets/css/index.css">
</head>
<body class="bg-gray-50 transition-colors duration-300">
    <?php include 'includes/navbar.php'; ?>
    <header class="hero-image-background py-20 -mt-[65px] h-[70vh] flex items-center justify-center">
        <div class="container mx-auto px-4 text-center hero-content pt-20">
             <img src="assets/img/escudo.png" alt="Escudo C. S. y D. P." class="mx-auto mb-6 w-28 h-28 object-contain rounded-full bg-white p-2 shadow-lg relative z-30">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 text-shadow-lg">Club Social y Deportivo Patagones</h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto font-semibold text-shadow-lg">Tu espacio multideportivo en Carmen de Patagones</p>
            <a href="#contacto" class="bg-green-600 hover:bg-green-500 text-white px-8 py-3 rounded-lg font-bold text-lg transition inline-block shadow-xl">
                Ver Instalaciones
            </a>
        </div>
    </header>

    <?php
    // Traer categorías activas para los filtros
    $stmt = $conn->prepare("SELECT id, name FROM categories ORDER BY name ASC");
    $stmt->execute();
    $categories = $stmt->fetchAll();

    // Traer todos los espacios con su categoría y subcategoría
    $stmt2 = $conn->prepare("
        SELECT s.id, s.name AS space_name, s.base_price, s.image, s.category_id, c.name AS category_name
        FROM spaces s
        JOIN categories c ON s.category_id = c.id
        WHERE s.is_active = 1
        ORDER BY c.name, s.name
    ");
    $stmt2->execute();
    $spaces = $stmt2->fetchAll();
    ?>

    <section id="instalaciones" class="py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-10 text-gray-800">Nuestros Ambientes y Servicios</h2>
            
            <!-- Botones dinámicos -->
            <div class="flex justify-center space-x-4 mb-10">
                <button class="filter-btn bg-gray-200 hover:bg-gray-300 px-5 py-2 rounded-full font-semibold transition" data-filter="all">Todos</button>
                <?php foreach ($categories as $cat): ?>
                    <button 
                        class="filter-btn bg-gray-200 hover:bg-gray-300 px-5 py-2 rounded-full font-semibold transition" 
                        data-filter="<?= strtolower($cat['name']) ?>"
                    >
                        <?= htmlspecialchars($cat['name']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php foreach ($spaces as $space): 
                    $category_class = strtolower($space['category_name']);
                    $image_path = !empty($space['image']) ? "admin/uploads/img/" . $space['image'] : "https://via.placeholder.com/400x300"; 
                ?>
                    <div class="card bg-white rounded-xl shadow-lg hover:shadow-2xl transition duration-300 card-hover" data-category="<?= $category_class ?>">
                        <img src="<?= $image_path ?>" alt="<?= htmlspecialchars($space['space_name']) ?>" class="rounded-t-xl h-56 w-full object-cover">
                        <div class="p-6">
                            <h4 class="text-2xl font-bold text-gray-800 mb-2"><?= htmlspecialchars($space['space_name']) ?></h4>
                            <span class="inline-block bg-blue-500 text-white text-xs px-3 py-1 rounded-full font-semibold mb-3"><?= htmlspecialchars($space['category_name']) ?></span>
                            <p class="text-gray-600 mb-4">Descripción opcional del espacio aquí.</p>
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-xl font-bold text-secondary">$<?= number_format($space['base_price'], 0, ',', '.') ?> / Hora</span>
                            </div>
                            <button 
                                class="select-facility-btn w-full bg-green-600 hover:bg-green-500 text-white py-2 rounded-lg font-bold transition"
                                data-id="<?= $space['id'] ?>"
                                data-name="<?= htmlspecialchars($space['space_name']) ?>"
                                data-price="<?= $space['base_price'] ?>"
                                data-category="<?= $category_class ?>"
                                data-location="Sector Deportivo"
                            >
                                Reservar
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <div id="login-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-lg p-8 max-w-sm w-full relative">
            <button id="close-modal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600"><i data-feather="x"></i></button>
            <h2 class="text-2xl font-bold mb-4 text-gray-900">Iniciar Sesión</h2>
            </div>
    </div>
    
<?php include 'includes/footer.php'; ?>

    <script>
        document.querySelectorAll('.select-facility-btn').forEach(button => {
            button.addEventListener('click', () => {
                const facilityData = {
                    id: button.getAttribute('data-id'),
                    name: button.getAttribute('data-name'),
                    price: button.getAttribute('data-price'),
                    category: button.getAttribute('data-category'),
                    location: button.getAttribute('data-location')
                };
                
                localStorage.setItem('selectedFacility', JSON.stringify(facilityData));
                window.location.href = 'turnos.php';
            });
        });

        const loginBtn = document.getElementById('login-btn');
        const loginModal = document.getElementById('login-modal');
        const closeModal = document.getElementById('close-modal');
        if(loginBtn && loginModal && closeModal) {
            loginBtn.addEventListener('click', () => loginModal.classList.remove('hidden'));
            closeModal.addEventListener('click', () => loginModal.classList.add('hidden'));
        }

        const filterBtns = document.querySelectorAll('.filter-btn');
        const cards = document.querySelectorAll('.card');
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => {
                    b.classList.remove('active', 'bg-primary', 'text-white');
                    b.classList.add('bg-gray-200');
                });
                btn.classList.add('active', 'bg-primary', 'text-white');
                btn.classList.remove('bg-gray-200');
                
                const filter = btn.getAttribute('data-filter');
                cards.forEach(card => {
                    card.style.display = (filter === 'all' || card.getAttribute('data-category') === filter) ? 'block' : 'none';
                });
            });
        });

        feather.replace();
        
// --- LÓGICA DE NAVBAR CON OPACIDAD GRADUAL (FADING) ---
document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.querySelector('nav');
    
    // Distancia de scroll en la que el navbar alcanza opacidad total (Ajusta a 250 en index.html, 150 en otros)
    const maxScroll = 100; // O 150 en checkout.html y turnos.html
    
    const scrollHandler = () => {
        const scrollY = window.scrollY;
        
        // Calcula la opacidad entre 0 y 1.
        let opacity = Math.min(1, scrollY / maxScroll);
        
        // CAMBIO CLAVE: Usamos rgb(0, 0, 0) para NEGRO en lugar de rgb(59, 130, 246) para azul.
        navbar.style.backgroundColor = `rgba(0, 0, 0, ${opacity})`;
        
        // Muestra la sombra solo cuando la opacidad es casi completa (ej: 90% o más)
        if (opacity > 0.9) {
            navbar.classList.add('shadow-lg');
            // Opcional: Si el texto del navbar es blanco y quieres que cambie al final:
            // navbar.classList.remove('text-white'); 
            // navbar.classList.add('text-gray-900');
        } else {
            navbar.classList.remove('shadow-lg');
            // Aseguramos que el texto sea blanco cuando está transparente para que se vea sobre el banner
            navbar.classList.add('text-white'); 
        }
    };
    
    // Ejecutar al inicio y escuchar el evento de scroll
    scrollHandler(); 
    window.addEventListener('scroll', scrollHandler);
});

    // Seleccionamos todos los botones con la clase "filter-btn"
    const botones = document.querySelectorAll(".filter-btn");

    botones.forEach(boton => {
        boton.addEventListener("click", function () {
            // Primero quitamos la clase activa (verde) de todos
            botones.forEach(b => {
                b.classList.remove("bg-green-500", "text-white");
                b.classList.add("bg-gray-200", "text-black");
            });

            // Luego activamos el botón clickeado
            this.classList.remove("bg-gray-200", "text-black");
            this.classList.add("bg-green-500", "text-white");
        });
    });

    </script>
</body>
</html>