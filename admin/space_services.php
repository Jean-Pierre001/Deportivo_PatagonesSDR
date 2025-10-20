<?php
include 'includes/header.php';
include 'includes/session.php';
include 'includes/conn.php';
?>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
$space_id = $_GET['space_id'] ?? null;

// Obtener info del espacio
$stmt = $conn->prepare("SELECT * FROM spaces WHERE id=?");
$stmt->execute([$space_id]);
$space = $stmt->fetch();

// Obtener servicios extras
$stmt2 = $conn->prepare("SELECT * FROM extra_services WHERE space_id=?");
$stmt2->execute([$space_id]);
$services = $stmt2->fetchAll();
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
                Servicios Extras de: <?= htmlspecialchars($space['name']); ?>
            </h2>
            <p class="text-sm text-patagones-text-light mb-6">
                Aquí puedes agregar, editar y eliminar servicios adicionales para este espacio.
            </p>

            <!-- Botón Agregar -->
            <button onclick="openAddServiceModal()" class="px-4 py-2 bg-green-500 text-white rounded shadow hover:bg-green-600 mb-4 transition-all">
                + Agregar Servicio
            </button>

            <!-- Tabla de servicios -->
            <div class="overflow-x-auto rounded-lg shadow border border-gray-300 bg-white">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Nombre</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Precio</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach($services as $srv): ?>
                        <tr class="hover:bg-gray-100 transition-colors">
                            <td class="px-6 py-4 text-gray-900"><?= htmlspecialchars($srv['name']); ?></td>
                            <td class="px-6 py-4 text-gray-900">$<?= number_format($srv['price'],2); ?></td>
                            <td class="px-6 py-4 flex gap-2">
                                <button 
                                    onclick="openEditServiceModal(<?= $srv['id']; ?>, '<?= addslashes($srv['name']); ?>', <?= $srv['price']; ?>)" 
                                    class="px-3 py-1 bg-blue-600 text-white rounded shadow hover:bg-blue-700 text-xs transition-all">
                                    Editar
                                </button>

                                <!-- Botón eliminar con SweetAlert -->
                                <button 
                                    onclick="confirmDelete(<?= $srv['id']; ?>)" 
                                    class="px-3 py-1 bg-red-600 text-white rounded shadow hover:bg-red-700 text-xs transition-all">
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
        <?php include 'includes/modals/modals_space_services.php'; ?>

    </main>
</div>

<!-- Confirmación eliminar -->
<script>
function confirmDelete(serviceId) {
    Swal.fire({
        title: '¿Eliminar servicio?',
        text: "Esta acción no se puede deshacer.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `space_services_back/space_services_back.php?action=delete&id=${serviceId}&space_id=<?= $space_id ?>`;
        }
    });
}
</script>

<!-- Confirmación solo para Editar -->
<script>
    const editServicesForm = document.getElementById('editServicesForm');
    if (editServicesForm) {
    editServicesForm.addEventListener('submit', e => {
        e.preventDefault();
        Swal.fire({
        title: '¿Confirmar acción?',
        text: 'Se aplicarán los cambios a la categoría.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, continuar',
        cancelButtonText: 'Cancelar'
        }).then(result => {
        if (result.isConfirmed) editServicesForm.submit();
        });
    });
}
</script>

<!-- Mostrar mensajes desde space_services_back.php -->
<?php if (isset($_GET['status']) && isset($_GET['message'])): ?>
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
