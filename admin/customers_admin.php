<?php 
$page_title = "Gestión de Clientes";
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

        <div class="p-6 rounded-lg shadow bg-white border border-gray-300 m-4">
            <h2 class="text-2xl font-semibold text-gray-800 mb-1">Gestión de Clientes</h2>
            <p class="text-sm text-gray-600 mb-6">
                Aquí puedes agregar, editar y eliminar clientes, así como administrar su estado de socio.
            </p>

            <!-- Botón Agregar -->
            <button onclick="openAddCustomerModal()" 
                    class="px-4 py-2 bg-green-500 text-white rounded shadow hover:bg-green-600 mb-4 transition-all">
                + Agregar Cliente
            </button>

            <!-- Tabla de Clientes -->
            <div class="overflow-x-auto rounded-lg shadow border border-gray-300 bg-white">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Nombre</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Teléfono</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Socio</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php
                        try {
                            $stmt = $conn->query("SELECT * FROM customers ORDER BY id DESC");
                            while($customer = $stmt->fetch()) {
                        ?>
                        <tr class="hover:bg-gray-100 transition-colors">
                            <td class="px-6 py-4"><?= $customer['id']; ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($customer['full_name']); ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($customer['email']); ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($customer['phone']); ?></td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-xs font-semibold <?= $customer['is_member'] ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600'; ?>">
                                    <?= $customer['is_member'] ? 'Socio' : 'No Socio'; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 flex gap-2">
                                <button 
                                    onclick="openEditCustomerModal(
                                        <?= $customer['id']; ?>,
                                        '<?= addslashes($customer['full_name']); ?>',
                                        '<?= addslashes($customer['email']); ?>',
                                        '<?= addslashes($customer['phone']); ?>',
                                        <?= $customer['is_member']; ?>,
                                        '<?= $customer['profile_photo']; ?>'
                                    )"
                                    class="px-3 py-1 bg-blue-600 text-white rounded shadow hover:bg-blue-700 text-xs transition-all">
                                    Editar
                                </button>
                                <button 
                                    onclick="confirmDelete(<?= $customer['id']; ?>)" 
                                    class="px-3 py-1 bg-red-600 text-white rounded shadow hover:bg-red-700 text-xs transition-all">
                                    Eliminar
                                </button>
                                <form method="GET" action="customers_back/customers_process.php" class="inline">
                                    <input type="hidden" name="action" value="toggle_member">
                                    <input type="hidden" name="id" value="<?= $customer['id']; ?>">
                                    <input type="hidden" name="is_member" value="<?= $customer['is_member'] ? 0 : 1; ?>">
                                    <button type="submit" class="px-3 py-1 bg-yellow-500 text-white rounded shadow hover:bg-yellow-600 text-xs transition-all">
                                        <?= $customer['is_member'] ? 'Quitar Socio' : 'Hacer Socio'; ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php 
                            }
                        } catch (PDOException $e) {
                            echo "<tr><td colspan='6'>Error: ".htmlspecialchars($e->getMessage())."</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modales -->
        <?php include 'includes/modals/modals_customers.php'; ?>

    </main>
</div>

<?php include 'includes/footer.php'; ?>
<script src="assets/sweetalert2emergentes/alerts_customers.php"></script>
