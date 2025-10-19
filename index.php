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
    // Traer categorías activas (o todas si querés)
    $stmt = $conn->prepare("SELECT id, name FROM categories ORDER BY name ASC");
    $stmt->execute();
    $categories = $stmt->fetchAll();

    // Traer todos los espacios con su categoría y subcategoría
    $stmt2 = $conn->prepare("
        SELECT s.id, s.name AS space_name, s.base_price, s.image, s.category_id, s.subcategory_id, s.is_active, c.name AS category_name, sc.name AS subcategory_name
        FROM spaces s
        JOIN categories c ON s.category_id = c.id
        LEFT JOIN subcategories sc ON s.subcategory_id = sc.id
        ORDER BY c.name, sc.name, s.name
    ");
    $stmt2->execute();
    $spaces = $stmt2->fetchAll();
    ?>

    <section id="instalaciones" class="py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-10 text-gray-800">Nuestros Ambientes y Servicios</h2>
            
            <!-- Botones dinámicos -->
            <div class="flex justify-center space-x-4 mb-10 flex-wrap">
                <button class="filter-btn bg-gray-200 hover:bg-gray-300 px-5 py-2 rounded-full font-semibold transition" data-filter="all">Todos</button>
                <?php foreach ($categories as $cat): ?>
                    <button 
                        class="filter-btn bg-gray-200 hover:bg-gray-300 px-5 py-2 rounded-full font-semibold transition" 
                        data-filter="cat-<?= $cat['id'] ?>"
                    >
                        <?= htmlspecialchars($cat['name']) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php foreach ($spaces as $space):
                    $category_class = "cat-".$space['category_id'];
                    $image_path = !empty($space['image']) ? "admin/" . $space['image'] : "https://via.placeholder.com/400x300";
                ?>
                    <div class="card bg-white rounded-xl shadow-lg hover:shadow-2xl transition duration-300 card-hover <?= $category_class ?> <?= $space['is_active'] ? '' : 'opacity-50' ?>" data-category="<?= $category_class ?>">
                        <img src="<?= $image_path ?>" alt="<?= htmlspecialchars($space['space_name']) ?>" class="rounded-t-xl h-56 w-full object-cover">
                        <div class="p-6">
                            <h4 class="text-2xl font-bold text-gray-800 mb-2"><?= htmlspecialchars($space['space_name']) ?></h4>
                            <span class="inline-block bg-blue-500 text-white text-xs px-3 py-1 rounded-full font-semibold mb-3">
                                <?= htmlspecialchars($space['category_name']) ?>
                                <?= $space['subcategory_name'] ? " / ".htmlspecialchars($space['subcategory_name']) : "" ?>
                            </span>
                            <p class="text-gray-600 mb-4">Descripción opcional del espacio aquí.</p>
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-xl font-bold text-secondary">$<?= number_format($space['base_price'], 0, ',', '.') ?> / Hora</span>
                            </div>
                            <button 
                                class="select-facility-btn w-full <?= $space['is_active'] ? 'bg-green-600 hover:bg-green-500' : 'bg-gray-400 cursor-not-allowed' ?> text-white py-2 rounded-lg font-bold transition"
                                data-id="<?= $space['id'] ?>"
                                data-name="<?= htmlspecialchars($space['space_name']) ?>"
                                data-price="<?= $space['base_price'] ?>"
                                data-category="<?= $category_class ?>"
                                data-location="Sector Deportivo"
                                <?= $space['is_active'] ? '' : 'disabled' ?>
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
document.addEventListener('DOMContentLoaded', () => {

    // --- FILTROS DE ESPACIOS ---
    const filterBtns = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const filter = btn.getAttribute('data-filter');

            // Mostrar/Ocultar tarjetas según filtro
            cards.forEach(card => {
                card.style.display = (filter === 'all' || card.getAttribute('data-category') === filter) ? 'block' : 'none';
            });

            // Estilo activo de botones
            filterBtns.forEach(b => {
                b.classList.remove('active', 'bg-green-500', 'text-white');
                b.classList.add('bg-gray-200', 'text-black');
            });
            btn.classList.add('active', 'bg-green-500', 'text-white');
            btn.classList.remove('bg-gray-200', 'text-black');
        });
    });

    // --- BOTONES DE RESERVA ---
    const selectBtns = document.querySelectorAll('.select-facility-btn');
    selectBtns.forEach(button => {
        button.addEventListener('click', () => {
            if(button.disabled) return; // No hacer nada si el botón está deshabilitado

            const facilityData = {
                id: button.dataset.id,
                name: button.dataset.name,
                price: button.dataset.price,
                category: button.dataset.category,
                location: button.dataset.location
            };

            localStorage.setItem('selectedFacility', JSON.stringify(facilityData));
            window.location.href = 'turnos.php';
        });
    });

    // --- MODAL DE LOGIN ---
    const loginBtn = document.getElementById('login-btn');
    const loginModal = document.getElementById('login-modal');
    const closeModal = document.getElementById('close-modal');
    if(loginBtn && loginModal && closeModal) {
        loginBtn.addEventListener('click', () => loginModal.classList.remove('hidden'));
        closeModal.addEventListener('click', () => loginModal.classList.add('hidden'));
    }

    // --- NAVBAR OPACIDAD GRADUAL ---
    const navbar = document.querySelector('nav');
    const maxScroll = 100; // Ajusta según necesidad

    const scrollHandler = () => {
        const scrollY = window.scrollY;
        let opacity = Math.min(1, scrollY / maxScroll);
        navbar.style.backgroundColor = `rgba(0, 0, 0, ${opacity})`;

        if(opacity > 0.9){
            navbar.classList.add('shadow-lg');
            navbar.classList.remove('text-white');
        } else {
            navbar.classList.remove('shadow-lg');
            navbar.classList.add('text-white');
        }
    };
    scrollHandler(); // Inicial
    window.addEventListener('scroll', scrollHandler);

    // --- Feather Icons ---
    if(typeof feather !== 'undefined') feather.replace();

});
</script>
</body>
</html>