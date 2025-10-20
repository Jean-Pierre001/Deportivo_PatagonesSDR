<?php 
$page_title = "Gestión de Categorías";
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
            <h2 class="text-2xl font-semibold text-patagones-text-dark mb-1">Gestión de Categorías</h2>
            <p class="text-sm text-patagones-text-light mb-6">
                Aquí puedes agregar, editar y eliminar las categorías de los espacios.
            </p>

            <!-- Botón Agregar -->
            <button onclick="openAddCategoryModal()" class="px-4 py-2 bg-green-500 text-white rounded shadow hover:bg-green-600 mb-4 transition-all">
                + Agregar Categoría
            </button>

            <!-- Tabla de Categorías -->
            <div class="overflow-x-auto rounded-lg shadow border border-gray-300 bg-white">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Nombre</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Descripción</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php
                        try {
                            $stmt = $conn->query("SELECT * FROM categories ORDER BY id DESC");
                            while($cat = $stmt->fetch()) {
                        ?>
                        <tr class="hover:bg-gray-100 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900"><?= $cat['id']; ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-900"><?= htmlspecialchars($cat['name']); ?></td>
                            <td class="px-6 py-4 whitespace-normal text-gray-700"><?= htmlspecialchars($cat['description']); ?></td>
                            <td class="px-6 py-4 flex gap-2">
                                <!-- Botón Editar -->
                                <button onclick="openEditCategoryModal(
                                    <?= $cat['id']; ?>,
                                    '<?= addslashes($cat['name']); ?>',
                                    '<?= addslashes($cat['description']); ?>'
                                )" class="px-3 py-1 bg-blue-600 text-white rounded shadow hover:bg-blue-700 text-xs transition-all">
                                    Editar
                                </button>

                                <!-- Botón Eliminar -->
                                <button onclick="confirmDelete(<?= $cat['id']; ?>)" class="px-3 py-1 bg-red-600 text-white rounded shadow hover:bg-red-700 text-xs transition-all">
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
                                    title: 'Error al cargar categorías',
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
        <?php include 'includes/modals/modals_categories.php'; ?>

    </main>
</div>

<?php include 'assets/sweetalert2emergentes/alerts_categories.php'; ?>
<?php include 'includes/footer.php'; ?>
