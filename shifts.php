<?php 
include 'includes/conn.php'; 
include 'includes/header.php'; 

$space_id = isset($_GET['space_id']) ? (int)$_GET['space_id'] : 0;

// Traer info del espacio
$stmt = $conn->prepare("SELECT * FROM spaces WHERE id = ?");
$stmt->execute([$space_id]);
$space = $stmt->fetch();

if (!$space) {
    die("Espacio no encontrado.");
}
?>

</head>
<body class="bg-gray-50"> 
    
<?php include 'includes/navbar.php'; ?>        

<header class="hero-image-background">
    <div class="container mx-auto px-4 header-content">
        <h1 id="facility-name-header" class="text-4xl md:text-5xl font-extrabold mb-2 text-white text-shadow-lg py-12">
            <?= htmlspecialchars($space['name']) ?>
        </h1>
        <p class="text-gray-200 text-xl font-light">Reserva tu espacio y juega con amigos o entrena para el torneo.</p>
    </div>
</header>

<main class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">

            <!-- Selección de fechas -->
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
                            <span id="current-month-year" class="text-lg font-semibold text-gray-800"></span>
                            <button id="next-month-btn" class="p-2 rounded-full hover:bg-gray-200 transition">
                                <i data-feather="arrow-right" class="w-5 h-5"></i>
                            </button>
                        </div>
                        <div class="grid grid-cols-7 gap-1 text-center text-sm font-medium text-gray-500 mb-2">
                            <span>Dom</span><span>Lun</span><span>Mar</span><span>Mié</span><span>Jue</span><span>Vie</span><span>Sáb</span>
                        </div>
                        <div id="calendar-days" class="grid grid-cols-7 gap-1"></div>
                    </div>
                </div>
            </div>

            <!-- Selección de hora -->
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

                <div id="time-slots" class="grid grid-cols-2 md:grid-cols-4 gap-3"></div>
            </div>

        </div>

        <!-- Resumen -->
        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-xl shadow-2xl sticky top-4 border border-gray-200">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Tu Reserva</h2>
                <div class="mb-4 text-sm text-gray-600 space-y-1 border-b pb-4">
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-700">Instalación:</span>
                        <span id="selected-facility" class="text-primary font-semibold"><?= htmlspecialchars($space['name']) ?></span>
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
                    
                    <form id="reservation-form" action="reserve.php" method="POST" target="_blank">
                        <input type="hidden" name="space_id" value="<?= $space_id ?>">
                        <input type="hidden" name="slots_data" id="slots-data">
                        
                        <!-- Campos ocultos que completará el modal -->
                        <input type="hidden" name="customer_name" id="customer_name">
                        <input type="hidden" name="customer_phone" id="customer_phone">

                        <button id="go-to-checkout-btn" disabled 
                            type="button"
                            class="w-full bg-primary hover:bg-green-700 text-white py-3 rounded-xl font-bold transition-colors shadow-lg disabled:bg-gray-400 disabled:cursor-not-allowed">
                            Continuar al Pago
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/modals/modals_shifts.php'; ?>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
<script>
const spaceId = <?= $space_id ?>;
const pricePerHour = parseFloat(<?= $space['price_per_hour'] ?? 100 ?>); // precio por hora de la cancha

let reservationsData = {}; // { '2025-10-21': ['08:00','09:00'], ... }
let selectedSlots = {};    // turnos seleccionados por usuario
let activeDateKey = null;

// Obtener reservas confirmadas desde el backend
async function fetchReservations() {
    const res = await fetch(`includes/get_reservations.php?space_id=${spaceId}`);
    return await res.json();
}

// Convierte fecha a formato YYYY-MM-DD
function getDateKey(date) {
    const y = date.getFullYear();
    const m = String(date.getMonth()+1).padStart(2,'0');
    const d = String(date.getDate()).padStart(2,'0');
    return `${y}-${m}-${d}`;
}

// Renderiza calendario del mes
function renderCalendar(month, year){
    const daysContainer = document.getElementById('calendar-days');
    daysContainer.innerHTML='';

    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month+1, 0).getDate();

    for(let i=0;i<firstDay;i++) daysContainer.innerHTML+='<span class="day text-gray-400"></span>';

    for(let i=1;i<=daysInMonth;i++){
        const dayDate = new Date(year, month, i);
        const dayKey = getDateKey(dayDate);
        let classes='day p-1 cursor-pointer rounded-lg hover:bg-gray-200 transition';

        // marcar días ocupados
        if(reservationsData[dayKey]){
            const totalSlots = 16; // 16 horas (08-23)
            if(reservationsData[dayKey].length >= totalSlots){
                classes+=' bg-red-400 text-white';
            } else if(reservationsData[dayKey].length>0){
                classes+=' bg-orange-300';
            }
        }

        const span = document.createElement('span');
        span.className = classes;
        span.textContent = i;
        span.dataset.dateKey = dayKey;
        span.addEventListener('click', () => {
            activeDateKey = dayKey;
            renderTimeSlots(dayKey);
        });

        daysContainer.appendChild(span);
    }
}

// Renderiza horarios por día
function renderTimeSlots(dateKey){
    const container = document.getElementById('time-slots');
    container.innerHTML='';
    document.getElementById('selected-date-display').textContent = dateKey;
    const occupied = reservationsData[dateKey]||[];

    for(let h=8; h<=23; h++){
        const time = `${String(h).padStart(2,'0')}:00`;
        const div = document.createElement('div');
        div.textContent = time;
        div.className='time-slot border border-gray-300 p-3 rounded-lg text-center font-semibold cursor-pointer';

        if(occupied.includes(time)){
            div.className+=' bg-red-400 text-white cursor-not-allowed';
        }

        // selección/desselección
        div.addEventListener('click', ()=>{
            if(occupied.includes(time)) return;

            if(!selectedSlots[dateKey]) selectedSlots[dateKey]=[];
            const idx = selectedSlots[dateKey].indexOf(time);

            if(idx>=0){
                selectedSlots[dateKey].splice(idx,1);
                div.classList.remove('bg-green-500','text-white');
            } else {
                selectedSlots[dateKey].push(time);
                div.classList.add('bg-green-500','text-white');
            }

            if(selectedSlots[dateKey].length===0) delete selectedSlots[dateKey];
            updateReservationSummary();
            // Actualiza campo oculto con JSON de turnos seleccionados
            document.getElementById('slots-data').value = JSON.stringify(selectedSlots);
        });

        // marcar si ya estaba seleccionado
        if(selectedSlots[dateKey] && selectedSlots[dateKey].includes(time)){
            div.classList.add('bg-green-500','text-white');
        }

        container.appendChild(div);
    }

    document.getElementById('time-selection-area').style.display='block';
}

// Actualiza resumen y costos
function updateReservationSummary() {
    const totalDaysElem = document.getElementById('total-reservation-days');
    const totalHoursElem = document.getElementById('total-hours');
    const extrasSummaryElem = document.getElementById('extras-summary');
    const totalPriceElem = document.getElementById('total-reservation-price');
    const depositPriceElem = document.getElementById('deposit-price');

    let totalHours = 0;
    let summaryHTML = '';

    for(const date in selectedSlots){
        const slots = selectedSlots[date];
        totalHours += slots.length;
        summaryHTML += `<div>${date}: ${slots.join(', ')} (${slots.length} h)</div>`;
    }

    totalDaysElem.textContent = Object.keys(selectedSlots).length;
    totalHoursElem.textContent = `${totalHours} horas`;
    extrasSummaryElem.innerHTML = summaryHTML || '<div class="text-gray-500">Aún no has seleccionado turnos.</div>';

    const totalPrice = totalHours * pricePerHour;
    totalPriceElem.textContent = `$${totalPrice}`;
    depositPriceElem.textContent = `$${Math.round(totalPrice*0.3)}`;

    document.getElementById('go-to-checkout-btn').disabled = totalHours===0;
}

// Botón para limpiar selección de día
document.getElementById('clear-selection-btn').addEventListener('click', ()=>{
    if(!activeDateKey) return;
    delete selectedSlots[activeDateKey];
    renderTimeSlots(activeDateKey);
    updateReservationSummary();
});

// Inicialización
document.addEventListener('DOMContentLoaded', async ()=>{
    const data = await fetchReservations();

    // transformar array a { 'YYYY-MM-DD': ['08:00',...] }
    data.forEach(d=>{
        reservationsData[d.date] = d.slots;
    });

    const now = new Date();
    renderCalendar(now.getMonth(), now.getFullYear());
    document.getElementById('current-month-year').textContent =
        now.toLocaleString('default',{month:'long', year:'numeric'});

    feather.replace();
});
</script>

</body>
</html>
