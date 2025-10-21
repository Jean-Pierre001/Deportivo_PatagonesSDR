
    document.addEventListener("DOMContentLoaded", () => {
        const buttons = document.querySelectorAll(".filter-btn");
        const cards = document.querySelectorAll(".card");

        buttons.forEach(btn => {
            btn.addEventListener("click", () => {
                const filter = btn.getAttribute("data-filter");

                buttons.forEach(b => b.classList.remove("bg-green-600", "text-white"));
                buttons.forEach(b => b.classList.add("bg-gray-200"));
                btn.classList.add("bg-green-600", "text-white");

                cards.forEach(card => {
                    if (filter === "all" || card.dataset.category === filter) {
                        card.classList.remove("hidden");
                    } else {
                        card.classList.add("hidden");
                    }
                });
            });
        });
    });

// 1. Inicialización de Librerías (Feather Icons y Vanta.js)
    // Se ejecuta inmediatamente.
    feather.replace();

    // VANTA.js GLOBE
    VANTA.GLOBE({
        el: "#vanta-bg",
        mouseControls: true,
        touchControls: true,
        gyroControls: false,
        minHeight: 200.00,
        minWidth: 200.00,
        scale: 1.00,
        scaleMobile: 1.00,
        color: 0x3a7a3a, // Tono de verde
        backgroundColor: 0x0,
        size: 0.8
    });

    // 2. Funcionalidades DOM (Se ejecutan al cargar la página)
    document.addEventListener('DOMContentLoaded', () => {
        
        // --- Navbar Scroll Effect ---
        const navbar = document.getElementById('mainNav');
        const heroSection = document.querySelector('header');
        let lastScroll = 0;
        const scrollThreshold = 100; // Distancia para iniciar el efecto de ocultar/mostrar
        
        const updateNavbar = () => {
            const currentScroll = window.pageYOffset;
            const heroHeight = heroSection.offsetHeight;

            // 1. Si está por encima del hero: Siempre oculta (clase nav-hidden)
            if (currentScroll < heroHeight) {
                // Si estamos en la parte superior, oculta la barra
                if (currentScroll <= scrollThreshold) {
                    navbar.classList.add('nav-hidden');
                    navbar.classList.remove('nav-visible', 'nav-always-visible');
                } else {
                    // Si nos desplazamos hacia abajo o arriba, aplica el efecto nav-hidden/nav-visible
                    if (currentScroll > lastScroll) {
                        // Desplazamiento hacia abajo: Ocultar
                        navbar.classList.remove('nav-visible');
                        navbar.classList.add('nav-hidden');
                    } else {
                        // Desplazamiento hacia arriba: Mostrar
                        navbar.classList.remove('nav-hidden');
                        navbar.classList.add('nav-visible');
                    }
                }
            } else {
                // 2. Si pasó la altura del hero: Siempre visible (clase nav-always-visible)
                navbar.classList.remove('nav-hidden', 'nav-visible');
                navbar.classList.add('nav-always-visible');
            }

            lastScroll = currentScroll;
        };

        window.addEventListener('scroll', updateNavbar);
        updateNavbar(); // Ejecutar una vez al cargar para establecer el estado inicial

        // --- Mobile Menu Toggle ---
        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const mobileMenu = document.getElementById('mobileMenu');
        const hamburger = mobileMenuButton.querySelector('.hamburger'); // Mejor selección
        
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('open');
            hamburger.classList.toggle('active');
        });

        // --- Filter Functionality ---
        const filterBtns = document.querySelectorAll('.filter-btn');
        const cards = document.querySelectorAll('.card');
        
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const filter = btn.getAttribute('data-filter');

                // Cambiar el estilo de los botones
                filterBtns.forEach(b => {
                    b.classList.remove('bg-green-600', 'text-white', 'hover:bg-green-700');
                    b.classList.add('bg-gray-200', 'hover:bg-gray-300');
                });
                btn.classList.add('bg-green-600', 'text-white', 'hover:bg-green-700');
                btn.classList.remove('bg-gray-200', 'hover:bg-gray-300');
                
                // Mostrar/Ocultar tarjetas
                cards.forEach(card => {
                    // Aplicamos transición de opacidad y luego display: none para un efecto suave
                    if (filter === 'all' || card.getAttribute('data-category') === filter) {
                        card.style.display = 'block';
                        setTimeout(() => card.style.opacity = '1', 10);
                    } else {
                        card.style.opacity = '0';
                        setTimeout(() => card.style.display = 'none', 300); // 300ms es la duración de 'card-hover'
                    }
                });
            });
        });
        
        // --- Animated Counters (FIXED Logic) ---
        // Se establecen valores por defecto para los contadores que no tienen data-target
        const counterData = {
            'membersCount': 2500,
            'fieldsCount': 12,
            'eventsCount': 35,
            'yearsCount': 50
        };

        let animationStarted = false; // Flag para asegurar que solo se anime una vez

        function animateCounter(element, target) {
            const duration = 1500; // Duración de 1.5 segundos
            const startTime = performance.now();

            function step(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1); // Clamp entre 0 y 1
                const currentValue = Math.floor(progress * target);

                element.innerText = currentValue.toLocaleString('es-AR');

                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    element.innerText = target.toLocaleString('es-AR');
                }
            }
            requestAnimationFrame(step);
        }

        // Intersection Observer para iniciar la animación de los contadores cuando estén visibles
        const counterObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !animationStarted) {
                    animationStarted = true;
                    Object.keys(counterData).forEach(id => {
                        const el = document.getElementById(id);
                        if (el) {
                            animateCounter(el, counterData[id]);
                        }
                    });
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        const statsSection = document.querySelector('.bg-green-700');
        if (statsSection) {
            counterObserver.observe(statsSection);
        }

        // --- Smooth Scrolling ---
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
                
                // Cerrar el menú móvil si está abierto después de la navegación
                if (mobileMenu.classList.contains('open')) {
                    mobileMenu.classList.remove('open');
                    hamburger.classList.remove('active');
                }
            });
        });
    });
