<!-- Modal Agregar Categoría -->
<div id="modalAddCategory" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden transition-opacity z-[9999]">
    <div class="bg-white rounded-xl w-full max-w-2xl p-8 shadow-2xl transform transition-transform scale-95">
        <h3 class="text-2xl font-semibold mb-6">Agregar Categoría</h3>
        <form action="categories_back/categories_process.php?action=add" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Nombre</label>
                <input type="text" name="name" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400 focus:outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Descripción</label>
                <textarea name="description" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400 focus:outline-none"></textarea>
            </div>
            <div class="flex justify-end gap-3 mt-4">
                <button type="button" onclick="closeModal('modalAddCategory')" class="px-5 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition-all">Cancelar</button>
                <button type="submit" class="px-5 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-all">Agregar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Categoría -->
<div id="modalEditCategory" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden transition-opacity z-[9999]">
    <div class="bg-white rounded-xl w-full max-w-2xl p-8 shadow-2xl transform transition-transform scale-95">
        <h3 class="text-2xl font-semibold mb-6">Editar Categoría</h3>
        <form id="editCategoryForm" action="categories_back/categories_process.php?action=edit" method="POST" class="space-y-4">
            <input type="hidden" name="id" id="edit_category_id">
            <div>
                <label class="block text-sm font-medium mb-1">Nombre</label>
                <input type="text" name="name" id="edit_category_name" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Descripción</label>
                <textarea name="description" id="edit_category_description" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"></textarea>
            </div>
            <div class="flex justify-end gap-3 mt-4">
                <button type="button" onclick="closeModal('modalEditCategory')" class="px-5 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition-all">Cancelar</button>
                <button type="submit" class="px-5 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-all">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddCategoryModal() {
    const modal = document.getElementById('modalAddCategory');
    modal.classList.remove('hidden');
    setTimeout(() => modal.querySelector('div').classList.add('scale-100'), 10);
}
function openEditCategoryModal(id, name, description) {
    const modal = document.getElementById('modalEditCategory');
    modal.classList.remove('hidden');
    setTimeout(() => modal.querySelector('div').classList.add('scale-100'), 10);
    document.getElementById('edit_category_id').value = id;
    document.getElementById('edit_category_name').value = name;
    document.getElementById('edit_category_description').value = description;
}
function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    const container = modal.querySelector('div');
    container.classList.remove('scale-100');
    setTimeout(() => modal.classList.add('hidden'), 150);
}
</script>
