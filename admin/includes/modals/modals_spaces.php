<!-- Modal Agregar Espacio -->
<div id="modalAddSpace" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="bg-white rounded-lg w-96 p-6">
        <h3 class="text-lg font-semibold mb-4">Agregar Espacio</h3>
        <form action="spaces_back/spaces_process.php?action=add" method="POST" enctype="multipart/form-data">
            <label class="block text-sm font-medium mb-1">Nombre</label>
            <input type="text" name="name" class="w-full border rounded px-3 py-2 mb-3" required>

            <label class="block text-sm font-medium mb-1">Categoría</label>
            <select name="category_id" class="w-full border rounded px-3 py-2 mb-3" required>
                <option value="">Seleccione categoría</option>
                <?php
                $cats = $conn->query("SELECT * FROM categories ORDER BY name");
                while($c = $cats->fetch()) {
                    echo "<option value='{$c['id']}'>{$c['name']}</option>";
                }
                ?>
            </select>

            <label class="block text-sm font-medium mb-1">Subcategoría (opcional)</label>
            <select name="subcategory_id" class="w-full border rounded px-3 py-2 mb-3">
                <option value="">Sin subcategoría</option>
                <?php
                $subs = $conn->query("SELECT * FROM subcategories ORDER BY name");
                while($s = $subs->fetch()) {
                    echo "<option value='{$s['id']}'>{$s['name']}</option>";
                }
                ?>
            </select>

            <label class="block text-sm font-medium mb-1">Precio Base</label>
            <input type="number" step="0.01" name="base_price" class="w-full border rounded px-3 py-2 mb-3" value="0.00" required>

            <label class="block text-sm font-medium mb-1">Imagen (opcional)</label>
            <input type="file" name="image" class="w-full border rounded px-3 py-2 mb-3">

            <div class="flex justify-end">
                <button type="button" onclick="closeModal('modalAddSpace')" class="px-4 py-2 mr-2 bg-gray-300 rounded hover:bg-gray-400">Cancelar</button>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Agregar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Espacio -->
<div id="modalEditSpace" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="bg-white rounded-lg w-96 p-6">
        <h3 class="text-lg font-semibold mb-4">Editar Espacio</h3>
        <form action="spaces_back/spaces_process.php?action=edit" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" id="edit_space_id">

            <label class="block text-sm font-medium mb-1">Nombre</label>
            <input type="text" name="name" id="edit_space_name" class="w-full border rounded px-3 py-2 mb-3" required>

            <label class="block text-sm font-medium mb-1">Categoría</label>
            <select name="category_id" id="edit_space_category" class="w-full border rounded px-3 py-2 mb-3" required>
                <option value="">Seleccione categoría</option>
                <?php
                $cats = $conn->query("SELECT * FROM categories ORDER BY name");
                while($c = $cats->fetch()) {
                    echo "<option value='{$c['id']}'>{$c['name']}</option>";
                }
                ?>
            </select>

            <label class="block text-sm font-medium mb-1">Subcategoría (opcional)</label>
            <select name="subcategory_id" id="edit_space_subcategory" class="w-full border rounded px-3 py-2 mb-3">
                <option value="">Sin subcategoría</option>
                <?php
                $subs = $conn->query("SELECT * FROM subcategories ORDER BY name");
                while($s = $subs->fetch()) {
                    echo "<option value='{$s['id']}'>{$s['name']}</option>";
                }
                ?>
            </select>

            <label class="block text-sm font-medium mb-1">Precio Base</label>
            <input type="number" step="0.01" name="base_price" id="edit_space_price" class="w-full border rounded px-3 py-2 mb-3" required>

            <label class="block text-sm font-medium mb-1">Imagen (opcional)</label>
            <input type="file" name="image" class="w-full border rounded px-3 py-2 mb-3">

            <div class="flex justify-end">
                <button type="button" onclick="closeModal('modalEditSpace')" class="px-4 py-2 mr-2 bg-gray-300 rounded hover:bg-gray-400">Cancelar</button>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddSpaceModal() {
    document.getElementById('modalAddSpace').classList.remove('hidden');
}
function openEditSpaceModal(id, category_id, subcategory_id, name, price, disable_start, disable_end) {
    document.getElementById('modalEditSpace').classList.remove('hidden');
    document.getElementById('edit_space_id').value = id;
    document.getElementById('edit_space_name').value = name;
    document.getElementById('edit_space_category').value = category_id;
    document.getElementById('edit_space_subcategory').value = subcategory_id ?? '';
    document.getElementById('edit_space_price').value = price;
}
function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
}
</script>
