<!-- Modal Agregar Subcategoría (raíz o nivel base) -->
<div id="modalAddSubcategory" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden transition-opacity z-[9999]">
    <div class="bg-white rounded-xl w-full max-w-2xl p-8 shadow-2xl transform transition-transform scale-95">
        <h3 class="text-2xl font-semibold mb-6">Agregar Subcategoría</h3>
        <form action="subcategories_back/subcategories_process.php?action=add" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Categoría Padre</label>
                <select name="category_id" id="add_category_id" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400 focus:outline-none" required>
                    <option value="">Selecciona una categoría</option>
                    <?php
                    $cats = $conn->query("SELECT * FROM categories ORDER BY name");
                    while($c = $cats->fetch()) {
                        echo "<option value='{$c['id']}'>{$c['name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Subcategoría Padre (opcional)</label>
                <select name="parent_id" id="add_parent_id" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400 focus:outline-none">
                    <option value="">Ninguna</option>
                    <?php
                    $subs = $conn->query("SELECT * FROM subcategories ORDER BY name");
                    while($s = $subs->fetch()) {
                        echo "<option value='{$s['id']}'>{$s['name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nombre</label>
                <input type="text" name="name" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Descripción</label>
                <textarea name="description" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400 focus:outline-none"></textarea>
            </div>

            <div class="flex justify-end gap-3 mt-4">
                <button type="button" onclick="closeModal('modalAddSubcategory')" class="px-5 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition-all">Cancelar</button>
                <button type="submit" class="px-5 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-all">Agregar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Agregar Sub-Subcategoría -->
<div id="modalAddSubSubcategory" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden transition-opacity">
    <div class="bg-white rounded-xl w-full max-w-2xl p-8 shadow-2xl transform transition-transform scale-95">
        <h3 class="text-2xl font-semibold mb-6">Agregar Subcategoría Hija</h3>
        <form action="subcategories_back/subcategories_process.php?action=add" method="POST" class="space-y-4">
            <input type="hidden" name="parent_id" id="add_subsub_parent_id">
            <input type="hidden" name="category_id" id="add_subsub_category_id">

            <div>
                <label class="block text-sm font-medium mb-1">Categoría Padre</label>
                <input type="text" id="display_category_name" class="w-full border rounded-lg px-4 py-3 bg-gray-100 text-gray-600" disabled>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Subcategoría Padre</label>
                <input type="text" id="display_parent_name" class="w-full border rounded-lg px-4 py-3 bg-gray-100 text-gray-600" disabled>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nombre</label>
                <input type="text" name="name" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Descripción</label>
                <textarea name="description" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400 focus:outline-none"></textarea>
            </div>

            <div class="flex justify-end gap-3 mt-4">
                <button type="button" onclick="closeModal('modalAddSubSubcategory')" class="px-5 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition-all">Cancelar</button>
                <button type="submit" class="px-5 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-all">Agregar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Subcategoría -->
<div id="modalEditSubcategory" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden transition-opacity">
    <div class="bg-white rounded-xl w-full max-w-2xl p-8 shadow-2xl transform transition-transform scale-95">
        <h3 class="text-2xl font-semibold mb-6">Editar Subcategoría</h3>
        <form id="editSubcategoryForm" action="subcategories_back/subcategories_process.php?action=edit" method="POST" class="space-y-4">
            <input type="hidden" name="id" id="edit_subcategory_id">

            <div>
                <label class="block text-sm font-medium mb-1">Categoría Padre</label>
                <select name="category_id" id="edit_category_id" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none" required>
                    <option value="">Selecciona una categoría</option>
                    <?php
                    $cats = $conn->query("SELECT * FROM categories ORDER BY name");
                    while($c = $cats->fetch()) {
                        echo "<option value='{$c['id']}'>{$c['name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Subcategoría Padre (opcional)</label>
                <select name="parent_id" id="edit_parent_id" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    <option value="">Ninguna</option>
                    <?php
                    $subs = $conn->query("SELECT * FROM subcategories ORDER BY name");
                    while($s = $subs->fetch()) {
                        echo "<option value='{$s['id']}'>{$s['name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nombre</label>
                <input type="text" name="name" id="edit_subcategory_name" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Descripción</label>
                <textarea name="description" id="edit_subcategory_description" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"></textarea>
            </div>

            <div class="flex justify-end gap-3 mt-4">
                <button type="button" onclick="closeModal('modalEditSubcategory')" class="px-5 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition-all">Cancelar</button>
                <button type="submit" class="px-5 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-all">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddSubcategoryModal(parent_id = null, category_id = null) {
    const modal = document.getElementById('modalAddSubcategory');
    modal.classList.remove('hidden');
    setTimeout(() => modal.querySelector('div').classList.add('scale-100'), 10);

    if (category_id) modal.querySelector('#add_category_id').value = category_id;
    if (parent_id) modal.querySelector('#add_parent_id').value = parent_id;
}

function openAddSubSubcategoryModal(parent_id, category_id, parent_name, category_name) {
    const modal = document.getElementById('modalAddSubSubcategory');
    modal.classList.remove('hidden');
    setTimeout(() => modal.querySelector('div').classList.add('scale-100'), 10);

    document.getElementById('add_subsub_parent_id').value = parent_id;
    document.getElementById('add_subsub_category_id').value = category_id;
    document.getElementById('display_parent_name').value = parent_name;
    document.getElementById('display_category_name').value = category_name;
}

function openEditSubcategoryModal(id, category_id, parent_id, name, description) {
    const modal = document.getElementById('modalEditSubcategory');
    modal.classList.remove('hidden');
    setTimeout(() => modal.querySelector('div').classList.add('scale-100'), 10);

    document.getElementById('edit_subcategory_id').value = id;
    document.getElementById('edit_category_id').value = category_id;
    document.getElementById('edit_parent_id').value = parent_id ?? '';
    document.getElementById('edit_subcategory_name').value = name;
    document.getElementById('edit_subcategory_description').value = description;
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    const container = modal.querySelector('div');
    container.classList.remove('scale-100');
    setTimeout(() => modal.classList.add('hidden'), 150);
}
</script>
