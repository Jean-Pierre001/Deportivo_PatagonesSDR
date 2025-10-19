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
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Inhabilitado Desde</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Inhabilitado Hasta</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php
                        $stmt = $conn->query("SELECT s.*, c.name AS category_name, sc.name AS subcategory_name
                                              FROM spaces s
                                              LEFT JOIN categories c ON s.category_id = c.id
                                              LEFT JOIN subcategories sc ON s.subcategory_id = sc.id
                                              ORDER BY s.id DESC");
                        while($space = $stmt->fetch()) {
                            $status = $space['is_active'] ? 'Activo' : 'Inactivo';
                        ?>
                        <tr class="hover:bg-gray-100 transition-colors">
                            <td class="px-6 py-4 text-gray-900"><?php echo $space['id']; ?></td>
                            <td class="px-6 py-4 text-gray-900"><?php echo htmlspecialchars($space['name']); ?></td>
                            <td class="px-6 py-4 text-gray-900"><?php echo htmlspecialchars($space['category_name']); ?></td>
                            <td class="px-6 py-4 text-gray-900"><?php echo htmlspecialchars($space['subcategory_name'] ?? '-'); ?></td>
                            <td class="px-6 py-4 text-gray-900">$<?php echo number_format($space['base_price'],2); ?></td>
                            <td class="px-6 py-4 text-gray-900"><?php echo $status; ?></td>
                            <td class="px-6 py-4 text-gray-900"><?php echo $space['disable_start'] ?? '-'; ?></td>
                            <td class="px-6 py-4 text-gray-900"><?php echo $space['disable_end'] ?? '-'; ?></td>
                            <td class="px-6 py-4 flex gap-2">
                                <button onclick="openEditSpaceModal(
                                    <?php echo $space['id']; ?>,
                                    <?php echo $space['category_id']; ?>,
                                    <?php echo $space['subcategory_id'] ?? 'null'; ?>,
                                    '<?php echo addslashes($space['name']); ?>',
                                    <?php echo $space['base_price']; ?>,
                                    '<?php echo $space['disable_start'] ?? ''; ?>',
                                    '<?php echo $space['disable_end'] ?? ''; ?>'
                                )" class="px-3 py-1 bg-blue-600 text-white rounded shadow hover:bg-blue-700 text-xs transition-all">
                                    Editar
                                </button>
                                <a href="spaces_back/spaces_process.php?action=delete&id=<?php echo $space['id']; ?>" onclick="return confirm('¿Seguro que deseas eliminar este espacio?')" class="px-3 py-1 bg-red-600 text-white rounded shadow hover:bg-red-700 text-xs transition-all">
                                    Eliminar
                                </a>
                                <?php if ($space['is_active']): ?>
                                    <a href="spaces_back/spaces_process.php?action=toggle&id=<?php echo $space['id']; ?>" 
                                    class="px-3 py-1 bg-yellow-500 text-white rounded shadow hover:bg-yellow-600 text-xs transition-all">
                                        Inhabilitar
                                    </a>
                                <?php else: ?>
                                    <a href="spaces_back/spaces_process.php?action=toggle&id=<?php echo $space['id']; ?>" 
                                    class="px-3 py-1 bg-green-500 text-white rounded shadow hover:bg-green-600 text-xs transition-all">
                                        Habilitar
                                    </a>
                                <?php endif; ?>
                                <a href="space_availability.php?space_id=<?php echo $space['id']; ?>" 
                                    class="px-3 py-1 bg-indigo-500 text-white rounded shadow hover:bg-indigo-600 text-xs transition-all">
                                    Horarios
                                </a>
                                <a href="space_services.php?space_id=<?php echo $space['id']; ?>" 
                                    class="px-3 py-1 bg-green-500 text-white rounded shadow hover:bg-indigo-600 text-xs transition-all">
                                    Servicios
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modals -->
        <?php include 'includes/modals/modals_spaces.php'; ?>

    </main>
</div>

<!-- Footer -->
<?php include 'includes/footer.php'; ?>
