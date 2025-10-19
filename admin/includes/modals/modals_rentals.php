<?php
// Asegúrate de tener conexión activa en $conn
?>

<!-- Modal Nueva Categoría -->
<div id="modalCategoria" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-md">
    <div class="flex justify-between items-center p-4 border-b">
      <h3 class="text-lg font-semibold text-gray-800">Nueva Categoría</h3>
      <button type="button" class="text-gray-500 hover:text-gray-700" onclick="closeModal('modalCategoria')">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <form id="formCategory" class="p-4">
      <label class="block mb-2 text-sm font-medium text-gray-700">Nombre de la categoría</label>
      <input type="text" name="name" required class="w-full p-2 border rounded mb-4">
      <button type="submit" class="w-full py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Crear Categoría</button>
    </form>
  </div>
</div>

<!-- Modal Editar Categoría -->
<div id="modalEditCategoria" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-md">
    <div class="flex justify-between items-center p-4 border-b">
      <h3 class="text-lg font-semibold text-gray-800">Editar Categoría</h3>
      <button type="button" class="text-gray-500 hover:text-gray-700" onclick="closeModal('modalEditCategoria')">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <form id="formEditCategory" class="p-4">
      <input type="hidden" name="id" id="editCategoryId">
      <label class="block mb-2 text-sm font-medium text-gray-700">Nombre de la categoría</label>
      <input type="text" name="name" id="editCategoryName" required class="w-full p-2 border rounded mb-4">
      <button type="submit" class="w-full py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Actualizar Categoría</button>
    </form>
  </div>
</div>

<!-- Modal Nueva Subcategoría -->
<div id="modalSubcategoria" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-md">
    <div class="flex justify-between items-center p-4 border-b">
      <h3 class="text-lg font-semibold text-gray-800">Nueva Subcategoría</h3>
      <button type="button" class="text-gray-500 hover:text-gray-700" onclick="closeModal('modalSubcategoria')">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <form id="formSubcategory" class="p-4">
      <label class="block mb-2 text-sm font-medium text-gray-700">Nombre de la subcategoría</label>
      <input type="text" name="name" required class="w-full p-2 border rounded mb-4">
      <label class="block mb-2 text-sm font-medium text-gray-700">Categoría</label>
      <select name="category_id" required class="w-full p-2 border rounded mb-4">
        <option value="">Selecciona categoría</option>
        <?php
        $categoriesStmt = $conn->query("SELECT * FROM categories ORDER BY name ASC");
        $categories = $categoriesStmt->fetchAll();
        foreach($categories as $cat): ?>
          <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="w-full py-2 bg-purple-600 text-white rounded hover:bg-purple-700">Crear Subcategoría</button>
    </form>
  </div>
</div>

<!-- Modal Editar Subcategoría -->
<div id="modalEditSubcategoria" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-md">
    <div class="flex justify-between items-center p-4 border-b">
      <h3 class="text-lg font-semibold text-gray-800">Editar Subcategoría</h3>
      <button type="button" class="text-gray-500 hover:text-gray-700" onclick="closeModal('modalEditSubcategoria')">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <form id="formEditSubcategory" class="p-4">
      <input type="hidden" name="id" id="editSubcategoryId">
      <label class="block mb-2 text-sm font-medium text-gray-700">Nombre de la subcategoría</label>
      <input type="text" name="name" id="editSubcategoryName" required class="w-full p-2 border rounded mb-4">
      <label class="block mb-2 text-sm font-medium text-gray-700">Categoría</label>
      <select name="category_id" id="editSubcategoryCategory" required class="w-full p-2 border rounded mb-4">
        <option value="">Selecciona categoría</option>
        <?php foreach($categories as $cat): ?>
          <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="w-full py-2 bg-purple-600 text-white rounded hover:bg-purple-700">Actualizar Subcategoría</button>
    </form>
  </div>
</div>

<!-- Modal Nuevo Espacio -->
<div id="modalEspacio" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-lg">
    <div class="flex justify-between items-center p-4 border-b">
      <h3 class="text-lg font-semibold text-gray-800">Nuevo Espacio</h3>
      <button type="button" class="text-gray-500 hover:text-gray-700" onclick="closeModal('modalEspacio')">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <form id="formSpace" class="p-4" enctype="multipart/form-data">
      <label class="block mb-2 text-sm font-medium text-gray-700">Nombre del espacio</label>
      <input type="text" name="name" required class="w-full p-2 border rounded mb-4">
      <label class="block mb-2 text-sm font-medium text-gray-700">Categoría</label>
      <select name="category_id" required class="w-full p-2 border rounded mb-4">
        <option value="">Selecciona categoría</option>
        <?php foreach($categories as $cat): ?>
          <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
        <?php endforeach; ?>
      </select>
      <label class="block mb-2 text-sm font-medium text-gray-700">Subcategoría (opcional)</label>
      <select name="subcategory_id" class="w-full p-2 border rounded mb-4">
        <option value="">Ninguna</option>
        <?php
        $subStmt = $conn->query("SELECT * FROM subcategories ORDER BY name ASC");
        $subcategories = $subStmt->fetchAll();
        foreach($subcategories as $sub): ?>
          <option value="<?php echo $sub['id']; ?>"><?php echo htmlspecialchars($sub['name']); ?></option>
        <?php endforeach; ?>
      </select>
      <label class="block mb-2 text-sm font-medium text-gray-700">Precio Base</label>
      <input type="number" name="base_price" step="0.01" required class="w-full p-2 border rounded mb-4">
      <label class="block mb-2 text-sm font-medium text-gray-700">Imagen (opcional)</label>
      <input type="file" name="image" class="w-full mb-4">
      <button type="submit" class="w-full py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Crear Espacio</button>
    </form>
  </div>
</div>

<!-- Modal Editar Espacio -->
<div id="modalEditEspacio" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-lg">
    <div class="flex justify-between items-center p-4 border-b">
      <h3 class="text-lg font-semibold text-gray-800">Editar Espacio</h3>
      <button type="button" class="text-gray-500 hover:text-gray-700" onclick="closeModal('modalEditEspacio')">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <form id="formEditSpace" class="p-4" enctype="multipart/form-data">
      <input type="hidden" name="id" id="editSpaceId">
      <label class="block mb-2 text-sm font-medium text-gray-700">Nombre del espacio</label>
      <input type="text" name="name" id="editSpaceName" required class="w-full p-2 border rounded mb-4">
      <label class="block mb-2 text-sm font-medium text-gray-700">Categoría</label>
      <select name="category_id" id="editSpaceCategory" required class="w-full p-2 border rounded mb-4">
        <option value="">Selecciona categoría</option>
        <?php foreach($categories as $cat): ?>
          <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
        <?php endforeach; ?>
      </select>
      <label class="block mb-2 text-sm font-medium text-gray-700">Subcategoría (opcional)</label>
      <select name="subcategory_id" id="editSpaceSubcategory" class="w-full p-2 border rounded mb-4">
        <option value="">Ninguna</option>
        <?php foreach($subcategories as $sub): ?>
          <option value="<?php echo $sub['id']; ?>"><?php echo htmlspecialchars($sub['name']); ?></option>
        <?php endforeach; ?>
      </select>
      <label class="block mb-2 text-sm font-medium text-gray-700">Precio Base</label>
      <input type="number" name="base_price" id="editSpacePrice" step="0.01" required class="w-full p-2 border rounded mb-4">
      <label class="block mb-2 text-sm font-medium text-gray-700">Imagen (opcional)</label>
      <input type="file" name="image" id="editSpaceImage" class="w-full mb-4">
      <button type="submit" class="w-full py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Actualizar Espacio</button>
    </form>
  </div>
</div>

<script>
// Abrir y cerrar modales
function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
}
function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}

// Abrir modales de edición con datos precargados
function openEditCategory(id, name) {
    document.getElementById('editCategoryId').value = id;
    document.getElementById('editCategoryName').value = name;
    openModal('modalEditCategoria');
}

function openEditSubcategory(id, name, categoryId) {
    document.getElementById('editSubcategoryId').value = id;
    document.getElementById('editSubcategoryName').value = name;
    document.getElementById('editSubcategoryCategory').value = categoryId;
    openModal('modalEditSubcategoria');
}

function openEditSpace(id, name, categoryId, subcategoryId, price) {
    document.getElementById('editSpaceId').value = id;
    document.getElementById('editSpaceName').value = name;
    document.getElementById('editSpaceCategory').value = categoryId;
    document.getElementById('editSpaceSubcategory').value = subcategoryId || '';
    document.getElementById('editSpacePrice').value = price;
    openModal('modalEditEspacio');
}
</script>
