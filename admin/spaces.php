<?php 
$page_title = "Gestión de Espacios";
include 'includes/header.php'; 
include 'includes/session.php';
include 'includes/conn.php';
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
            <h2 class="text-2xl font-semibold text-patagones-text-dark mb-1">Gestión de Espacios</h2>
            <p class="text-sm text-patagones-text-light mb-6">
                Aquí puedes agregar, editar, eliminar e inhabilitar temporalmente los espacios.
            </p>

            <!-- Botón Agregar -->
            <button onclick="openAddSpaceModal()" class="px-4 py-2 bg-green-500 text-white rounded shadow hover:bg-green-600 mb-4 transition-all">
                + Agregar Espacio
            </button>

            <!-- Tabla de Espacios -->
            <div class="overflow-x-auto rounded-lg shadow border border-gray-300 bg-white">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Nombre</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Categoría</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Subcategoría</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Precio Base</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php
                        try {
                            $stmt = $conn->query("SELECT s.*, c.name AS category_name, sc.name AS subcategory_name
                                                  FROM spaces s
                                                  LEFT JOIN categories c ON s.category_id = c.id
                                                  LEFT JOIN subcategories sc ON s.subcategory_id = sc.id
                                                  ORDER BY s.id DESC");
                            while($space = $stmt->fetch()) {
                        ?>
                        <tr class="hover:bg-gray-100 transition-colors">
                            <td class="px-6 py-4 text-gray-900"><?= $space['id']; ?></td>
                            <td class="px-6 py-4 text-gray-900"><?= htmlspecialchars($space['name']); ?></td>
                            <td class="px-6 py-4 text-gray-900"><?= htmlspecialchars($space['category_name']); ?></td>
                            <td class="px-6 py-4 text-gray-900"><?= htmlspecialchars($space['subcategory_name'] ?? '-'); ?></td>
                            <td class="px-6 py-4 text-gray-900">$<?= number_format($space['base_price'],2); ?></td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-xs font-semibold <?= $space['is_active'] ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600'; ?>">
                                    <?= $space['is_active'] ? 'Activo' : 'Inactivo'; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 flex gap-2">
                                <button onclick="openEditSpaceModal(
                                    <?= $space['id']; ?>,
                                    <?= $space['category_id']; ?>,
                                    <?= $space['subcategory_id'] ?? 'null'; ?>,
                                    '<?= addslashes($space['name']); ?>',
                                    <?= $space['base_price']; ?>,
                                    '<?= $space['disable_start'] ?? ''; ?>',
                                    '<?= $space['disable_end'] ?? ''; ?>'
                                )" class="px-3 py-1 bg-blue-600 text-white rounded shadow hover:bg-blue-700 text-xs transition-all">
                                    Editar
                                </button>

                                <button onclick="confirmDelete(<?= $space['id']; ?>)" class="px-3 py-1 bg-red-600 text-white rounded shadow hover:bg-red-700 text-xs transition-all">
                                    Eliminar
                                </button>

                                <?php if ($space['is_active']): ?>
                                    <button onclick="confirmToggle(<?= $space['id']; ?>, 'Inhabilitar')" class="px-3 py-1 bg-yellow-500 text-white rounded shadow hover:bg-yellow-600 text-xs transition-all">
                                        Inhabilitar
                                    </button>
                                <?php else: ?>
                                    <button onclick="confirmToggle(<?= $space['id']; ?>, 'Habilitar')" class="px-3 py-1 bg-green-500 text-white rounded shadow hover:bg-green-600 text-xs transition-all">
                                        Habilitar
                                    </button>
                                <?php endif; ?>

                                <a href="space_availability.php?space_id=<?= $space['id']; ?>" class="px-3 py-1 bg-indigo-500 text-white rounded shadow hover:bg-indigo-600 text-xs transition-all">
                                    Horarios
                                </a>

                                <a href="space_services.php?space_id=<?= $space['id']; ?>" class="px-3 py-1 bg-green-500 text-white rounded shadow hover:bg-indigo-600 text-xs transition-all">
                                    Servicios
                                </a>
                            </td>
                        </tr>
                        <?php
                            }
                        } catch (PDOException $e) {
                            echo "<script>
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error al cargar espacios',
                                    text: '".addslashes($e->getMessage())."',
                                    confirmButtonColor: '#3085d6'
                                });
                            </script>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modals -->
        <?php include 'includes/modals/modals_spaces.php'; ?>

    </main>
</div>

<!-- Confirmación eliminar -->
<script>
function confirmDelete(spaceId) {
  Swal.fire({
    title: '¿Eliminar espacio?',
    text: "Esta acción no se puede deshacer.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Sí, eliminar',
    cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = `spaces_back/spaces_process.php?action=delete&id=${spaceId}`;
    }
  });
}

function confirmToggle(spaceId, actionText) {
  Swal.fire({
    title: `¿${actionText} espacio?`,
    icon: 'question',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#aaa',
    confirmButtonText: `Sí, ${actionText}`,
    cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = `spaces_back/spaces_process.php?action=toggle&id=${spaceId}`;
    }
  });
}
</script>

<!-- Confirmación solo para Editar -->
<script>
const editForm = document.getElementById('editSpaceForm');
if (editForm) {
  editForm.addEventListener('submit', e => {
    e.preventDefault();
    Swal.fire({
      title: '¿Confirmar acción?',
      text: 'Se aplicarán los cambios al espacio.',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Sí, continuar',
      cancelButtonText: 'Cancelar'
    }).then(result => {
      if (result.isConfirmed) editForm.submit();
    });
  });
}
</script>

<!-- Mostrar mensajes desde spaces_process.php -->
<?php if (isset($_GET['status']) && isset($_GET['message'])): ?>
<script>
Swal.fire({
  icon: '<?= $_GET['status'] === "success" ? "success" : "error" ?>',
  title: '<?= $_GET['status'] === "success" ? "Éxito" : "Error" ?>',
  text: '<?= htmlspecialchars($_GET["message"]); ?>',
  confirmButtonColor: '#3085d6'
});
</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
