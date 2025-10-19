<!-- Modal Agregar Categoría -->
<div id="modalAddCategory" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="bg-white rounded-lg w-96 p-6">
        <h3 class="text-lg font-semibold mb-4">Agregar Categoría</h3>
        <form action="categories_back/categories_process.php?action=add" method="POST">
            <label class="block text-sm font-medium mb-1">Nombre</label>
            <input type="text" name="name" class="w-full border rounded px-3 py-2 mb-3" required>
            <label class="block text-sm font-medium mb-1">Descripción</label>
            <textarea name="description" class="w-full border rounded px-3 py-2 mb-3"></textarea>
            <div class="flex justify-end">
                <button type="button" onclick="closeModal('modalAddCategory')" class="px-4 py-2 mr-2 bg-gray-300 rounded hover:bg-gray-400">Cancelar</button>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Agregar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Categoría -->
<div id="modalEditCategory" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="bg-white rounded-lg w-96 p-6">
        <h3 class="text-lg font-semibold mb-4">Editar Categoría</h3>
        <form action="categories_back/categories_process.php?action=edit" method="POST">
            <input type="hidden" name="id" id="edit_category_id">
            <label class="block text-sm font-medium mb-1">Nombre</label>
            <input type="text" name="name" id="edit_category_name" class="w-full border rounded px-3 py-2 mb-3" required>
            <label class="block text-sm font-medium mb-1">Descripción</label>
            <textarea name="description" id="edit_category_description" class="w-full border rounded px-3 py-2 mb-3"></textarea>
            <div class="flex justify-end">
                <button type="button" onclick="closeModal('modalEditCategory')" class="px-4 py-2 mr-2 bg-gray-300 rounded hover:bg-gray-400">Cancelar</button>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddCategoryModal() {
    document.getElementById('modalAddCategory').classList.remove('hidden');
}
function openEditCategoryModal(id, name, description) {
    document.getElementById('modalEditCategory').classList.remove('hidden');
    document.getElementById('edit_category_id').value = id;
    document.getElementById('edit_category_name').value = name;
    document.getElementById('edit_category_description').value = description;
}
function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
}
</script>
