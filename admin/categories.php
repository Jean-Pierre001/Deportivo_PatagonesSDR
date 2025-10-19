<?php 
$page_title = "Gestión de Categorías";
include 'includes/header.php'; 
?>

<div class="flex h-screen overflow-hidden">

    <?php include 'includes/sidebar.php'; ?>

    <main class="flex-1 overflow-y-auto dashboard-bg">

        <?php include 'includes/navbar.php'; ?>

        <div class="p-6">
            <h2 class="text-2xl font-semibold text-patagones-text-dark mb-1">Gestión de Categorías</h2>
            <p class="text-sm text-patagones-text-light mb-6">
                Aquí puedes agregar, editar y eliminar las categorías de los espacios.
            </p>

            <!-- Botón Agregar -->
            <button onclick="openAddCategoryModal()" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 mb-4">
                + Agregar Categoría
            </button>

            <!-- Tabla de Categorías -->
            <div class="overflow-x-auto">
                <table class="min-w-full bg-gray-800 text-gray-200 rounded-lg shadow-lg">
                    <thead class="bg-gray-900 text-gray-300">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Nombre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Descripción</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include 'includes/conn.php';
                        $stmt = $conn->query("SELECT * FROM categories ORDER BY id DESC");
                        while($cat = $stmt->fetch()) {
                        ?>
                        <tr class="border-b border-gray-700 hover:bg-gray-700 transition-colors">
                            <td class="px-6 py-4"><?php echo $cat['id']; ?></td>
                            <td class="px-6 py-4"><?php echo htmlspecialchars($cat['name']); ?></td>
                            <td class="px-6 py-4"><?php echo htmlspecialchars($cat['description']); ?></td>
                            <td class="px-6 py-4 flex gap-2">
                                <button onclick="openEditCategoryModal(<?php echo $cat['id']; ?>,'<?php echo addslashes($cat['name']); ?>','<?php echo addslashes($cat['description']); ?>')" class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs">
                                    Editar
                                </button>
                                <a href="categories_back/categories_process.php?action=delete&id=<?php echo $cat['id']; ?>" onclick="return confirm('¿Seguro que deseas eliminar esta categoría?')" class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-xs">
                                    Eliminar
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php include 'includes/modals/modals_categories.php'; ?>

    </main>
</div>
</body>
</html>
