<!-- Modal Agregar Espacio -->
<div id="modalAddSpace" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden transition-opacity z-[9999]">
    <div class="bg-white rounded-xl w-full max-w-2xl p-8 shadow-2xl transform transition-transform scale-95">
        <h3 class="text-2xl font-semibold mb-6">Agregar Espacio</h3>
        <form action="spaces_back/spaces_process.php?action=add" method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Nombre</label>
                <input type="text" name="name" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Teléfono Encargado (opcional)</label>
                <input type="text" name="attendant_phone" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400 focus:outline-none" placeholder="Ej: 12345678">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Categoría</label>
                <select name="category_id" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400 focus:outline-none" required>
                    <option value="">Seleccione categoría</option>
                    <?php
                    $cats = $conn->query("SELECT * FROM categories ORDER BY name");
                    while($c = $cats->fetch()) {
                        echo "<option value='{$c['id']}'>{$c['name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Subcategoría (opcional)</label>
                <select name="subcategory_id" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400 focus:outline-none">
                    <option value="">Sin subcategoría</option>
                    <?php
                    $subs = $conn->query("SELECT * FROM subcategories ORDER BY name");
                    while($s = $subs->fetch()) {
                        echo "<option value='{$s['id']}'>{$s['name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Precio Base</label>
                <input type="number" step="0.01" name="base_price" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400 focus:outline-none" value="0.00" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Imagen (opcional)</label>
                <input type="file" name="image" class="w-full border rounded-lg px-4 py-3">
            </div>

            <div class="flex justify-end gap-3 mt-4">
                <button type="button" onclick="closeModal('modalAddSpace')" class="px-5 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition-all">Cancelar</button>
                <button type="submit" class="px-5 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-all">Agregar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Espacio -->
<div id="modalEditSpace" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden transition-opacity z-[9999]">
    <div class="bg-white rounded-xl w-full max-w-2xl p-8 shadow-2xl transform transition-transform scale-95">
        <h3 class="text-2xl font-semibold mb-6">Editar Espacio</h3>
        <form id="editSpaceForm" action="spaces_back/spaces_process.php?action=edit" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="id" id="edit_space_id">

            <div>
                <label class="block text-sm font-medium mb-1">Nombre</label>
                <input type="text" name="name" id="edit_space_name" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Teléfono Encargado (opcional)</label>
                <input type="text" name="attendant_phone" id="edit_space_attendant_phone" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none" placeholder="Ej: 12345678">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Categoría</label>
                <select name="category_id" id="edit_space_category" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none" required>
                    <option value="">Seleccione categoría</option>
                    <?php
                    $cats = $conn->query("SELECT * FROM categories ORDER BY name");
                    while($c = $cats->fetch()) {
                        echo "<option value='{$c['id']}'>{$c['name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Subcategoría (opcional)</label>
                <select name="subcategory_id" id="edit_space_subcategory" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    <option value="">Sin subcategoría</option>
                    <?php
                    $subs = $conn->query("SELECT * FROM subcategories ORDER BY name");
                    while($s = $subs->fetch()) {
                        echo "<option value='{$s['id']}'>{$s['name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Precio Base</label>
                <input type="number" step="0.01" name="base_price" id="edit_space_price" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Imagen (opcional)</label>
                <input type="file" name="image" class="w-full border rounded-lg px-4 py-3">
            </div>

            <div class="flex justify-end gap-3 mt-4">
                <button type="button" onclick="closeModal('modalEditSpace')" class="px-5 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition-all">Cancelar</button>
                <button type="submit" class="px-5 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-all">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddSpaceModal() {
    const modal = document.getElementById('modalAddSpace');
    modal.classList.remove('hidden');
    setTimeout(() => modal.querySelector('div').classList.add('scale-100'), 10);
}
function openEditSpaceModal(id, category_id, subcategory_id, name, price, disable_start, disable_end, attendant_phone) {
    const modal = document.getElementById('modalEditSpace');
    modal.classList.remove('hidden');
    setTimeout(() => modal.querySelector('div').classList.add('scale-100'), 10);
    document.getElementById('edit_space_id').value = id;
    document.getElementById('edit_space_name').value = name;
    document.getElementById('edit_space_attendant_phone').value = attendant_phone ?? '';
    document.getElementById('edit_space_category').value = category_id;
    document.getElementById('edit_space_subcategory').value = subcategory_id ?? '';
    document.getElementById('edit_space_price').value = price;
}
function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    const container = modal.querySelector('div');
    container.classList.remove('scale-100');
    setTimeout(() => modal.classList.add('hidden'), 150);
}
</script>
