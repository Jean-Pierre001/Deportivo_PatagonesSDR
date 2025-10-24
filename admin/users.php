<?php 
$page_title = "Gestión de Usuarios";
include 'includes/header.php'; 
include 'includes/session.php';
include 'includes/conn.php';
?>

<div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main content -->
    <main class="flex-1 overflow-y-auto bg-gray-100">

        <!-- Navbar -->
        <?php include 'includes/navbar.php'; ?>

        <!-- Contenedor principal -->
        <div class="p-6 rounded-lg shadow bg-white border border-gray-300 m-4">
            <h2 class="text-2xl font-semibold text-patagones-text-dark mb-1">Gestión de Usuarios</h2>
            <p class="text-sm text-patagones-text-light mb-6">
                Aquí puedes agregar, editar y eliminar los usuarios del sistema.
            </p>

            <!-- Botón Agregar -->
            <?php if ($_SESSION['role'] === 'admin'): ?>
            <button onclick="openAddUserModal()" 
                    class="px-4 py-2 bg-green-500 text-white rounded shadow hover:bg-green-600 mb-4 transition-all">
                + Agregar Usuario
            </button>
            <?php endif; ?>

            <!-- Tabla de Usuarios -->
            <div class="overflow-x-auto rounded-lg shadow border border-gray-300 bg-white">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Nombre</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Correo</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Rol</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php
                        try {
                            $stmt = $conn->query("SELECT * FROM users ORDER BY id DESC");
                            while($user = $stmt->fetch()) {
                        ?>
                        <tr class="hover:bg-gray-100 transition-colors">
                            <td class="px-6 py-4 font-medium text-gray-900"><?= $user['id']; ?></td>
                            <td class="px-6 py-4 text-gray-900"><?= htmlspecialchars($user['name']); ?></td>
                            <td class="px-6 py-4 text-gray-700"><?= htmlspecialchars($user['email']); ?></td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    <?= $user['role'] === 'admin' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700'; ?>">
                                    <?= ucfirst($user['role']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    <?= $user['status'] == 1 ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600'; ?>">
                                    <?= $user['status'] == 1 ? 'Activo' : 'Inactivo'; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 flex gap-2">
                                <button 
                                    onclick="openEditUserModal(
                                        <?= $user['id']; ?>,
                                        '<?= addslashes($user['name']); ?>',
                                        '<?= addslashes($user['email']); ?>',
                                        '<?= $user['role']; ?>',
                                        <?= $user['status']; ?>
                                    )"
                                    class="px-3 py-1 bg-blue-600 text-white rounded shadow hover:bg-blue-700 text-xs transition-all">
                                    Editar
                                </button>

                                <!-- 🔥 Botón eliminar con validación visual -->
                                <?php if ($_SESSION['role'] === 'admin'): ?>
                                    <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                        <button 
                                            onclick="Swal.fire({
                                                icon: 'warning',
                                                title: 'Acción no permitida',
                                                text: 'No puedes eliminar tu propia cuenta activa.',
                                                confirmButtonColor: '#3085d6'
                                            });"
                                            class="px-3 py-1 bg-gray-400 text-white rounded shadow cursor-not-allowed text-xs transition-all">
                                            Eliminar
                                        </button>
                                    <?php else: ?>
                                        <button 
                                            onclick="confirmDelete(<?= $user['id']; ?>)" 
                                            class="px-3 py-1 bg-red-600 text-white rounded shadow hover:bg-red-700 text-xs transition-all">
                                            Eliminar
                                        </button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php 
                            }
                        } catch (PDOException $e) {
                            echo "<script>
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error al cargar usuarios',
                                    text: '".addslashes($e->getMessage())."',
                                    confirmButtonColor: '#3085d6'
                                });
                            </script>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modals -->
        <?php include 'includes/modals/modals_users.php'; ?>

    </main>
</div>

<?php include 'assets/sweetalert2emergentes/alerts_users.php'; ?>
<?php include 'includes/footer.php'; ?>
