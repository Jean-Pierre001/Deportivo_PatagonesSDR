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
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Espacio</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Inicio Fecha / Hora</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Fin Fecha / Hora</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                <?php
                try {
                    $stmt = $conn->query("
                        SELECT 
                            r.id, r.reservation_group_id, s.name AS cancha, 
                            r.customer_name, r.customer_phone, 
                            r.start_date, r.end_date, r.start_time, r.end_time, 
                            r.total_price
                        FROM reservations r
                        JOIN spaces s ON r.space_id = s.id
                        WHERE r.status = 'pendiente'
                        ORDER BY COALESCE(r.reservation_group_id, r.id) DESC, r.start_date, r.start_time
                    ");

                    $reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    $grupos = [];
                    foreach ($reservas as $r) {
                        $grupo = $r['reservation_group_id'] ?: 'individual_' . $r['id'];
                        $grupos[$grupo][] = $r;
                    }

                    foreach ($grupos as $group_id => $items) {
                        $total = array_sum(array_column($items, 'total_price'));
                        $senia = $total * 0.30;
                        $restante = $total - $senia;
                        $cliente = htmlspecialchars($items[0]['customer_name']);
                        $telefono = preg_replace('/\D/', '', $items[0]['customer_phone']);

                        echo "
                        <tr class='bg-gray-100 border-t-4 border-green-500'>
                            <td colspan='7' class='px-6 py-3'>
                                <div class='flex flex-col md:flex-row justify-between items-start md:items-center'>
                                    <div>
                                        <p class='font-bold text-lg text-gray-800'>
                                            ".($group_id !== 'individual_'.$items[0]['id'] ? "Reserva grupal" : "Reserva individual")."
                                        </p>
                                        <p class='text-sm text-gray-600'>Cliente: $cliente – Tel: $telefono</p>
                                    </div>
                                    <div class='text-right mt-2 md:mt-0'>
                                        <p class='font-semibold text-gray-800'>Total: $" . number_format($total,2) . "</p>
                                        <p class='text-sm text-green-700'>Seña (30%): $" . number_format($senia,2) . "</p>
                                        <p class='text-sm text-red-600'>Restante: $" . number_format($restante,2) . "</p>
                                        <div class='mt-2 flex gap-2 justify-end'>
                                            <button onclick=\"confirmGroup('{$group_id}', 'confirmar')\" class='px-3 py-1 bg-green-600 text-white rounded shadow hover:bg-green-700 text-xs transition-all'>
                                                Confirmar Reserva
                                            </button>
                                            <button onclick=\"confirmGroup('{$group_id}', 'cancelar')\" class='px-3 py-1 bg-red-600 text-white rounded shadow hover:bg-red-700 text-xs transition-all'>
                                                Cancelar Reserva
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        ";

                        foreach ($items as $reserva) {
                            echo "
                            <tr class='hover:bg-gray-50 transition-colors'>
                                <td class='px-6 py-3 text-gray-700'>".htmlspecialchars($reserva['cancha'])."</td>
                                <td class='px-6 py-3 text-gray-700'>
                                    {$reserva['start_date']} " . substr($reserva['start_time'],0,5) . " 
                                </td>
                                <td class='px-6 py-3 text-gray-700'>
                                    {$reserva['end_date']} " . substr($reserva['end_time'],0,5) . "
                                </td>
                                <td class='px-6 py-3 flex gap-2'>
                                    <form method='POST' action='confirmed_back/confirmed_process.php' onsubmit=\"return confirmDelete(event)\">
                                        <input type='hidden' name='reservation_id' value='".$reserva['id']."'>
                                        <input type='hidden' name='action' value='cancelar'>
                                        <input type='hidden' name='redirect' value='../pending.php'>
                                        <button type='submit' class='px-3 py-1 bg-red-600 text-white rounded shadow hover:bg-red-700 text-xs transition-all'>
                                            Cancelar Turno
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            ";
                        }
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

<!-- Script para confirmar/cancelar grupo -->
<script>
function confirmGroup(groupId, action) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: `Se ${action}arán todas las reservas de este grupo.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, ¡hazlo!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `pending_back/update_reservation_group.php?group_id=${groupId}&action=${action}`;
        }
    });
}

// 🔔 Confirmación para cancelar un turno individual
function confirmDelete(event) {
    event.preventDefault(); // Evita el envío inmediato del formulario

    Swal.fire({
        title: '¿Cancelar turno?',
        text: 'Esta acción no se puede deshacer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, cancelar',
        cancelButtonText: 'No, mantener'
    }).then((result) => {
        if (result.isConfirmed) {
            event.target.submit(); // Enviar el formulario si confirma
        }
    });

    return false;
}
</script>

<?php include 'assets/sweetalert2emergentes/alerts_pending.php'; ?>
<?php include 'includes/footer.php'; ?>
