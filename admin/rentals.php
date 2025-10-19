<?php 
$page_title = "Gestión de Espacios";
include 'includes/header.php'; 
?>
<div class="flex h-screen overflow-hidden">

    <?php include 'includes/sidebar.php'; ?>

    <main class="flex-1 overflow-y-auto dashboard-bg">

        <?php include 'includes/navbar.php'; ?>

        <div class="p-6">
            <!-- Título y botones -->
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6 gap-4">
                <div>
                    <h2 class="text-2xl font-semibold text-gray-800">Gestión de Espacios</h2>
                    <p class="text-sm text-gray-600">Aquí puedes ver, agregar o modificar las categorías, subcategorías y espacios.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button onclick="openModal('modalCategoria')" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 shadow">+ Nueva Categoría</button>
                    <button onclick="openModal('modalSubcategoria')" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 shadow">+ Nueva Subcategoría</button>
                    <button onclick="openModal('modalEspacio')" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 shadow">+ Nuevo Espacio</button>
                </div>
            </div>

            <?php
            include 'includes/conn.php';

            $categoriesStmt = $conn->query("SELECT * FROM categories ORDER BY name ASC");
            $categories = $categoriesStmt->fetchAll();

            foreach($categories as $cat):
            ?>
                <div class="mb-8 bg-gray-50 shadow rounded-lg">
                    <div class="flex justify-between items-center px-4 py-3 border-b border-gray-200 bg-gray-100 rounded-t-lg">
                        <h3 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($cat['name']); ?></h3>
                        <div class="flex gap-2">
                            <a href="#" onclick="openEditCategory(<?php echo $cat['id']; ?>,'<?php echo htmlspecialchars($cat['name']); ?>')" class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 text-sm">Editar</a>
                            <a href="eliminar_categoria.php?id=<?php echo $cat['id']; ?>" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-sm">Eliminar</a>
                        </div>
                    </div>

                    <div class="p-4 space-y-4">
                        <?php
                        // Subcategorías
                        $subStmt = $conn->prepare("SELECT * FROM subcategories WHERE category_id = ? ORDER BY name ASC");
                        $subStmt->execute([$cat['id']]);
                        $subcategories = $subStmt->fetchAll();

                        foreach($subcategories as $sub):
                        ?>
                            <div class="bg-white shadow rounded-lg border border-gray-200">
                                <div class="flex justify-between items-center px-4 py-2 border-b border-gray-100">
                                    <h4 class="text-md font-medium text-gray-800"><?php echo htmlspecialchars($sub['name']); ?></h4>
                                    <div class="flex gap-2">
                                        <a href="#" onclick="openEditSubcategory(<?php echo $sub['id']; ?>,'<?php echo htmlspecialchars($sub['name']); ?>',<?php echo $cat['id']; ?>)" class="px-2 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs">Editar</a>
                                        <a href="eliminar_subcategoria.php?id=<?php echo $sub['id']; ?>" class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-xs">Eliminar</a>
                                    </div>
                                </div>

                                <div class="p-3 space-y-3">
                                    <?php
                                    $spacesStmt = $conn->prepare("SELECT * FROM spaces WHERE subcategory_id = ? ORDER BY name ASC");
                                    $spacesStmt->execute([$sub['id']]);
                                    $subSpaces = $spacesStmt->fetchAll();

                                    foreach($subSpaces as $space):
                                        $servicesStmt = $conn->prepare("SELECT name, price FROM extra_services WHERE space_id = ?");
                                        $servicesStmt->execute([$space['id']]);
                                        $services = $servicesStmt->fetchAll();
                                    ?>
                                        <div class="flex justify-between items-center bg-gray-50 p-3 rounded shadow-sm hover:shadow-md transition-shadow">
                                            <div>
                                                <span class="font-medium text-gray-800"><?php echo htmlspecialchars($space['name']); ?></span>
                                                <div class="text-gray-600 text-sm mt-1">
                                                    Precio base: $<?php echo number_format($space['base_price'],2); ?>
                                                </div>
                                                <?php if($services): ?>
                                                    <ul class="list-disc list-inside text-gray-700 text-sm mt-1">
                                                        <?php foreach($services as $svc): ?>
                                                            <li><?php echo htmlspecialchars($svc['name'])." ($".$svc['price'].")"; ?></li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                <?php else: ?>
                                                    <span class="text-gray-400 text-sm">Sin servicios</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="flex gap-2">
                                                <a href="#" onclick="openEditSpace(<?php echo $space['id']; ?>,'<?php echo htmlspecialchars($space['name']); ?>',<?php echo $cat['id']; ?>,<?php echo $sub['id']; ?>,<?php echo $space['base_price']; ?>)" class="px-2 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs">Editar</a>
                                                <a href="inhabilitar_espacio.php?id=<?php echo $space['id']; ?>" class="px-2 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-xs">Inhabilitar</a>
                                                <a href="eliminar_espacio.php?id=<?php echo $space['id']; ?>" class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-xs">Eliminar</a>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <?php
                        // Espacios sin subcategoría
                        $spacesStmt = $conn->prepare("SELECT * FROM spaces WHERE category_id = ? AND subcategory_id IS NULL ORDER BY name ASC");
                        $spacesStmt->execute([$cat['id']]);
                        $spacesNoSub = $spacesStmt->fetchAll();

                        foreach($spacesNoSub as $space):
                            $servicesStmt = $conn->prepare("SELECT name, price FROM extra_services WHERE space_id = ?");
                            $servicesStmt->execute([$space['id']]);
                            $services = $servicesStmt->fetchAll();
                        ?>
                            <div class="flex justify-between items-center bg-white p-3 rounded shadow-sm hover:shadow-md transition-shadow">
                                <div>
                                    <span class="font-medium text-gray-800"><?php echo htmlspecialchars($space['name']); ?></span>
                                    <div class="text-gray-600 text-sm mt-1">
                                        Precio base: $<?php echo number_format($space['base_price'],2); ?>
                                    </div>
                                    <?php if($services): ?>
                                        <ul class="list-disc list-inside text-gray-700 text-sm mt-1">
                                            <?php foreach($services as $svc): ?>
                                                <li><?php echo htmlspecialchars($svc['name'])." ($".$svc['price'].")"; ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php else: ?>
                                        <span class="text-gray-400 text-sm">Sin servicios</span>
                                    <?php endif; ?>
                                </div>
                                <div class="flex gap-2">
                                    <a href="#" onclick="openEditSpace(<?php echo $space['id']; ?>,'<?php echo htmlspecialchars($space['name']); ?>',<?php echo $cat['id']; ?>,null,<?php echo $space['base_price']; ?>)" class="px-2 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs">Editar</a>
                                    <a href="inhabilitar_espacio.php?id=<?php echo $space['id']; ?>" class="px-2 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-xs">Inhabilitar</a>
                                    <a href="eliminar_espacio.php?id=<?php echo $space['id']; ?>" class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-xs">Eliminar</a>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </main>
</div>

<?php include 'includes/modals/modals_rentals.php'; ?>

<script>
// Abrir y cerrar modales
function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

// Abrir modales de edición
function openEditCategory(id, name){ document.getElementById('editCategoryId').value = id; document.getElementById('editCategoryName').value = name; openModal('modalEditCategoria'); }
function openEditSubcategory(id, name, categoryId){ document.getElementById('editSubcategoryId').value = id; document.getElementById('editSubcategoryName').value = name; document.getElementById('editSubcategoryCategory').value = categoryId; openModal('modalEditSubcategoria'); }
function openEditSpace(id, name, categoryId, subcategoryId, price){ document.getElementById('editSpaceId').value = id; document.getElementById('editSpaceName').value = name; document.getElementById('editSpaceCategory').value = categoryId; document.getElementById('editSpaceSubcategory').value = subcategoryId || ''; document.getElementById('editSpacePrice').value = price; openModal('modalEditEspacio'); }

// AJAX para creación
document.addEventListener("DOMContentLoaded", function() {
    document.getElementById('formCategory').addEventListener('submit', function(e){
        e.preventDefault();
        fetch('rentals_back/create_category.php', { method:'POST', body: new FormData(this)})
        .then(res => res.json()).then(data => { alert(data.message); if(data.status === 'success') location.reload(); });
    });

    document.getElementById('formSubcategory').addEventListener('submit', function(e){
        e.preventDefault();
        fetch('rentals_back/create_subcategory.php', { method:'POST', body: new FormData(this)})
        .then(res => res.json()).then(data => { alert(data.message); if(data.status === 'success') location.reload(); });
    });

    document.getElementById('formSpace').addEventListener('submit', function(e){
        e.preventDefault();
        fetch('rentals_back/create_space.php', { method:'POST', body: new FormData(this)})
        .then(res => res.json()).then(data => { alert(data.message); if(data.status === 'success') location.reload(); });
    });
});
</script>

<script>
// Abrir y cerrar modales
function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

// Abrir modales de edición
function openEditCategory(id, name){ 
    document.getElementById('editCategoryId').value = id; 
    document.getElementById('editCategoryName').value = name; 
    openModal('modalEditCategoria'); 
}

function openEditSubcategory(id, name, categoryId){ 
    document.getElementById('editSubcategoryId').value = id; 
    document.getElementById('editSubcategoryName').value = name; 
    document.getElementById('editSubcategoryCategory').value = categoryId; 
    openModal('modalEditSubcategoria'); 
}

function openEditSpace(id, name, categoryId, subcategoryId, price){ 
    document.getElementById('editSpaceId').value = id; 
    document.getElementById('editSpaceName').value = name; 
    document.getElementById('editSpaceCategory').value = categoryId; 
    document.getElementById('editSpaceSubcategory').value = subcategoryId || ''; 
    document.getElementById('editSpacePrice').value = price; 
    openModal('modalEditEspacio'); 
}

// AJAX para creación y edición
document.addEventListener("DOMContentLoaded", function() {
    // Crear categoría
    document.getElementById('formCategory').addEventListener('submit', function(e){
        e.preventDefault();
        fetch('rentals_back/create_category.php', { method:'POST', body: new FormData(this)})
        .then(res => res.json()).then(data => { alert(data.message); if(data.status==='success') location.reload(); });
    });

    // Editar categoría
    document.getElementById('formEditCategory').addEventListener('submit', function(e){
        e.preventDefault();
        fetch('rentals_back/edit_category.php', { method:'POST', body: new FormData(this)})
        .then(res => res.json()).then(data => { alert(data.message); if(data.status==='success') location.reload(); });
    });

    // Crear subcategoría
    document.getElementById('formSubcategory').addEventListener('submit', function(e){
        e.preventDefault();
        fetch('rentals_back/create_subcategory.php', { method:'POST', body: new FormData(this)})
        .then(res => res.json()).then(data => { alert(data.message); if(data.status==='success') location.reload(); });
    });

    // Editar subcategoría
    document.getElementById('formEditSubcategory').addEventListener('submit', function(e){
        e.preventDefault();
        fetch('rentals_back/edit_subcategory.php', { method:'POST', body: new FormData(this)})
        .then(res => res.json()).then(data => { alert(data.message); if(data.status==='success') location.reload(); });
    });

    // Crear espacio
    document.getElementById('formSpace').addEventListener('submit', function(e){
        e.preventDefault();
        fetch('rentals_back/create_space.php', { method:'POST', body: new FormData(this)})
        .then(res => res.json()).then(data => { alert(data.message); if(data.status==='success') location.reload(); });
    });

    // Editar espacio
    document.getElementById('formEditSpace').addEventListener('submit', function(e){
        e.preventDefault();
        fetch('rentals_back/edit_space.php', { method:'POST', body: new FormData(this)})
        .then(res => res.json()).then(data => { alert(data.message); if(data.status==='success') location.reload(); });
    });
});
</script>

</body>
</html>
