<!-- Modal Agregar Servicio -->
<div id="modalAddService" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden transition-opacity z-[9999]">
    <div class="bg-white rounded-xl w-full max-w-md p-8 shadow-2xl transform transition-transform scale-95">
        <h3 class="text-2xl font-semibold mb-6">Agregar Servicio</h3>
        <form action="space_services_back/space_services_back.php?action=add" method="POST" class="space-y-4">
            <input type="hidden" name="space_id" value="<?php echo $space_id; ?>">

            <div>
                <label class="block text-sm font-medium mb-1">Nombre del Servicio</label>
                <input type="text" name="name" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Precio</label>
                <input type="number" step="0.01" name="price" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400 focus:outline-none" required>
            </div>

            <div class="flex justify-end gap-3 mt-4">
                <button type="button" onclick="closeModal('modalAddService')" class="px-5 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition-all">Cancelar</button>
                <button type="submit" class="px-5 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-all">Agregar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Servicio -->
<div id="modalEditService" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden transition-opacity z-[9999]">
    <div class="bg-white rounded-xl w-full max-w-md p-8 shadow-2xl transform transition-transform scale-95">
        <h3 class="text-2xl font-semibold mb-6">Editar Servicio</h3>
        <form id="editServicesForm" action="space_services_back/space_services_back.php?action=edit" method="POST" class="space-y-4">
            <input type="hidden" name="id" id="edit_service_id">
            <input type="hidden" name="space_id" value="<?php echo $space_id; ?>">

            <div>
                <label class="block text-sm font-medium mb-1">Nombre del Servicio</label>
                <input type="text" name="name" id="edit_service_name" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Precio</label>
                <input type="number" step="0.01" name="price" id="edit_service_price" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none" required>
            </div>

            <div class="flex justify-end gap-3 mt-4">
                <button type="button" onclick="closeModal('modalEditService')" class="px-5 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition-all">Cancelar</button>
                <button type="submit" class="px-5 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-all">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddServiceModal() {
    const modal = document.getElementById('modalAddService');
    modal.classList.remove('hidden');
    setTimeout(() => modal.querySelector('div').classList.add('scale-100'), 10);
}

function openEditServiceModal(id, name, price) {
    const modal = document.getElementById('modalEditService');
    modal.classList.remove('hidden');
    setTimeout(() => modal.querySelector('div').classList.add('scale-100'), 10);
    document.getElementById('edit_service_id').value = id;
    document.getElementById('edit_service_name').value = name;
    document.getElementById('edit_service_price').value = price;
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    const container = modal.querySelector('div');
    container.classList.remove('scale-100');
    setTimeout(() => modal.classList.add('hidden'), 150);
}
</script>
