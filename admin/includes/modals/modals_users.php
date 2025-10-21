<!-- Modal Agregar Usuario -->
<div id="addUserModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden z-[9999]">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
    <h3 class="text-xl font-semibold mb-4">Agregar Usuario</h3>
    <form action="users_back/users_process.php?action=add" method="POST" class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Nombre</label>
        <input type="text" name="name" required class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Correo</label>
        <input type="email" name="email" required class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Contraseña</label>
        <input type="password" name="password" required class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Rol</label>
        <select name="role" required class="w-full border rounded px-3 py-2">
          <option value="usuario">Usuario</option>
          <option value="admin">Administrador</option>
        </select>
      </div>

      <div class="flex justify-end gap-2 mt-4">
        <button type="button" onclick="closeAddUserModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancelar</button>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Guardar</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Editar Usuario -->
<div id="editUserModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden z-50">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
    <h3 class="text-xl font-semibold mb-4">Editar Usuario</h3>
    <form id="editUserForm" action="users_back/users_process.php?action=edit" method="POST" class="space-y-4">
      <input type="hidden" name="id" id="edit_user_id">

      <div>
        <label class="block text-sm font-medium text-gray-700">Nombre</label>
        <input type="text" id="edit_user_name" name="name" required class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Correo</label>
        <input type="email" id="edit_user_email" name="email" required class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
      </div>

      <!-- 🔒 Campo opcional para cambiar contraseña -->
      <div>
        <label class="block text-sm font-medium text-gray-700">Nueva Contraseña (opcional)</label>
        <input type="password" name="password" placeholder="Dejar vacío para no cambiar" class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Rol</label>
        <select id="edit_user_role" name="role" required class="w-full border rounded px-3 py-2">
          <option value="usuario">Usuario</option>
          <option value="admin">Administrador</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Estado</label>
        <select id="edit_user_status" name="status" required class="w-full border rounded px-3 py-2">
          <option value="1">Activo</option>
          <option value="0">Inactivo</option>
        </select>
      </div>

      <div class="flex justify-end gap-2 mt-4">
        <button type="button" onclick="closeEditUserModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancelar</button>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Actualizar</button>
      </div>
    </form>
  </div>
</div>

<script>
function openAddUserModal() {
    document.getElementById('addUserModal').classList.remove('hidden');
}
function closeAddUserModal() {
    document.getElementById('addUserModal').classList.add('hidden');
}
function openEditUserModal(id, name, email, role, status) {
    document.getElementById('edit_user_id').value = id;
    document.getElementById('edit_user_name').value = name;
    document.getElementById('edit_user_email').value = email;
    document.getElementById('edit_user_role').value = role;
    document.getElementById('edit_user_status').value = status;
    document.getElementById('editUserModal').classList.remove('hidden');
}
function closeEditUserModal() {
    document.getElementById('editUserModal').classList.add('hidden');
}
</script>
