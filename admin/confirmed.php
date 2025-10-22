<?php 
$page_title = "Reservas Confirmadas";
include 'includes/header.php'; 
include 'includes/session.php';
include 'includes/conn.php';

// Marcar como completadas las reservas que ya pasaron
try {
    $stmt = $conn->prepare("
        UPDATE reservations
        SET status = 'completada'
        WHERE status = 'confirmada' 
        AND CONCAT(end_date, ' ', end_time) < NOW()
    ");
    $stmt->execute();
} catch(PDOException $e) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Error al actualizar reservas',
            text: '".addslashes($e->getMessage())."',
            confirmButtonColor: '#3085d6'
        });
    </script>";
}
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
            <h2 class="text-2xl font-semibold text-patagones-text-dark mb-1">Reservas Confirmadas</h2>
            <p class="text-sm text-patagones-text-light mb-6">
                Aquí puedes cancelar reservas o devolverlas a pendientes.
            </p>

            <!-- Tabla de Reservas -->
            <div class="overflow-x-auto rounded-lg shadow border border-gray-300 bg-white">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Espacio</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Inicio Fecha / Hora</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Fin Fecha / Hora</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Cliente / Teléfono</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Totales</th>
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
                        WHERE r.status = 'confirmada'
                        ORDER BY COALESCE(r.reservation_group_id, r.id) DESC, r.start_date, r.start_time
                    ");

                    $reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    // Agrupar por reservation_group_id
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
                        $telefono = preg_replace('/\D/', '', $items[0]['customer_phone']); // Limpia el número

                        // Fila principal del grupo
                        echo "
                        <tr class='bg-gray-100 border-t-4 border-blue-500'>
                            <td colspan='6' class='px-6 py-3'>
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
                                    </div>
                                </div>
                            </td>
                        </tr>
                        ";

                        // Filas de cada reserva dentro del grupo
                        foreach ($items as $reserva) {
                            echo "
                            <tr class='hover:bg-gray-50 transition-colors'>
                                <td class='px-6 py-3 text-gray-700'>".htmlspecialchars($reserva['cancha'])."</td>
                                <td class='px-6 py-3 text-gray-700'>{$reserva['start_date']} ".substr($reserva['start_time'],0,5)."</td>
                                <td class='px-6 py-3 text-gray-700'>{$reserva['end_date']} ".substr($reserva['end_time'],0,5)."</td>
                                <td class='px-6 py-3 text-gray-700'>Cliente: $cliente <br>Tel: $telefono</td>
                                <td class='px-6 py-3 text-gray-900'>
                                    Total: $" . number_format($reserva['total_price'],2) . "
                                </td>
                                <td class='px-6 py-3 flex gap-2'>
                                    <form method='POST' action='pending_back/confirmed_process.php'>
                                        <input type='hidden' name='reservation_id' value='".$reserva['id']."'>
                                        <input type='hidden' name='action' value='pendiente'>
                                        <input type='hidden' name='redirect' value='confirmed.php'>
                                        <button type='submit' class='px-3 py-1 bg-yellow-500 text-white rounded shadow hover:bg-yellow-600 text-xs transition-all'>
                                            Pendiente
                                        </button>
                                    </form>

                                    <form method='POST' action='pending_back/confirmed_process.php'>
                                        <input type='hidden' name='reservation_id' value='".$reserva['id']."'>
                                        <input type='hidden' name='action' value='cancelar'>
                                        <input type='hidden' name='redirect' value='confirmed.php'>
                                        <button type='submit' class='px-3 py-1 bg-red-600 text-white rounded shadow hover:bg-red-700 text-xs transition-all'>
                                            Cancelar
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

<?php include 'assets/sweetalert2emergentes/alerts_confirmed.php'; ?>
<?php include 'includes/footer.php'; ?>
