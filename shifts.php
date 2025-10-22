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

<header class="relative w-full min-h-[50vh] bg-cover bg-center bg-fixed"
        style="background-image: url('<?= 'admin/' . htmlspecialchars($space['image'] ?? 'default-court.jpg') ?>');">
    <div class="absolute inset-0 bg-black/40"></div> <!-- capa oscura -->
    <div class="relative z-10 container mx-auto px-4 text-center flex flex-col justify-center items-center h-full">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-2 text-white drop-shadow-lg">
            <?= htmlspecialchars($space['name']) ?>
        </h1>
        <p class="text-gray-200 text-xl font-light">
            Reserva tu espacio y juega con amigos o entrena para el torneo.
        </p>
    </div>
</header>

<main class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">

            <!-- Selección de fechas -->
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Selecciona la(s) Fecha(s)</h2>
                <div id="calendar" class="rounded-lg shadow-lg p-4 bg-gray-50"></div>
            </div>

            <!-- Selección de hora -->
            <div id="time-selection-area" class="bg-white p-6 rounded-xl shadow-lg hidden mt-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Horarios para <span id="selected-date-display" class="text-primary"></span></h2>
                <p class="text-sm text-gray-500 mb-4">Reserva por bloques de 1 hora</p>
                <div id="time-slots" class="grid grid-cols-2 md:grid-cols-4 gap-3"></div>
                <button id="clear-selection-btn" disabled class="mt-4 text-sm text-red-500 hover:text-red-700 disabled:opacity-50 transition">Limpiar selección del día</button>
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

<!-- FullCalendar -->
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', async function() {
    const calendarEl = document.getElementById('calendar');
    const timeSlotsEl = document.getElementById('time-slots');
    const timeSelectionArea = document.getElementById('time-selection-area');
    const selectedDateDisplay = document.getElementById('selected-date-display');
    const clearSelectionBtn = document.getElementById('clear-selection-btn');
    const slotsInput = document.getElementById('slots-data');
    const pricePerHour = parseFloat(<?= $space['base_price'] ?? 100 ?>);
    const totalDaysElem = document.getElementById('total-reservation-days');
    const totalHoursElem = document.getElementById('total-hours');
    const extrasSummaryElem = document.getElementById('extras-summary');
    const totalPriceElem = document.getElementById('total-reservation-price');
    const depositPriceElem = document.getElementById('deposit-price');
    const goToCheckoutBtn = document.getElementById('go-to-checkout-btn');

    let selectedSlots = {}; // { 'YYYY-MM-DD': ['08:00','09:00'] }
    let activeDate = null;

    // Inicializar calendario
    let calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        height: 'auto',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            buttonText: {
                today: 'Hoy',
                month: 'Mes',
                week: 'Semana',
                day: 'Día'
            },        

        dayCellClassNames: function(arg) {
            let classes = "hover:bg-gray-100 transition-colors cursor-pointer rounded-md";
            if (arg.isToday) classes += " !bg-blue-100 !border-blue-300 border-2 shadow-inner";
            return classes;
        },
        events: await fetchEvents(),
        dateClick: function(info) {
            activeDate = info.dateStr;
            selectedDateDisplay.textContent = info.dateStr;
            renderTimeSlots(activeDate);
        }
    });

    calendar.render();

    async function fetchEvents() {
        const res = await fetch(`admin/api/get_space.php?cancha_id=<?= $space_id ?>`);
        const data = await res.json();
        return data;
    }

    async function renderTimeSlots(date) {
        timeSlotsEl.innerHTML = '';
        timeSelectionArea.classList.remove('hidden');

        try {
            const res = await fetch(`admin/api/get_schedules.php?cancha_id=<?= $space_id ?>&fecha=${date}`);
            const horarios = await res.json();

            if (!horarios.length) {
                timeSlotsEl.innerHTML = '<div class="col-span-4 text-center text-gray-500">No hay horas disponibles para este día</div>';
                return;
            }

            horarios.forEach(h => {
                const div = document.createElement('div');
                div.className = 'time-slot p-3 text-center rounded font-semibold cursor-pointer';

                // Forzar bloque de 1 hora exacta
                const [hour, minute] = h.hora_inicio.split(':');
                const startHour = `${hour.padStart(2,'0')}:00`;
                const endHour = `${String(parseInt(hour,10)+1).padStart(2,'0')}:00`;
                div.textContent = `${startHour} - ${endHour}`;

                let color = 'bg-green-100 text-green-700 hover:bg-green-200';
                if (h.status === 'pendiente') color = 'bg-yellow-200 text-yellow-800';
                else if (h.status === 'confirmada') color = 'bg-red-200 text-red-800';
                else if (h.status === 'mixto') color = 'bg-orange-200 text-orange-800';

                div.className += ' ' + color;

                div.addEventListener('click', () => {
                    if (h.status !== 'libre') return;

                    if (!selectedSlots[date]) selectedSlots[date] = [];
                    const idx = selectedSlots[date].indexOf(startHour);

                    if (idx >= 0) {
                        selectedSlots[date].splice(idx, 1);
                        div.classList.remove('bg-green-500','text-white');
                    } else {
                        selectedSlots[date].push(startHour);
                        div.classList.add('bg-green-500','text-white');
                    }

                    if (!selectedSlots[date].length) delete selectedSlots[date];
                    updateSummary();
                });

                if (selectedSlots[date] && selectedSlots[date].includes(startHour)) {
                    div.classList.add('bg-green-500','text-white');
                }

                timeSlotsEl.appendChild(div);
            });

        } catch(e) {
            timeSlotsEl.innerHTML = '<div class="col-span-4 text-center text-red-500">Error al cargar horarios</div>';
            console.error(e);
        }
    }

    clearSelectionBtn.textContent = "Eliminar días y horas seleccionados";
    clearSelectionBtn.addEventListener('click', () => {
        selectedSlots = {}; // limpia todo
        timeSlotsEl.innerHTML = '';
        timeSelectionArea.classList.add('hidden');
        updateSummary();
    });

    function updateSummary() {
        let totalHours = 0;
        let summaryHTML = '';

        for (const date in selectedSlots) {
            const slots = selectedSlots[date].map(s => s); // slots = ["09:00", "10:00", "15:00", ...]
            slots.sort((a,b) => {
                const [hA, mA] = a.split(':').map(Number);
                const [hB, mB] = b.split(':').map(Number);
                return hA*60 + mA - (hB*60 + mB);
            });

            totalHours += slots.length;

            // Construir rangos reales
            let ranges = [];
            let tempRange = [slots[0]];

            for (let i = 1; i < slots.length; i++) {
                const prevEndHour = parseInt(tempRange[tempRange.length - 1].split(':')[0], 10) + 1;
                const currentStartHour = parseInt(slots[i].split(':')[0], 10);
                if (currentStartHour === prevEndHour) {
                    tempRange.push(slots[i]);
                } else {
                    ranges.push([...tempRange]);
                    tempRange = [slots[i]];
                }
            }
            ranges.push([...tempRange]);

            // Generar texto de resumen
            let line = '';
            ranges.forEach(r => {
                if (r.length === 1) {
                    const start = r[0];
                    const end = String(parseInt(start.split(':')[0],10)+1).padStart(2,'0') + ':00';
                    line += `${start} - ${end} `;
                } else {
                    const start = r[0];
                    const end = String(parseInt(r[r.length-1].split(':')[0],10)+1).padStart(2,'0') + ':00';
                    line += `${start} - ${end} `;
                }
            });

            summaryHTML += `<div>${date}: ${line}(${slots.length} h)</div>`;
        }

        totalDaysElem.textContent = Object.keys(selectedSlots).length;
        totalHoursElem.textContent = `${totalHours} horas`;
        extrasSummaryElem.innerHTML = summaryHTML || '<div class="text-gray-500">Aún no has seleccionado turnos.</div>';

        const totalPrice = totalHours * pricePerHour;
        totalPriceElem.textContent = `$${totalPrice}`;
        depositPriceElem.textContent = `$${Math.round(totalPrice*0.3)}`;

        slotsInput.value = JSON.stringify(selectedSlots);
        goToCheckoutBtn.disabled = totalHours===0;
    }


});
</script>
