 <?php include 'includes/header.php'; ?>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // Usamos el verde de tu indexnuevo como Primary
                        primary: '#10B981', 
                        secondary: '#3B82F6', 
                    }
                }
            }
        }
    </script>
    
    <style>
        /* --- ESTILOS DE LA CABECERA (Header) --- */
        .hero-image-background {
            /* Usar imagen de fondo y hacerlo lo suficientemente alto */
            background-image: url('http://static.photos/sport/1200x630/42'); /* Imagen de ejemplo */
            background-size: cover;
            background-position: center;
            position: relative;
            padding-top: 6rem; /* Espacio para el Navbar */
            padding-bottom: 3rem;
        }
        .hero-image-background::before {
            /* Overlay de degradado para oscurecer y hacer el texto legible */
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.5) 0%, rgba(0, 0, 0, 0.8) 100%);
        }
        .header-content {
            position: relative;
            z-index: 10;
        }
    
        /* --- Estilos de Slots y Calendario (se mantienen) --- */
        .time-slot {
            transition: all 0.2s ease;
        }
        .time-slot.selected {
            background-color: #10B981; /* primary - verde */
            color: white;
            border-color: #059669;
        }
        .time-slot.unavailable {
            background-color: #FECACA;
            color: #B91C1C;
            cursor: not-allowed;
        }
        
        .day {
            min-height: 40px; 
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .day.selected-day {
            background-color: #D1FAE5; /* green-100 */
            color: #047857; /* green-700 */
        }
        .day.active-day {
            background-color: #10B981; /* primary - verde */
            color: white;
            box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.3);
        }
        
        .step-indicator {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #D1D5DB; /* gray-300 */
            color: white;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .step-indicator.active {
            background-color: #10B981; /* primary - green */
        }
        
    </style>
</head>

<body class="bg-gray-50"> 
    
    <?php include 'includes/navbar.php'; ?>        

    <header class="hero-image-background">
        <div class="container mx-auto px-4 header-content">
            <h1 id="facility-name-header" class="text-4xl md:text-5xl font-extrabold mb-2 text-white text-shadow-lg">Canchas de Fútbol</h1>
            <p class="text-gray-200 text-xl font-light">Reserva tu espacio, juega con amigos o entrena para el torneo.</p>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-8">
                
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="step-indicator active">1</div>
                        <h2 class="text-2xl font-bold text-gray-800">Selecciona la(s) Fecha(s)</h2>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 border rounded-lg mb-4 cursor-pointer hover:bg-gray-50 transition" id="show-calendar-btn">
                        <span class="text-gray-700 font-medium" id="calendar-display-text">Toca para seleccionar</span>
                        <i data-feather="calendar" class="text-gray-500 w-5 h-5"></i>
                    </div>

                    <div class="calendar-container">
                        <div class="border rounded-lg p-4 bg-gray-50">
                            <div class="flex justify-between items-center mb-4">
                                <button id="prev-month-btn" class="p-2 rounded-full hover:bg-gray-200 transition">
                                    <i data-feather="arrow-left" class="w-5 h-5"></i>
                                </button>
                                <span id="current-month-year" class="text-lg font-semibold text-gray-800">Octubre 2025</span>
                                <button id="next-month-btn" class="p-2 rounded-full hover:bg-gray-200 transition">
                                    <i data-feather="arrow-right" class="w-5 h-5"></i>
                                </button>
                            </div>
                            <div class="grid grid-cols-7 gap-1 text-center text-sm font-medium text-gray-500 mb-2">
                                <span>Dom</span>
                                <span>Lun</span>
                                <span>Mar</span>
                                <span>Mié</span>
                                <span>Jue</span>
                                <span>Vie</span>
                                <span>Sáb</span>
                            </div>
                            <div id="calendar-days" class="grid grid-cols-7 gap-1">
                                </div>
                        </div>
                    </div>
                </div>

                <div id="time-selection-area" class="bg-white p-6 rounded-xl shadow-lg" style="display: none;">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-4">
                            <div class="step-indicator">2</div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">Horario para <span id="selected-date-display" class="text-primary">Fecha</span></h2>
                                <p id="facility-type-display" class="text-sm text-gray-500 mt-1">Reserva por Bloques de 1 hora</p>
                            </div>
                        </div>
                        <button id="clear-selection-btn" disabled class="text-sm text-red-500 hover:text-red-700 disabled:opacity-50 transition">
                            Limpiar selección del día
                        </button>
                    </div>

                    <div id="time-slots" class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        </div>
                </div>
                
                <div id="futbol-albergue-extras" class="bg-white p-6 rounded-xl shadow-lg" style="display: none;">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="step-indicator">3</div>
                        <h2 class="text-2xl font-bold text-gray-800">Servicios Adicionales</h2>
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="quincho-hours-select" class="block text-gray-700 font-medium mb-2">Uso de Quincho (Horas)</label>
                            <select id="quincho-hours-select" class="w-full border-gray-300 rounded-lg p-3 focus:ring-primary focus:border-primary transition">
                                </select>
                            <p class="text-sm text-gray-500 mt-1">Aplica un costo adicional por hora.</p>
                        </div>
                        
                        <div class="flex items-center">
                            <input id="kitchen-use-checkbox" type="checkbox" class="w-5 h-5 text-primary border-gray-300 rounded focus:ring-primary">
                            <label for="kitchen-use-checkbox" class="ml-3 text-gray-700 font-medium">Uso de Cocina (<span class="font-normal" id="kitchen-price-display">3.000</span>)</label>
                        </div>
                    </div>
                </div>

                <div id="salon-extras" class="bg-white p-6 rounded-xl shadow-lg" style="display: none;">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="step-indicator">3</div>
                        <h2 class="text-2xl font-bold text-gray-800">Servicios Adicionales (Salón)</h2>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <input id="catering-checkbox" type="checkbox" class="w-5 h-5 text-primary border-gray-300 rounded focus:ring-primary">
                            <label for="catering-checkbox" class="ml-3 text-gray-700 font-medium">Servicio de Catering (Costo Fijo: <span class="font-normal" id="catering-price-display">15.000</span>)</label>
                        </div>
                        
                        <div id="allergy-section" style="display: none;">
                            <label for="allergy-text" class="block text-gray-700 font-medium mb-2">Detalles / Alergias Alimentarias</label>
                            <textarea id="allergy-text" rows="2" class="w-full border-gray-300 rounded-lg p-3 focus:ring-primary focus:border-primary transition" placeholder="Ej: 1 persona celíaca, 2 vegetarianos, etc."></textarea>
                        </div>
                    </div>
                </div>

            </div>

            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-xl shadow-2xl sticky top-4 border border-gray-200">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Tu Reserva</h2>
                    
                    <div class="mb-4 text-sm text-gray-600 space-y-1 border-b pb-4">
                        <div class="flex justify-between">
                            <span class="font-medium text-gray-700">Instalación:</span>
                            <span id="selected-facility" class="text-primary font-semibold">Canchas de Fútbol</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium text-gray-700">Total de Días:</span>
                            <span id="total-reservation-days" class="font-semibold">0</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium text-gray-700">Total de Horas/Días:</span>
                            <span id="total-hours" class="font-semibold">0 horas</span>
                        </div>
                    </div>

                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Detalle de Costos</h3>
                    <div id="extras-summary" class="mb-4 space-y-1">
                        <div class="text-gray-500">Aún no has seleccionado turnos.</div>
                    </div>

                    <div class="border-t border-gray-300 pt-4 mt-4">
                        <div class="flex justify-between items-center text-lg font-bold text-gray-800 mb-2">
                            <span>Total a pagar:</span>
                            <span id="total-reservation-price" class="text-primary">$0</span>
                        </div>
                        <div class="flex justify-between items-center text-sm font-semibold text-green-700 mb-4">
                            <span>Seña (30%):</span>
                            <span id="deposit-price">$0</span>
                        </div>
                        
                        <button id="go-to-checkout-btn" disabled class="w-full bg-primary hover:bg-green-700 text-white py-3 rounded-xl font-bold transition-colors shadow-lg disabled:bg-gray-400 disabled:cursor-not-allowed">
                            Continuar al Pago
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="waitlist-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4 shadow-2xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-800">Turno no disponible</h3>
                <button id="cancel-waitlist" class="text-gray-500 hover:text-gray-700">
                    <i data-feather="x"></i>
                </button>
            </div>
            <div class="mb-6">
                <p class="text-gray-700 mb-3">El turno seleccionado (<span id="waitlist-hour" class="font-medium"></span>) no está disponible actualmente.</p>
                <p class="text-gray-600">¿Deseas unirte a la lista de espera para este horario? Te notificaremos si se libera.</p>
            </div>
            <div class="flex space-x-3">
                <button id="join-waitlist-btn" class="flex-1 bg-primary hover:bg-green-700 text-white py-2 px-4 rounded-lg transition-colors font-medium">
                    Unirme a lista
                </button>
                <button id="cancel-waitlist-btn" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-2 px-4 rounded-lg transition-colors font-medium">
                    Cancelar
                </button>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    
    <script src="assets\js\turnos.js"></script>

</body>
</html>