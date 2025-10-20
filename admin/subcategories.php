<?php 
$page_title = "Gestión de Subcategorías";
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
            <h2 class="text-2xl font-semibold text-patagones-text-dark mb-1">Gestión de Subcategorías</h2>
            <p class="text-sm text-patagones-text-light mb-6">
                Aquí puedes agregar, editar y eliminar subcategorías de los espacios.
            </p>

            <!-- Botón Agregar -->
            <button onclick="openAddSubcategoryModal()" class="px-4 py-2 bg-green-500 text-white rounded shadow hover:bg-green-600 mb-4 transition-all">
                + Agregar Subcategoría
            </button>

            <!-- Tabla de Subcategorías -->
            <div class="overflow-x-auto rounded-lg shadow border border-gray-300 bg-white">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Nombre</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Categoría Padre</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Subcategoría Padre</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Descripción</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php
                        try {
                            $stmt = $conn->query("SELECT sc.*, c.name AS category_name, sp.name AS parent_name 
                                                  FROM subcategories sc
                                                  LEFT JOIN categories c ON sc.category_id = c.id
                                                  LEFT JOIN subcategories sp ON sc.parent_id = sp.id
                                                  ORDER BY sc.id DESC");
                            while($sub = $stmt->fetch()) {
                        ?>
                        <tr class="hover:bg-gray-100 transition-colors">
                            <td class="px-6 py-4 text-gray-900"><?= $sub['id']; ?></td>
                            <td class="px-6 py-4 text-gray-900"><?= htmlspecialchars($sub['name']); ?></td>
                            <td class="px-6 py-4 text-gray-900"><?= htmlspecialchars($sub['category_name']); ?></td>
                            <td class="px-6 py-4 text-gray-900"><?= htmlspecialchars($sub['parent_name'] ?? '-'); ?></td>
                            <td class="px-6 py-4 text-gray-900"><?= htmlspecialchars($sub['description']); ?></td>
                            <td class="px-6 py-4 flex gap-2">
                                <button onclick="openEditSubcategoryModal(
                                    <?= $sub['id']; ?>,
                                    <?= $sub['category_id']; ?>,
                                    <?= $sub['parent_id'] ?? 'null'; ?>,
                                    '<?= addslashes($sub['name']); ?>',
                                    '<?= addslashes($sub['description']); ?>'
                                )" class="px-3 py-1 bg-blue-600 text-white rounded shadow hover:bg-blue-700 text-xs transition-all">
                                    Editar
                                </button>

                                <!-- 🔥 Botón eliminar con SweetAlert -->
                                <button onclick="confirmDelete(<?= $sub['id']; ?>)" class="px-3 py-1 bg-red-600 text-white rounded shadow hover:bg-red-700 text-xs transition-all">
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                        <?php 
                            }
                        } catch (PDOException $e) {
                            echo "<script>
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error al cargar subcategorías',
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
        <?php include 'includes/modals/modals_subcategories.php'; ?>

    </main>
</div>

<!-- Confirmación eliminar -->
<script>
function confirmDelete(subId) {
  Swal.fire({
    title: '¿Eliminar subcategoría?',
    text: "Esta acción no se puede deshacer.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Sí, eliminar',
    cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = `subcategories_back/subcategories_process.php?action=delete&id=${subId}`;
    }
  });
}
</script>

<!-- Confirmación solo para Editar -->
<script>
const editForm = document.getElementById('editSubcategoryForm');
if (editForm) {
  editForm.addEventListener('submit', e => {
    e.preventDefault();
    Swal.fire({
      title: '¿Confirmar acción?',
      text: 'Se aplicarán los cambios a la subcategoría.',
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

<!-- Mostrar mensajes desde subcategories_process.php -->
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
