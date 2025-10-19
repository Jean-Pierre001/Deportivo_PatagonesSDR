<?php 
$page_title = "Gestión de Subcategorías";
include 'includes/header.php'; 
?>

<div class="flex h-screen overflow-hidden">

    <?php include 'includes/sidebar.php'; ?>

    <main class="flex-1 overflow-y-auto dashboard-bg">

        <?php include 'includes/navbar.php'; ?>

        <div class="p-6">
            <h2 class="text-2xl font-semibold text-patagones-text-dark mb-1">Gestión de Subcategorías</h2>
            <p class="text-sm text-patagones-text-light mb-6">
                Aquí puedes agregar, editar y eliminar subcategorías de los espacios.
            </p>

            <!-- Botón Agregar -->
            <button onclick="openAddSubcategoryModal()" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 mb-4">
                + Agregar Subcategoría
            </button>

            <!-- Tabla de Subcategorías -->
            <div class="overflow-x-auto">
                <table class="min-w-full bg-gray-800 text-gray-200 rounded-lg shadow-lg">
                    <thead class="bg-gray-900 text-gray-300">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Nombre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Categoría Padre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Subcategoría Padre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Descripción</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include 'includes/conn.php';
                        $stmt = $conn->query("SELECT sc.*, c.name AS category_name, sp.name AS parent_name 
                                              FROM subcategories sc
                                              LEFT JOIN categories c ON sc.category_id = c.id
                                              LEFT JOIN subcategories sp ON sc.parent_id = sp.id
                                              ORDER BY sc.id DESC");
                        while($sub = $stmt->fetch()) {
                        ?>
                        <tr class="border-b border-gray-700 hover:bg-gray-700 transition-colors">
                            <td class="px-6 py-4"><?php echo $sub['id']; ?></td>
                            <td class="px-6 py-4"><?php echo htmlspecialchars($sub['name']); ?></td>
                            <td class="px-6 py-4"><?php echo htmlspecialchars($sub['category_name']); ?></td>
                            <td class="px-6 py-4"><?php echo htmlspecialchars($sub['parent_name'] ?? '-'); ?></td>
                            <td class="px-6 py-4"><?php echo htmlspecialchars($sub['description']); ?></td>
                            <td class="px-6 py-4 flex gap-2">
                                <button onclick="openEditSubcategoryModal(
                                    <?php echo $sub['id']; ?>,
                                    <?php echo $sub['category_id']; ?>,
                                    <?php echo $sub['parent_id'] ?? 'null'; ?>,
                                    '<?php echo addslashes($sub['name']); ?>',
                                    '<?php echo addslashes($sub['description']); ?>'
                                )" class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs">
                                    Editar
                                </button>
                                <a href="/subcategories_process.php?action=delete&id=<?php echo $sub['id']; ?>" onclick="return confirm('¿Seguro que deseas eliminar esta subcategoría?')" class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-xs">
                                    Eliminar
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php include 'includes/modals/modals_subcategories.php'; ?>

    </main>
</div>
</body>
</html>
