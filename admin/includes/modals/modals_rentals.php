<?php
// Asegúrate de tener conexión activa en $conn
?>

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
      <input type="file" name="image" id="newSpaceImage" class="w-full mb-2">

      <!-- Vista previa de imagen antes de subir -->
      <div id="newSpacePreview" class="mb-4">
        <img src="" alt="Vista previa" id="newSpacePreviewImg" class="w-full h-56 object-cover rounded" style="display:none;">
      </div>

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
      <input type="file" name="image" id="editSpaceImage" class="w-full mb-2">

      <!-- Vista previa de imagen actual -->
      <div id="editSpacePreview" class="mb-4">
        <img src="" alt="Vista previa" id="editSpacePreviewImg" class="w-full h-56 object-cover rounded" style="display:none;">
      </div>

      <button type="submit" class="w-full py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Actualizar Espacio</button>
    </form>
  </div>
</div>

<script>
// Abrir y cerrar modales
function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

// Abrir modal de edición con datos y vista previa de imagen
function openEditSpace(id, name, categoryId, subcategoryId, price, imagePath) {
    document.getElementById('editSpaceId').value = id;
    document.getElementById('editSpaceName').value = name;
    document.getElementById('editSpaceCategory').value = categoryId;
    document.getElementById('editSpaceSubcategory').value = subcategoryId || '';
    document.getElementById('editSpacePrice').value = price;

    const previewImg = document.getElementById('editSpacePreviewImg');
    if(imagePath){
        previewImg.src = '../uploads/img/' + imagePath;
        previewImg.style.display = 'block';
    } else {
        previewImg.src = '';
        previewImg.style.display = 'none';
    }

    openModal('modalEditEspacio');
}

// Vista previa al seleccionar nueva imagen en creación
document.getElementById('newSpaceImage').addEventListener('change', function(event){
    const file = event.target.files[0];
    const previewImg = document.getElementById('newSpacePreviewImg');
    if(file){
        previewImg.src = URL.createObjectURL(file);
        previewImg.style.display = 'block';
    } else {
        previewImg.style.display = 'none';
    }
});

// Vista previa al seleccionar nueva imagen en edición
document.getElementById('editSpaceImage').addEventListener('change', function(event){
    const file = event.target.files[0];
    const previewImg = document.getElementById('editSpacePreviewImg');
    if(file){
        previewImg.src = URL.createObjectURL(file);
        previewImg.style.display = 'block';
    }
});
</script>
