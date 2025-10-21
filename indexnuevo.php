<?php include 'includes/conn.php'; ?>
<?php include 'includes/header.php'; ?>

<body class="bg-gray-50">

    <?php include 'includes/navbar.php'; ?>

    <!-- Hero Section with Floating Effect -->
    <header class="hero-image-background py-20 h-screen flex items-center justify-center relative overflow-hidden" id="vanta-bg">
        <div class="container mx-auto px-4 text-center relative z-10">
            <img src="http://static.photos/sport/200x200/1" alt="Escudo C. S. y D. P." class="mx-auto mb-6 w-28 h-28 object-contain rounded-full bg-white p-2 shadow-lg floating">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 text-white text-shadow-lg">Club Social y Deportivo Patagones</h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto font-semibold text-white text-shadow-lg">Pasión por el deporte y la comunidad</p>
            <a href="#instalaciones" class="bg-green-600 hover:bg-green-700 text-white px-8 py-4 rounded-lg font-bold text-lg transition inline-block shadow-xl hover:shadow-2xl">
                Descubre nuestras instalaciones
            </a>
        </div>
        <div class="scroll-down">
            <i data-feather="chevron-down" class="text-white w-10 h-10 animate-bounce"></i>
        </div>
    </header>

    <?php
    include 'includes/conn.php';

    // Obtener categorías
    $categories_stmt = $conn->query("SELECT id, name FROM categories");
    $categories = $categories_stmt->fetchAll(PDO::FETCH_ASSOC);

    // Obtener espacios con su categoría (sin columnas inexistentes)
    $spaces_stmt = $conn->query("
        SELECT 
            s.id, 
            s.name, 
            s.base_price, 
            s.image, 
            c.name AS category_name
        FROM spaces s
        JOIN categories c ON s.category_id = c.id
    ");
    $spaces = $spaces_stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <!-- Facilities Section -->
    <section id="instalaciones" class="py-20 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-6 text-gray-800">Nuestras Instalaciones</h2>
            <p class="text-xl text-center text-gray-600 mb-12 max-w-3xl mx-auto">
                Espacios diseñados para la práctica deportiva, eventos sociales y alojamiento de delegaciones
            </p>

            <!-- Filtros dinámicos -->
            <div class="flex justify-center space-x-4 mb-12 overflow-x-auto pb-2">
                <button class="filter-btn bg-green-600 text-white px-5 py-2 rounded-full font-semibold transition shadow-md hover:bg-green-700 whitespace-nowrap" data-filter="all">
                    Todos
                </button>
                <?php foreach ($categories as $cat): ?>
                    <button class="filter-btn bg-gray-200 hover:bg-gray-300 px-5 py-2 rounded-full font-semibold transition shadow-md whitespace-nowrap"
                            data-filter="<?= strtolower($cat['name']) ?>">
                        <?= htmlspecialchars($cat['name']) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Cards dinámicas -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($spaces as $space): ?>
                    <?php
                        // Ruta a la imagen del espacio
                        $imagePath = !empty($space['image'])
                            ? "admin/uploads/spaces/" . htmlspecialchars($space['image'])
                            : "assets/img/no-image.jpg"; // Imagen por defecto si falta
                    ?>
                    <div class="card bg-white rounded-xl shadow-lg overflow-hidden transition duration-300 card-hover"
                        data-category="<?= strtolower($space['category_name']) ?>">
                        
                        <div class="relative overflow-hidden h-64">
                            <img src="<?= $imagePath ?>"
                                alt="<?= htmlspecialchars($space['name']) ?>"
                                class="w-full h-full object-cover transition duration-500 hover:scale-110">
                            
                            <?php if (rand(0, 1)): ?>
                                <div class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-xs font-bold">
                                    <?= rand(0, 1) ? 'Popular' : 'Nuevo' ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="p-6">
                            <h4 class="text-2xl font-bold text-gray-800 mb-2"><?= htmlspecialchars($space['name']) ?></h4>

                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="inline-block bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full font-semibold">
                                    <?= htmlspecialchars($space['category_name']) ?>
                                </span>
                                <span class="inline-block bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full font-semibold">
                                    Reservas Online
                                </span>
                                <span class="inline-block bg-purple-100 text-purple-800 text-xs px-3 py-1 rounded-full font-semibold">
                                    Disponible
                                </span>
                            </div>

                            <p class="text-gray-600 mb-4">
                                <?= "Un espacio ideal para tus actividades deportivas o recreativas." ?>
                            </p>

                            <div class="flex justify-between items-center mb-4">
                                <span class="text-xl font-bold text-green-600">
                                    $<?= number_format($space['base_price'], 0, ',', '.') ?> / Hora
                                </span>
                                <div class="flex items-center text-yellow-400">
                                    <?php for ($i = 0; $i < 5; $i++): ?>
                                        <i data-feather="star" class="w-4 h-4 fill-current"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>

                            <a href="turnos.php?space_id=<?= $space['id'] ?>"
                            class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-bold transition flex items-center justify-center space-x-2 text-center"
                            role="button">
                                <i data-feather="calendar" class="w-4 h-4"></i>
                                <span>Reservar ahora</span>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>


    <!-- Stats Section -->
    <section class="py-16 bg-green-700 text-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div class="p-6">
                    <div class="text-5xl font-bold mb-2" id="membersCount">0</div>
                    <div class="text-xl">Socios activos</div>
                </div>
                <div class="p-6">
                    <div class="text-5xl font-bold mb-2" id="fieldsCount">0</div>
                    <div class="text-xl">Canchas disponibles</div>
                </div>
                <div class="p-6">
                    <div class="text-5xl font-bold mb-2" id="eventsCount">0</div>
                    <div class="text-xl">Eventos mensuales</div>
                </div>
                <div class="p-6">
                    <div class="text-5xl font-bold mb-2" id="yearsCount">0</div>
                    <div class="text-xl">Años de historia</div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/index.js"></script>
</body>
</html>