<!-- Modal Agregar Subcategoría -->
<div id="modalAddSubcategory" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="bg-white rounded-lg w-96 p-6">
        <h3 class="text-lg font-semibold mb-4">Agregar Subcategoría</h3>
        <form action="subcategories_back/subcategories_process.php?action=add" method="POST">
            <label class="block text-sm font-medium mb-1">Categoría Padre</label>
            <select name="category_id" class="w-full border rounded px-3 py-2 mb-3" required>
                <option value="">Selecciona una categoría</option>
                <?php
                $cats = $conn->query("SELECT * FROM categories ORDER BY name");
                while($c = $cats->fetch()) {
                    echo "<option value='{$c['id']}'>{$c['name']}</option>";
                }
                ?>
            </select>

            <label class="block text-sm font-medium mb-1">Subcategoría Padre (opcional)</label>
            <select name="parent_id" class="w-full border rounded px-3 py-2 mb-3">
                <option value="">Ninguna</option>
                <?php
                $subs = $conn->query("SELECT * FROM subcategories ORDER BY name");
                while($s = $subs->fetch()) {
                    echo "<option value='{$s['id']}'>{$s['name']}</option>";
                }
                ?>
            </select>

            <label class="block text-sm font-medium mb-1">Nombre</label>
            <input type="text" name="name" class="w-full border rounded px-3 py-2 mb-3" required>

            <label class="block text-sm font-medium mb-1">Descripción</label>
            <textarea name="description" class="w-full border rounded px-3 py-2 mb-3"></textarea>

            <div class="flex justify-end">
                <button type="button" onclick="closeModal('modalAddSubcategory')" class="px-4 py-2 mr-2 bg-gray-300 rounded hover:bg-gray-400">Cancelar</button>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Agregar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Subcategoría -->
<div id="modalEditSubcategory" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="bg-white rounded-lg w-96 p-6">
        <h3 class="text-lg font-semibold mb-4">Editar Subcategoría</h3>
        <form action="subcategories_back/subcategories_process.php?action=edit" method="POST">
            <input type="hidden" name="id" id="edit_subcategory_id">

            <label class="block text-sm font-medium mb-1">Categoría Padre</label>
            <select name="category_id" id="edit_category_id" class="w-full border rounded px-3 py-2 mb-3" required>
                <option value="">Selecciona una categoría</option>
                <?php
                $cats = $conn->query("SELECT * FROM categories ORDER BY name");
                while($c = $cats->fetch()) {
                    echo "<option value='{$c['id']}'>{$c['name']}</option>";
                }
                ?>
            </select>

            <label class="block text-sm font-medium mb-1">Subcategoría Padre (opcional)</label>
            <select name="parent_id" id="edit_parent_id" class="w-full border rounded px-3 py-2 mb-3">
                <option value="">Ninguna</option>
                <?php
                $subs = $conn->query("SELECT * FROM subcategories ORDER BY name");
                while($s = $subs->fetch()) {
                    echo "<option value='{$s['id']}'>{$s['name']}</option>";
                }
                ?>
            </select>

            <label class="block text-sm font-medium mb-1">Nombre</label>
            <input type="text" name="name" id="edit_subcategory_name" class="w-full border rounded px-3 py-2 mb-3" required>

            <label class="block text-sm font-medium mb-1">Descripción</label>
            <textarea name="description" id="edit_subcategory_description" class="w-full border rounded px-3 py-2 mb-3"></textarea>

            <div class="flex justify-end">
                <button type="button" onclick="closeModal('modalEditSubcategory')" class="px-4 py-2 mr-2 bg-gray-300 rounded hover:bg-gray-400">Cancelar</button>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddSubcategoryModal() {
    document.getElementById('modalAddSubcategory').classList.remove('hidden');
}
function openEditSubcategoryModal(id, category_id, parent_id, name, description) {
    document.getElementById('modalEditSubcategory').classList.remove('hidden');
    document.getElementById('edit_subcategory_id').value = id;
    document.getElementById('edit_category_id').value = category_id;
    document.getElementById('edit_parent_id').value = parent_id ?? '';
    document.getElementById('edit_subcategory_name').value = name;
    document.getElementById('edit_subcategory_description').value = description;
}
function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
}
</script>
