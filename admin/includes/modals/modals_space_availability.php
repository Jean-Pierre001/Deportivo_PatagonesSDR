<!-- Modal Agregar Horario -->
<div id="modalAddAvailability" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden transition-opacity z-[9999]">
    <div class="bg-white rounded-xl w-full max-w-2xl p-8 shadow-2xl transform transition-transform scale-95">
        <h3 class="text-2xl font-semibold mb-6">Agregar Horario</h3>
        <form action="space_availability_back/space_availability_back.php?action=add" method="POST" class="space-y-4">
            <input type="hidden" name="space_id" value="<?php echo $space_id; ?>">

            <div>
                <label class="block text-sm font-medium mb-1">Día de la semana</label>
                <select name="day_of_week" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400 focus:outline-none" required>
                    <option value="monday">Lunes</option>
                    <option value="tuesday">Martes</option>
                    <option value="wednesday">Miércoles</option>
                    <option value="thursday">Jueves</option>
                    <option value="friday">Viernes</option>
                    <option value="saturday">Sábado</option>
                    <option value="sunday">Domingo</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Hora Inicio</label>
                <input type="time" name="start_time" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Hora Fin</label>
                <input type="time" name="end_time" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400 focus:outline-none" required>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="full_day" id="add_full_day" class="h-4 w-4">
                <label for="add_full_day" class="text-sm font-medium">Día completo</label>
            </div>

            <div class="flex justify-end gap-3 mt-4">
                <button type="button" onclick="closeModal('modalAddAvailability')" class="px-5 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition-all">Cancelar</button>
                <button type="submit" class="px-5 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-all">Agregar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Horario -->
<div id="modalEditAvailability" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden transition-opacity">
    <div class="bg-white rounded-xl w-full max-w-2xl p-8 shadow-2xl transform transition-transform scale-95">
        <h3 class="text-2xl font-semibold mb-6">Editar Horario</h3>
        <form id="editAvailabityForm" action="space_availability_back/space_availability_back.php?action=edit" method="POST" class="space-y-4">
            <input type="hidden" name="id" id="edit_availability_id">
            <input type="hidden" name="space_id" value="<?php echo $space_id; ?>">

            <div>
                <label class="block text-sm font-medium mb-1">Día de la semana</label>
                <select name="day_of_week" id="edit_day_of_week" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none" required>
                    <option value="monday">Lunes</option>
                    <option value="tuesday">Martes</option>
                    <option value="wednesday">Miércoles</option>
                    <option value="thursday">Jueves</option>
                    <option value="friday">Viernes</option>
                    <option value="saturday">Sábado</option>
                    <option value="sunday">Domingo</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Hora Inicio</label>
                <input type="time" name="start_time" id="edit_start_time" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Hora Fin</label>
                <input type="time" name="end_time" id="edit_end_time" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none" required>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="full_day" id="edit_full_day" class="h-4 w-4">
                <label for="edit_full_day" class="text-sm font-medium">Día completo</label>
            </div>

            <div class="flex justify-end gap-3 mt-4">
                <button type="button" onclick="closeModal('modalEditAvailability')" class="px-5 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition-all">Cancelar</button>
                <button type="submit" class="px-5 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-all">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddAvailabilityModal() {
    const modal = document.getElementById('modalAddAvailability');
    modal.classList.remove('hidden');
    setTimeout(() => modal.querySelector('div').classList.add('scale-100'), 10);
}

function openEditAvailabilityModal(id, day, start, end, full_day) {
    const modal = document.getElementById('modalEditAvailability');
    modal.classList.remove('hidden');
    setTimeout(() => modal.querySelector('div').classList.add('scale-100'), 10);
    document.getElementById('edit_availability_id').value = id;
    document.getElementById('edit_day_of_week').value = day;
    document.getElementById('edit_start_time').value = start;
    document.getElementById('edit_end_time').value = end;
    document.getElementById('edit_full_day').checked = full_day ? true : false;
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    const container = modal.querySelector('div');
    container.classList.remove('scale-100');
    setTimeout(() => modal.classList.add('hidden'), 150);
}
</script>
