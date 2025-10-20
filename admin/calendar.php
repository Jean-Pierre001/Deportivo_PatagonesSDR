<?php 
$page_title = "Calendario de Reservas";
include 'includes/header.php'; 
include 'includes/session.php';
include 'includes/conn.php';
?>

<style>
#calendar {
  min-height: 80vh !important;
}
.fc {
  height: 100% !important;
}
</style>

<div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main content -->
    <main class="flex-1 overflow-y-auto bg-gray-100">

        <!-- Navbar -->
        <?php include 'includes/navbar.php'; ?>

        <!-- Contenedor principal -->
        <div class="flex flex-col h-[calc(100vh-6rem)] p-6 m-0"> 
            <h2 class="text-3xl font-bold text-patagones-text-dark mb-4">Calendario de Reservas</h2>
            <p class="text-sm text-gray-600 mb-4">
                Los días en <span class="font-bold text-red-500">rojo</span> tienen reservas confirmadas y en 
                <span class="font-bold text-yellow-400">amarillo</span> las pendientes.
            </p>

            <!-- Selección de cancha -->
            <div class="mb-4">
                <label for="canchaSelect" class="block text-sm font-medium text-gray-700 mb-2">Selecciona una cancha:</label>
                <select id="canchaSelect" class="border border-gray-300 rounded-lg p-2 w-1/3">
                    <option value="">-- Selecciona una cancha --</option>
                    <?php
                    $stmt = $conn->query("SELECT id, name FROM spaces WHERE is_active = 1 ORDER BY name");
                    while ($c = $stmt->fetch()) {
                        echo "<option value='{$c['id']}'>".htmlspecialchars($c['name'])."</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- Calendario -->
            <div id="calendar" class="flex-1 rounded-lg shadow-lg bg-white p-6"></div>

            <!-- Horarios del día -->
            <div id="horarios" class="mt-6 bg-white rounded-lg shadow p-4 hidden">
                <h3 id="diaSeleccionado" class="text-lg font-semibold mb-1 text-gray-700"></h3>
                <p class="text-sm text-gray-500 mb-3">Horarios del día seleccionado:</p>
                <div id="horariosGrid" class="grid grid-cols-4 gap-3"></div>
            </div>
        </div>

    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const canchaSelect = document.getElementById('canchaSelect');
    const calendarEl = document.getElementById('calendar');
    const horariosBox = document.getElementById('horarios');
    const horariosGrid = document.getElementById('horariosGrid');
    const diaSeleccionado = document.getElementById('diaSeleccionado');

    let calendar;

    // Días de la semana en español
    const diasSemana = ["domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado"];

    function formatearFecha(fechaISO) {
        const fecha = new Date(fechaISO);
        const dia = diasSemana[fecha.getUTCDay()];
        const opciones = { day: 'numeric', month: 'long', year: 'numeric' };
        const fechaLarga = fecha.toLocaleDateString('es-ES', opciones);
        return `${dia.charAt(0).toUpperCase() + dia.slice(1)} ${fechaLarga}`;
    }

    // Inicializa el calendario
    function initCalendar(events = []) {
        if (calendar) calendar.destroy();

        calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: '100%',
            locale: 'es',
            themeSystem: 'standard',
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
                if (arg.isToday) {
                    classes += " !bg-blue-100 !border-blue-300 border-2 shadow-inner";
                }
                return classes;
            },
            events: events,

dateClick: async function(info) {
    if (!canchaSelect.value) {
        Swal.fire('Atención', 'Selecciona una cancha primero.', 'warning');
        return;
    }

    // Mostrar día seleccionado
    const fechaFormateada = formatearFecha(info.dateStr);
    diaSeleccionado.textContent = fechaFormateada;

    // Llamada AJAX para traer horarios de ese día
    const res = await fetch(`api/get_horarios.php?cancha_id=${canchaSelect.value}&fecha=${info.dateStr}`);
    const data = await res.json();

    horariosBox.classList.remove('hidden');
    horariosGrid.innerHTML = '';

    // Agregar horarios del backend + el extra (23:00-24:00 si no existe)
    const horariosCompletos = [...data];
    const existeUltimo = horariosCompletos.some(h => h.hora_inicio === '23:00');
    if (!existeUltimo) {
        horariosCompletos.push({ hora_inicio: '23:00', hora_fin: '24:00', status: 'libre' });
    }

    // Renderizar bloques con colores según estado
    horariosCompletos.forEach(h => {
        let color = 'bg-blue-100 text-blue-700'; // libre
        if (h.status === 'pendiente') color = 'bg-yellow-200 text-yellow-800';
        if (h.status === 'confirmada') color = 'bg-red-200 text-red-800';
        if (h.status === 'mixto') color = 'bg-orange-200 text-orange-800';

        horariosGrid.innerHTML += `
            <div class="p-3 text-center rounded font-semibold ${color}">
                ${h.hora_inicio} - ${h.hora_fin}
            </div>`;
    });
},
        });

        calendar.render();
    }

    // Cargar eventos según la cancha elegida
    canchaSelect.addEventListener('change', async () => {
        const canchaId = canchaSelect.value;
        if (!canchaId) {
            Swal.fire('Atención','Selecciona una cancha','info');
            return;
        }

        const res = await fetch(`api/get_eventos.php?cancha_id=${canchaId}`);
        const eventos = await res.json();

        initCalendar(eventos);
        horariosBox.classList.add('hidden');
    });

    // Iniciar sin eventos
    initCalendar();
});
</script>

<?php include 'includes/footer.php'; ?>
