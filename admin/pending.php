<?php 
$page_title = "Reservas Pendientes";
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
            <h2 class="text-2xl font-semibold text-patagones-text-dark mb-1">Reservas Pendientes</h2>
            <p class="text-sm text-patagones-text-light mb-6">
                Aquí puedes confirmar o cancelar las reservas pendientes.
            </p>

            <!-- Tabla de Reservas -->
            <div class="overflow-x-auto rounded-lg shadow border border-gray-300 bg-white">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Cancha</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Cliente</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Teléfono</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Fecha / Hora</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    <?php
                    try {
                        $stmt = $conn->query("
                            SELECT r.id, s.name AS cancha, r.customer_name, r.customer_phone, 
                                r.start_date, r.end_date, r.start_time, r.end_time, r.total_price
                            FROM reservations r
                            JOIN spaces s ON r.space_id = s.id
                            WHERE r.status = 'pendiente'
                            ORDER BY r.created_at DESC
                        ");
                        while($reserva = $stmt->fetch()) {
                    ?>
                    <tr class="hover:bg-gray-100 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-900"><?= $reserva['id']; ?></td>
                        <td class="px-6 py-4 text-gray-900"><?= htmlspecialchars($reserva['cancha']); ?></td>
                        <td class="px-6 py-4 text-gray-700"><?= htmlspecialchars($reserva['customer_name']); ?></td>
                        <td class="px-6 py-4 text-gray-700"><?= htmlspecialchars($reserva['customer_phone']); ?></td>
                        <td class="px-6 py-4 text-gray-700">
                            <?= $reserva['start_date'] . ' ' . substr($reserva['start_time'],0,5) ?> 
                            - 
                            <?= $reserva['end_date'] . ' ' . substr($reserva['end_time'],0,5) ?>
                        </td>
                        <td class="px-6 py-4 text-gray-900">$<?= number_format($reserva['total_price'],2); ?></td>
                        <td class="px-6 py-4 flex gap-2">
                            <!-- Confirmar Reserva -->
                            <button 
                                onclick="confirmAction(<?= $reserva['id']; ?>, 'confirmar')" 
                                class="px-3 py-1 bg-green-600 text-white rounded shadow hover:bg-green-700 text-xs transition-all">
                                Confirmar
                            </button>

                            <!-- Cancelar Reserva -->
                            <button 
                                onclick="confirmAction(<?= $reserva['id']; ?>, 'cancelar')" 
                                class="px-3 py-1 bg-red-600 text-white rounded shadow hover:bg-red-700 text-xs transition-all">
                                Cancelar
                            </button>
                        </td>
                    </tr>
                    <?php 
                        }
                    } catch (PDOException $e) {
                        echo "<script>
                            Swal.fire({
                                icon: 'error',
                                title: 'Error al cargar reservas',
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

    </main>
</div>

<?php include 'assets/sweetalert2emergentes/alerts_earring.php'; ?>
<?php include 'includes/footer.php'; ?>
