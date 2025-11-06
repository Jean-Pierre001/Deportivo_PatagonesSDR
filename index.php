<?php include 'includes/conn.php'; ?>
<?php include 'includes/header.php'; ?>

<body class="bg-gray-50">

    <?php include 'includes/navbar.php'; ?>

    <!-- Hero Section -->
    <header class="py-20 h-screen flex items-center justify-center relative overflow-hidden">
        <div class="absolute inset-0">
            <img src="assets/img/bannerweb.png" alt="Banner del club"
                class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/40"></div> <!-- Oscurece un poco el fondo -->
        </div>
        <div class="container mx-auto px-4 text-center relative z-10">
            <img src="assets/img/escudo.png" alt="Escudo C. S. y D. P." 
                 class="mx-auto mb-6 w-28 h-28 object-contain rounded-full bg-white p-2 shadow-lg floating">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 text-white text-shadow-lg">
                Club Social y Deportivo Patagones
            </h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto font-semibold text-white text-shadow-lg">
                Pasión por el deporte y la comunidad
            </p>
            <a href="#instalaciones" 
               class="bg-green-600 hover:bg-green-500 text-white px-8 py-4 rounded-lg font-bold text-lg transition inline-block shadow-xl hover:shadow-2xl">
                Descubre nuestras instalaciones
            </a>
        </div>
        <div class="scroll-down">
            <i data-feather="chevron-down" class="text-white w-10 h-10 animate-bounce"></i>
        </div>
    </header>

    <?php
    // Obtener categorías
    $categories_stmt = $conn->query("SELECT id, name FROM categories");
    $categories = $categories_stmt->fetchAll(PDO::FETCH_ASSOC);

    // Obtener espacios con descripción e información completa
    $spaces_stmt = $conn->query("
        SELECT 
            s.id, 
            s.name, 
            s.base_price, 
            s.image, 
            s.description,
            s.is_active,
            c.name AS category_name
        FROM spaces s
        JOIN categories c ON s.category_id = c.id
    ");
    $spaces = $spaces_stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <!-- Instalaciones -->
    <section id="instalaciones" class="py-20 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-6 text-gray-800">Nuestras Instalaciones</h2>
            <p class="text-xl text-center text-gray-600 mb-12 max-w-3xl mx-auto">
                Espacios diseñados para la práctica deportiva, eventos sociales y alojamiento de delegaciones
            </p>

            <!-- Filtros -->
            <div class="flex justify-center md:justify-center space-x-2 sm:space-x-3 md:space-x-4 mb-8 overflow-x-auto pb-2 px-2 sm:px-4 scrollbar-hide">
                <button class="filter-btn bg-green-600 text-white 
                    px-3 py-1.5 text-sm   <!-- tamaño móvil -->
                    md:px-5 md:py-2 md:text-base  <!-- tamaño escritorio -->
                    rounded-full font-semibold transition shadow-md whitespace-nowrap flex-shrink-0" 
                    data-filter="all">
                    Todos
                </button>
                <?php foreach ($categories as $cat): ?>
                    <button class="filter-btn bg-gray-200 hover:bg-gray-300 
                        px-3 py-1.5 text-sm   <!-- tamaño móvil -->
                        md:px-5 md:py-2 md:text-base  <!-- tamaño escritorio -->
                        rounded-full font-semibold transition shadow-md whitespace-nowrap flex-shrink-0"
                        data-filter="<?= strtolower($cat['name']) ?>">
                        <?= htmlspecialchars($cat['name']) ?>
                    </button>
                <?php endforeach; ?>
            </div>


            <!-- Tarjetas -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($spaces as $space): ?>
                    <?php
                        $imagePath = !empty($space['image'])
                            ? "admin/" . htmlspecialchars($space['image'])
                            : "assets/img/no-image.jpg";
                        $isActive = (bool)$space['is_active'];
                    ?>
                    <div class="card bg-white rounded-xl shadow-lg overflow-hidden transition duration-300 card-hover"
                         data-category="<?= strtolower($space['category_name']) ?>">
                        
                        <div class="relative overflow-hidden h-64">
                            <img src="<?= $imagePath ?>"
                                 alt="<?= htmlspecialchars($space['name']) ?>"
                                 class="w-full h-full object-cover transition duration-500 hover:scale-110 <?= !$isActive ? 'opacity-60 grayscale' : '' ?>">
                            
                            <?php if (!$isActive): ?>
                                <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                                    <span class="text-white font-bold text-lg uppercase tracking-wide">No disponible</span>
                                </div>
                            <?php elseif (rand(0, 1)): ?>
                                <div class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-xs font-bold">
                                    <?= rand(0, 1) ? 'Popular' : 'Nuevo' ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="p-6">
                            <h4 class="text-2xl font-bold text-gray-800 mb-2">
                                <?= htmlspecialchars($space['name']) ?>
                            </h4>

                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="inline-block bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full font-semibold">
                                    <?= htmlspecialchars($space['category_name']) ?>
                                </span>
                            </div>

                            <p class="text-gray-600 mb-4">
                                <?= !empty($space['description']) 
                                    ? htmlspecialchars($space['description']) 
                                    : "Un espacio ideal para tus actividades deportivas o recreativas." ?>
                            </p>

                            <div class="flex justify-between items-center mb-4">
                                <span class="text-xl font-bold <?= $isActive ? 'text-green-600' : 'text-gray-400' ?>">
                                    $<?= number_format($space['base_price'], 0, ',', '.') ?> / Hora
                                </span>
                            </div>

                            <?php if ($isActive): ?>
                                <a href="shifts.php?space_id=<?= $space['id'] ?>"
                                   class="w-full bg-green-600 hover:bg-green-500 text-white py-3 rounded-lg font-bold transition flex items-center justify-center space-x-2 text-center"
                                   role="button">
                                    <i data-feather="calendar" class="w-4 h-4"></i>
                                    <span>Reservar ahora</span>
                                </a>
                            <?php else: ?>
                                <button disabled
                                    class="w-full bg-gray-400 text-white py-3 rounded-lg font-bold cursor-not-allowed flex items-center justify-center space-x-2">
                                    <i data-feather="slash" class="w-4 h-4"></i>
                                    <span>No disponible</span>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.card');

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const filter = btn.dataset.filter;

            // Filtrar tarjetas
            cards.forEach(card => {
                const category = card.dataset.category;
                if (filter === 'all' || category === filter) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        });
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const filterButtons = document.querySelectorAll('.filter-btn');

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Quitar el color verde de todos
            filterButtons.forEach(btn => {
                btn.classList.remove('bg-green-600', 'hover:bg-green-500', 'text-white');
                btn.classList.add('bg-gray-200', 'hover:bg-gray-300', 'text-gray-800');
            });

            // Agregar el color verde al seleccionado
            button.classList.remove('bg-gray-200', 'hover:bg-gray-300', 'text-gray-800');
            button.classList.add('bg-green-600', 'hover:bg-green-500', 'text-white');
        });
    });
});

document.addEventListener("DOMContentLoaded", () => {
  const scrollDown = document.querySelector(".scroll-down");
  const target = document.querySelector("#instalaciones");

  if (scrollDown && target) {
    scrollDown.addEventListener("click", (e) => {
      e.preventDefault();

      const targetPosition = target.getBoundingClientRect().top + window.scrollY;
      const startPosition = window.scrollY;
      const distance = targetPosition - startPosition;
      const scrollDuration = 1000; // 🔹 duración en milisegundos (más alto = más lento)
      let start = null;

      // Curva easeInOutQuad — acelera y desacelera suavemente
      function easeInOutQuad(t) {
        return t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2;
      }

      function smoothScroll(timestamp) {
        if (!start) start = timestamp;
        const progress = (timestamp - start) / scrollDuration;
        const eased = easeInOutQuad(Math.min(progress, 1));

        window.scrollTo(0, startPosition + distance * eased);

        if (progress < 1) {
          requestAnimationFrame(smoothScroll);
        }
      }

      requestAnimationFrame(smoothScroll);
    });
  }
});

</script>

