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

<?php include 'assets/js/calender.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const goToCheckoutBtn = document.getElementById('go-to-checkout-btn');
    
    // Datos del usuario desde PHP
    const sessionActive = <?= json_encode($session_active) ?>;
    const customerName = <?= json_encode($customer_name) ?>;
    const customerPhone = <?= json_encode($customer_phone) ?>;

    goToCheckoutBtn.addEventListener('click', function() {
        if (sessionActive) {
            // Usuario tiene cuenta activa
            Swal.fire({
                title: "Cuenta activa detectada",
                text: "Ya tienes una cuenta iniciada. Si continúas, se enviará un mensaje por WhatsApp al encargado.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Continuar y enviar",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#16a34a",
                cancelButtonColor: "#d33"
            }).then((result) => {
            if (result.isConfirmed) {
                // Simular datos del formulario
                const spaceName = <?= json_encode($space['name']) ?>;
                const basePrice = <?= json_encode($space['base_price']) ?>;
                const attendantPhone = <?= json_encode(preg_replace('/\D/', '', $space['attendant_phone'] ?? '5492920541084')) ?>;

                // Obtener los turnos seleccionados desde localStorage o desde un input oculto (según cómo lo guardes)
                const slotsData = JSON.parse(localStorage.getItem('slotsData')) || {};

                let totalTurns = 0;
                let totalPrice = 0;
                let message = "📝 *Solicitud de Reserva*\n\n";
                message += `👤 *Nombre y apellido:* ${customerName}\n`;
                message += `🎫 *El cliente es socio activo del club.*\n\n`;
                message += `📞 *Teléfono:* ${customerPhone}\n`;
                message += `🏟️ *Espacio:* ${spaceName}\n`;
                message += `🎫 *El cliente es socio activo del club.*\n\n`; // 👈 línea extra

                message += "📅 *Fechas y horarios seleccionados:*\n";
                for (const [date, slots] of Object.entries(slotsData)) {
                    message += `  • ${date}: ${slots.join(', ')}\n`;
                    totalTurns += slots.length;
                    totalPrice += basePrice * slots.length;
                }

                const deposit = totalPrice * 0.30;
                const remaining = totalPrice - deposit;

                message += `\n💰 *Total:* $${totalPrice.toFixed(2)}\n`;
                message += `💵 *Seña (30%):* $${deposit.toFixed(2)}\n`;
                message += `💳 *Restante:* $${remaining.toFixed(2)}\n`;
                message += "⏳ *Estado:* Pendiente de confirmación\n\n";
                message += "⚠️ Por favor confirme disponibilidad antes de realizar el pago.\n";
                message += "Gracias por elegirnos! 🙌";

                const whatsappURL = `https://api.whatsapp.com/send?phone=${attendantPhone}&text=${encodeURIComponent(message)}`;
                window.open(whatsappURL, '_blank');
            }
            });
        } else {
            // Usuario sin cuenta activa → abrir modal normal
            const modal = document.getElementById('reservationModal');
            if (modal) modal.classList.remove('hidden');
        }
    });
});
</script>

