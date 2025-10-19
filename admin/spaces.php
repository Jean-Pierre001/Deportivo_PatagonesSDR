<?php 
$page_title = "Gestión de Espacios";
include 'includes/header.php'; 
?>

<div class="flex h-screen overflow-hidden">

    <?php include 'includes/sidebar.php'; ?>

    <main class="flex-1 overflow-y-auto dashboard-bg">

        <?php include 'includes/navbar.php'; ?>

        <div class="p-6">
            <h2 class="text-2xl font-semibold text-patagones-text-dark mb-1">Gestión de Espacios</h2>
            <p class="text-sm text-patagones-text-light mb-6">
                Aquí puedes agregar, editar, eliminar e inhabilitar temporalmente los espacios.
            </p>

            <!-- Botón Agregar -->
            <button onclick="openAddSpaceModal()" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 mb-4">
                + Agregar Espacio
            </button>

            <!-- Tabla de Espacios -->
            <div class="overflow-x-auto">
                <table class="min-w-full bg-gray-800 text-gray-200 rounded-lg shadow-lg">
                    <thead class="bg-gray-900 text-gray-300">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Nombre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Categoría</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Subcategoría</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Precio Base</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Inhabilitado Desde</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Inhabilitado Hasta</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include 'includes/conn.php';
                        $stmt = $conn->query("SELECT s.*, c.name AS category_name, sc.name AS subcategory_name
                                              FROM spaces s
                                              LEFT JOIN categories c ON s.category_id = c.id
                                              LEFT JOIN subcategories sc ON s.subcategory_id = sc.id
                                              ORDER BY s.id DESC");
                        while($space = $stmt->fetch()) {
                            $status = $space['is_active'] ? 'Activo' : 'Inactivo';
                        ?>
                        <tr class="border-b border-gray-700 hover:bg-gray-700 transition-colors">
                            <td class="px-6 py-4"><?php echo $space['id']; ?></td>
                            <td class="px-6 py-4"><?php echo htmlspecialchars($space['name']); ?></td>
                            <td class="px-6 py-4"><?php echo htmlspecialchars($space['category_name']); ?></td>
                            <td class="px-6 py-4"><?php echo htmlspecialchars($space['subcategory_name'] ?? '-'); ?></td>
                            <td class="px-6 py-4">$<?php echo number_format($space['base_price'],2); ?></td>
                            <td class="px-6 py-4"><?php echo $status; ?></td>
                            <td class="px-6 py-4"><?php echo $space['disable_start'] ?? '-'; ?></td>
                            <td class="px-6 py-4"><?php echo $space['disable_end'] ?? '-'; ?></td>
                            <td class="px-6 py-4 flex gap-2">
                                <button onclick="openEditSpaceModal(
                                    <?php echo $space['id']; ?>,
                                    <?php echo $space['category_id']; ?>,
                                    <?php echo $space['subcategory_id'] ?? 'null'; ?>,
                                    '<?php echo addslashes($space['name']); ?>',
                                    <?php echo $space['base_price']; ?>,
                                    '<?php echo $space['disable_start'] ?? ''; ?>',
                                    '<?php echo $space['disable_end'] ?? ''; ?>'
                                )" class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs">
                                    Editar
                                </button>
                                <a href="spaces_back/spaces_process.php?action=delete&id=<?php echo $space['id']; ?>" onclick="return confirm('¿Seguro que deseas eliminar este espacio?')" class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-xs">
                                    Eliminar
                                </a>
                                <?php if ($space['is_active']): ?>
                                    <a href="spaces_back/spaces_process.php?action=toggle&id=<?php echo $space['id']; ?>" 
                                    class="px-2 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-xs">
                                        Inhabilitar
                                    </a>
                                <?php else: ?>
                                    <a href="spaces_back/spaces_process.php?action=toggle&id=<?php echo $space['id']; ?>" 
                                    class="px-2 py-1 bg-green-500 text-white rounded hover:bg-green-600 text-xs">
                                        Habilitar
                                    </a>
                                <?php endif; ?>
                                <a href="space_availability.php?space_id=<?php echo $space['id']; ?>" 
                                    class="px-2 py-1 bg-indigo-500 text-white rounded hover:bg-indigo-600 text-xs">
                                    Horarios
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php include 'includes/modals/modals_spaces.php'; ?>

    </main>
</div>
</body>
</html>
