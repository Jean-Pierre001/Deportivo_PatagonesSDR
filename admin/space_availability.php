<?php 
$page_title = "Gestión de Horarios";
include 'includes/header.php';
include 'includes/session.php';
include 'includes/conn.php';

$space_id = $_GET['space_id'] ?? null;

// Obtener info del espacio
$stmt = $conn->prepare("SELECT * FROM spaces WHERE id=?");
$stmt->execute([$space_id]);
$space = $stmt->fetch();

// Obtener horarios
$stmt2 = $conn->prepare("SELECT * FROM space_availability WHERE space_id=? ORDER BY FIELD(day_of_week,'monday','tuesday','wednesday','thursday','friday','saturday','sunday'), start_time");
$stmt2->execute([$space_id]);
$availability = $stmt2->fetchAll();
?>

<div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main content -->
    <main class="flex-1 overflow-y-auto bg-gray-100">

        <!-- Navbar -->
        <?php include 'includes/navbar.php'; ?>

        <!-- Contenedor principal -->
        <div class="p-6 rounded-lg shadow bg-white border border-gray-300 m-4">
            <h2 class="text-2xl font-semibold text-patagones-text-dark mb-1">
                Disponibilidad de: <?= htmlspecialchars($space['name']); ?>
            </h2>
            <p class="text-sm text-patagones-text-light mb-6">
                Aquí puedes agregar, editar y eliminar franjas horarias para este espacio.
            </p>

            <!-- Botón Agregar -->
            <button onclick="openAddAvailabilityModal()" class="px-4 py-2 bg-green-500 text-white rounded shadow hover:bg-green-600 mb-4 transition-all">
                + Agregar Horario
            </button>

            <!-- Tabla de horarios -->
            <div class="overflow-x-auto rounded-lg shadow border border-gray-300 bg-white">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Día</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Hora Inicio</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Hora Fin</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach($availability as $av): ?>
                        <tr class="hover:bg-gray-100 transition-colors">
                            <td class="px-6 py-4 text-gray-900"><?= ucfirst($av['day_of_week']); ?></td>
                            <td class="px-6 py-4 text-gray-900"><?= $av['start_time']; ?></td>
                            <td class="px-6 py-4 text-gray-900"><?= $av['end_time']; ?></td>
                            <td class="px-6 py-4 flex gap-2">
                                <button onclick="openEditAvailabilityModal(
                                    <?= $av['id']; ?>,
                                    '<?= $av['day_of_week']; ?>',
                                    '<?= $av['start_time']; ?>',
                                    '<?= $av['end_time']; ?>'
                                )" class="px-3 py-1 bg-blue-600 text-white rounded shadow hover:bg-blue-700 text-xs transition-all">
                                    Editar
                                </button>

                                <!-- Eliminar con SweetAlert2 -->
                                <button onclick="confirmDelete(<?= $av['id']; ?>)" class="px-3 py-1 bg-red-600 text-white rounded shadow hover:bg-red-700 text-xs transition-all">
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modals -->
        <?php include 'includes/modals/modals_space_availability.php'; ?>

    </main>
</div>

<!-- Confirmación eliminar -->
<script>
function confirmDelete(id) {
    Swal.fire({
        title: '¿Eliminar esta franja?',
        text: "Esta acción no se puede deshacer.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if(result.isConfirmed){
            window.location.href = `space_availability_back/space_availability_back.php?action=delete&id=${id}&space_id=<?= $space_id; ?>`;
        }
    });
}
</script>

<!-- Confirmación al editar (solo formularios de edición) -->
<script>
document.querySelectorAll('.edit-availability-form').forEach(form => {
    form.addEventListener('submit', e => {
        e.preventDefault();
        Swal.fire({
            title: '¿Confirmar edición?',
            text: 'Se aplicarán los cambios al horario.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, continuar',
            cancelButtonText: 'Cancelar'
        }).then(result => {
            if(result.isConfirmed){
                form.submit();
            }
        });
    });
});
</script>

<!-- Confirmación solo para Editar -->
<script>
    const editAvailabityForm = document.getElementById('editAvailabityForm');
    if (editAvailabityForm) {
    editAvailabityForm.addEventListener('submit', e => {
        e.preventDefault();
        Swal.fire({
        title: '¿Confirmar acción?',
        text: 'Se aplicarán los cambios a la categoría.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, continuar',
        cancelButtonText: 'Cancelar'
        }).then(result => {
        if (result.isConfirmed) editAvailabityForm.submit();
        });
    });
}
</script>

<!-- Mostrar mensajes desde space_availability_back.php -->
<?php if(isset($_GET['status']) && isset($_GET['message'])): ?>
<script>
Swal.fire({
    icon: '<?= $_GET['status'] === "success" ? "success" : "error"; ?>',
    title: '<?= $_GET['status'] === "success" ? "Éxito" : "Error"; ?>',
    text: '<?= htmlspecialchars($_GET["message"]); ?>',
    confirmButtonColor: '#3085d6'
});
</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
