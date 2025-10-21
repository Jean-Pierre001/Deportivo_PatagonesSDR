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

            <?php
            try {
                $stmt = $conn->query("SELECT sc.*, c.name AS category_name 
                                      FROM subcategories sc
                                      LEFT JOIN categories c ON sc.category_id = c.id
                                      ORDER BY sc.parent_id ASC, sc.id ASC");
                $subcategories = $stmt->fetchAll();

                if ($subcategories) {
                    $tree = [];
                    $sub_by_id = [];
                    foreach ($subcategories as $sub) {
                        $parent_id = $sub['parent_id'] ?? 0;
                        $tree[$parent_id][] = $sub;
                        $sub_by_id[$sub['id']] = $sub;
                    }

                    function renderChildren($parent_id, $tree, $sub_by_id, $nivel = 1) {
                        if(isset($tree[$parent_id])) {
                            foreach($tree[$parent_id] as $sub) {
                                $padding = $nivel * 20;
                                $parent_name = $sub['parent_id'] ? $sub_by_id[$sub['parent_id']]['name'] : '-';

                                echo '<tr class="hover:bg-gray-50">';
                                echo '<td class="px-6 py-3 border" style="padding-left: '.$padding.'px;">'.$sub['id'].'</td>';
                                echo '<td class="px-6 py-3 border">'.htmlspecialchars($sub['name']).'</td>';
                                echo '<td class="px-6 py-3 border">'.htmlspecialchars($sub['category_name']).'</td>';
                                echo '<td class="px-6 py-3 border">'.htmlspecialchars($parent_name).'</td>';
                                echo '<td class="px-6 py-3 border">'.htmlspecialchars($sub['description']).'</td>';
                                echo '<td class="px-6 py-3 border flex gap-2">';

                                // Botón para agregar hija
                                echo '<button onclick="openAddSubSubcategoryModal('.$sub['id'].','.$sub['category_id'].',\''.addslashes($sub['name']).'\',\''.addslashes($sub['category_name']).'\')" 
                                        class="px-3 py-1 bg-green-600 text-white rounded shadow hover:bg-green-700 text-xs transition-all">
                                        + Hija
                                      </button>';

                                // Botones Editar y Eliminar
                                echo '<button onclick="openEditSubcategoryModal(
                                            '.$sub['id'].',
                                            '.$sub['category_id'].',
                                            '.($sub['parent_id'] ?? 'null').',
                                            \''.addslashes($sub['name']).'\',
                                            \''.addslashes($sub['description']).'\' )"
                                            class="px-3 py-1 bg-blue-600 text-white rounded shadow hover:bg-blue-700 text-xs transition-all">
                                            Editar
                                      </button>';
                                echo '<button onclick="confirmDelete('.$sub['id'].')" class="px-3 py-1 bg-red-600 text-white rounded shadow hover:bg-red-700 text-xs transition-all">
                                            Eliminar
                                      </button>';
                                echo '</td>';
                                echo '</tr>';

                                renderChildren($sub['id'], $tree, $sub_by_id, $nivel + 1);
                            }
                        }
                    }

                    foreach($tree[0] as $parent) {
                        echo '<div class="mb-6 border rounded-lg shadow-lg overflow-hidden">';
                        echo '<div class="bg-gray-50 px-4 py-2 font-bold text-lg flex justify-between items-center gap-2">
                                <span>'.htmlspecialchars($parent['name']).'</span>
                                <div class="flex gap-2">
                                    <a href="javascript:void(0)" onclick="openAddSubcategoryModal('.$parent['id'].', '.$parent['category_id'].')" 
                                       class="text-white bg-green-600 hover:bg-green-800 px-3 py-1 rounded-md text-sm flex items-center justify-center transition">
                                       <i class="fa-solid fa-plus mr-1"></i> Agregar Hija
                                    </a>
                                    <a href="javascript:void(0)" onclick="openEditSubcategoryModal(
                                        '.$parent['id'].',
                                        '.$parent['category_id'].',
                                        null,
                                        \''.addslashes($parent['name']).'\',
                                        \''.addslashes($parent['description']).'\' 
                                    )" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-md text-sm flex items-center justify-center transition">
                                        <i class="fa-solid fa-pen mr-1"></i> Editar
                                    </a>
                                    <a href="javascript:void(0)" onclick="confirmDelete('.$parent['id'].')" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-md text-sm flex items-center justify-center transition">
                                        <i class="fa-solid fa-trash mr-1"></i> Eliminar
                                    </a>
                                </div>
                              </div>';
                        echo '<div class="overflow-x-auto">';
                        echo '<table class="min-w-full text-sm text-gray-700 border-collapse">';
                        echo '<thead class="bg-gray-200 text-gray-800 uppercase text-xs font-semibold border-b border-gray-300">
                                <tr>
                                    <th class="px-6 py-3 border">ID</th>
                                    <th class="px-6 py-3 border">Nombre</th>
                                    <th class="px-6 py-3 border">Categoría Padre</th>
                                    <th class="px-6 py-3 border">Subcategoría Padre</th>
                                    <th class="px-6 py-3 border">Descripción</th>
                                    <th class="px-6 py-3 border text-center">Acciones</th>
                                </tr>
                              </thead>';
                        echo '<tbody>';

                        renderChildren($parent['id'], $tree, $sub_by_id);

                        echo '</tbody></table></div></div>';
                    }

                } else {
                    echo "<p class='text-center text-gray-500'>No hay subcategorías registradas</p>";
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
        </div>

        <!-- Modals -->
        <?php include 'includes/modals/modals_subcategories.php'; ?>

    </main>
</div>

<?php include 'assets/sweetalert2emergentes/alerts_subcategories.php'; ?>
<?php include 'includes/footer.php'; ?>
