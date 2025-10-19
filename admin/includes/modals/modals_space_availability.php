<!-- Modals -->
<div id="modalAddAvailability" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="bg-white rounded-lg w-96 p-6">
        <h3 class="text-lg font-semibold mb-4">Agregar Horario</h3>
        <form action="space_availability_back/space_availability_back.php?action=add" method="POST">
            <input type="hidden" name="space_id" value="<?php echo $space_id; ?>">
            
            <label class="block text-sm font-medium mb-1">Día de la semana</label>
            <select name="day_of_week" class="w-full border rounded px-3 py-2 mb-3" required>
                <option value="monday">Lunes</option>
                <option value="tuesday">Martes</option>
                <option value="wednesday">Miércoles</option>
                <option value="thursday">Jueves</option>
                <option value="friday">Viernes</option>
                <option value="saturday">Sábado</option>
                <option value="sunday">Domingo</option>
            </select>

            <label class="block text-sm font-medium mb-1">Hora Inicio</label>
            <input type="time" name="start_time" class="w-full border rounded px-3 py-2 mb-3" required>

            <label class="block text-sm font-medium mb-1">Hora Fin</label>
            <input type="time" name="end_time" class="w-full border rounded px-3 py-2 mb-3" required>

            <div class="flex justify-end">
                <button type="button" onclick="closeModal('modalAddAvailability')" class="px-4 py-2 mr-2 bg-gray-300 rounded hover:bg-gray-400">Cancelar</button>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Agregar</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEditAvailability" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="bg-white rounded-lg w-96 p-6">
        <h3 class="text-lg font-semibold mb-4">Editar Horario</h3>
        <form action="space_availability_back/space_availability_back.php?action=edit" method="POST">
            <input type="hidden" name="id" id="edit_availability_id">
            <input type="hidden" name="space_id" value="<?php echo $space_id; ?>">

            <label class="block text-sm font-medium mb-1">Día de la semana</label>
            <select name="day_of_week" id="edit_day_of_week" class="w-full border rounded px-3 py-2 mb-3" required>
                <option value="monday">Lunes</option>
                <option value="tuesday">Martes</option>
                <option value="wednesday">Miércoles</option>
                <option value="thursday">Jueves</option>
                <option value="friday">Viernes</option>
                <option value="saturday">Sábado</option>
                <option value="sunday">Domingo</option>
            </select>

            <label class="block text-sm font-medium mb-1">Hora Inicio</label>
            <input type="time" name="start_time" id="edit_start_time" class="w-full border rounded px-3 py-2 mb-3" required>

            <label class="block text-sm font-medium mb-1">Hora Fin</label>
            <input type="time" name="end_time" id="edit_end_time" class="w-full border rounded px-3 py-2 mb-3" required>

            <div class="flex justify-end">
                <button type="button" onclick="closeModal('modalEditAvailability')" class="px-4 py-2 mr-2 bg-gray-300 rounded hover:bg-gray-400">Cancelar</button>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddAvailabilityModal() {
    document.getElementById('modalAddAvailability').classList.remove('hidden');
}

function openEditAvailabilityModal(id, day, start, end) {
    document.getElementById('modalEditAvailability').classList.remove('hidden');
    document.getElementById('edit_availability_id').value = id;
    document.getElementById('edit_day_of_week').value = day;
    document.getElementById('edit_start_time').value = start;
    document.getElementById('edit_end_time').value = end;
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
}
</script>
