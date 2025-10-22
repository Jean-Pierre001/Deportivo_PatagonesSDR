<!-- Modal Agregar Cliente -->
<div id="addCustomerModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden z-[9999]">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
    <h3 class="text-xl font-semibold mb-4">Agregar Cliente</h3>
    <form action="customers_back/customers_process.php?action=add" method="POST" enctype="multipart/form-data" class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Nombre</label>
        <input type="text" name="full_name" required class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Teléfono</label>
        <input type="text" name="phone" required class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Contraseña</label>
        <input type="password" name="password" required class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Foto de Perfil</label>
        <input type="file" name="profile_photo" accept="image/*" class="w-full border rounded px-3 py-2">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Socio</label>
        <select name="is_member" class="w-full border rounded px-3 py-2">
          <option value="1">Sí</option>
          <option value="0" selected>No</option>
        </select>
      </div>
      <div class="flex justify-end gap-2 mt-4">
        <button type="button" onclick="closeAddCustomerModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancelar</button>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Guardar</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Editar Cliente -->
<div id="editCustomerModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden z-[9999]">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
    <h3 class="text-xl font-semibold mb-4">Editar Cliente</h3>
    <form id="editCustomerForm" action="customers_back/customers_process.php?action=edit" method="POST" enctype="multipart/form-data" class="space-y-4">
      <input type="hidden" name="id" id="edit_customer_id">
      <div>
        <label class="block text-sm font-medium text-gray-700">Nombre</label>
        <input type="text" name="full_name" id="edit_customer_name" required class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" id="edit_customer_email" class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Teléfono</label>
        <input type="text" name="phone" id="edit_customer_phone" required class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Nueva Contraseña (opcional)</label>
        <input type="password" name="password" placeholder="Dejar vacío para no cambiar" class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Foto de Perfil</label>
        <input type="file" name="profile_photo" accept="image/*" class="w-full border rounded px-3 py-2">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Socio</label>
        <select name="is_member" id="edit_customer_member" class="w-full border rounded px-3 py-2">
          <option value="1">Sí</option>
          <option value="0">No</option>
        </select>
      </div>
      <div class="flex justify-end gap-2 mt-4">
        <button type="button" onclick="closeEditCustomerModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancelar</button>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Actualizar</button>
      </div>
    </form>
  </div>
</div>

<script>
function openAddCustomerModal() {
    document.getElementById('addCustomerModal').classList.remove('hidden');
}
function closeAddCustomerModal() {
    document.getElementById('addCustomerModal').classList.add('hidden');
}
function openEditCustomerModal(id, name, email, phone, is_member, profile_photo) {
    document.getElementById('edit_customer_id').value = id;
    document.getElementById('edit_customer_name').value = name;
    document.getElementById('edit_customer_email').value = email;
    document.getElementById('edit_customer_phone').value = phone;
    document.getElementById('edit_customer_member').value = is_member;
    document.getElementById('editCustomerModal').classList.remove('hidden');
}
function closeEditCustomerModal() {
    document.getElementById('editCustomerModal').classList.add('hidden');
}
</script>
