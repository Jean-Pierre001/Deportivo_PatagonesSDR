<?php 
include 'includes/conn.php'; 
include 'includes/header.php'; 
include 'includes/session.php';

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
<?php include 'assets/css/calendar.php'; ?>   
<body class="bg-gray-50"> 
    
<?php include 'includes/navbar.php'; ?>        

<header class="relative w-full min-h-[50vh] bg-cover bg-center bg-fixed"
        style="background-image: url('<?= 'admin/' . htmlspecialchars($space['image'] ?? 'default-court.jpg') ?>');">
    <div class="absolute inset-0 bg-black/40"></div>
    <div class="relative z-10 container mx-auto px-4 text-center flex flex-col justify-center items-center h-full translate-y-full">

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
                        <input type="hidden" name="space_id" value="<?= htmlspecialchars($space_id) ?>">
                        <input type="hidden" id="slots-data" name="slots_data">
                        <input type="hidden" id="customer_name" name="customer_name">
                        <input type="hidden" id="customer_phone" name="customer_phone">

                        <button id="go-to-checkout-btn" disabled 
                            type="button"
                            class="w-full bg-green-600 hover:bg-green-500 text-white py-3 rounded-xl font-bold transition-colors shadow-lg disabled:bg-gray-400 disabled:cursor-not-allowed">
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

<?php include 'assets/js/calender.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const goToCheckoutBtn = document.getElementById('go-to-checkout-btn');
    const reservationForm = document.getElementById('reservation-form');

    // Datos del usuario desde PHP
    const sessionActive = <?= json_encode($session_active) ?>;
    const customerName = <?= json_encode($customer_name) ?>;
    const customerPhone = <?= json_encode($customer_phone) ?>;
    const isMember = <?= json_encode($is_member) ?>;

    // Tomar slots directamente desde calendar.js
    const slotsInput = document.getElementById('slots-data');

    goToCheckoutBtn.addEventListener('click', function() {
        // 🔹 Tomar los turnos seleccionados del updateSummary()
        const selectedSlots = JSON.parse(slotsInput.value || '{}');

        if (!Object.keys(selectedSlots).length) {
            Swal.fire({
                icon: "warning",
                title: "No hay turnos seleccionados",
                text: "Por favor selecciona al menos un turno antes de continuar.",
            });
            return;
        }

        if (sessionActive) {
            Swal.fire({
                title: "Cuenta activa detectada",
                html: `
                    <p>Ya tienes una cuenta iniciada en el sistema.</p>
                    <p class="mt-2"><strong>Nombre:</strong> ${customerName}</p>
                    <p><strong>Teléfono:</strong> ${customerPhone}</p>
                    <p><strong>Socio:</strong> ${isMember ? "Sí" : "No"}</p>
                    <br>
                    <p>Si continúas, se generará tu reserva y se enviará automáticamente al encargado por WhatsApp.</p>
                `,
                icon: "info",
                showCancelButton: true,
                confirmButtonText: "Continuar con mi cuenta",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#16a34a",
                cancelButtonColor: "#d33"
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('customer_name').value = customerName;
                    document.getElementById('customer_phone').value = customerPhone;
                    reservationForm.submit();
                }
            });
        } else {
            const modal = document.getElementById('reservationModal');
            if (modal) modal.classList.remove('hidden');
        }
    });
});
</script>
