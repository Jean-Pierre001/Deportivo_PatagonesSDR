<?php
include 'includes/header.php';
include 'includes/conn.php';

$space_id = $_GET['space_id'] ?? null;

// Obtener info del espacio
$stmt = $conn->prepare("SELECT * FROM spaces WHERE id=?");
$stmt->execute([$space_id]);
$space = $stmt->fetch();

// Obtener horarios
$stmt2 = $conn->prepare("SELECT * FROM space_availability WHERE space_id=? ORDER BY FIELD(day_of_week,'monday','tuesday','wednesday','thursday','friday','saturday','sunday'), start_time");
$stmt2->execute([$space_id]);
$availability = $stmt2->fetchAll();
?>

<div class="flex h-screen overflow-hidden">
    <?php include 'includes/sidebar.php'; ?>

    <main class="flex-1 overflow-y-auto dashboard-bg">
        <?php include 'includes/navbar.php'; ?>

        <div class="p-6">
            <h2 class="text-2xl font-semibold text-patagones-text-dark mb-1">Disponibilidad de: <?php echo htmlspecialchars($space['name']); ?></h2>
            <p class="text-sm text-patagones-text-light mb-6">
                Aquí puedes agregar, editar y eliminar franjas horarias para este espacio.
            </p>

            <button onclick="openAddAvailabilityModal()" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 mb-4">
                + Agregar Horario
            </button>

            <div class="overflow-x-auto">
                <table class="min-w-full bg-gray-800 text-gray-200 rounded-lg shadow-lg">
                    <thead class="bg-gray-900 text-gray-300">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Día</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Hora Inicio</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Hora Fin</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($availability as $av): ?>
                        <tr class="border-b border-gray-700 hover:bg-gray-700 transition-colors">
                            <td class="px-6 py-4"><?php echo ucfirst($av['day_of_week']); ?></td>
                            <td class="px-6 py-4"><?php echo $av['start_time']; ?></td>
                            <td class="px-6 py-4"><?php echo $av['end_time']; ?></td>
                            <td class="px-6 py-4 flex gap-2">
                                <button onclick="openEditAvailabilityModal(
                                    <?php echo $av['id']; ?>,
                                    '<?php echo $av['day_of_week']; ?>',
                                    '<?php echo $av['start_time']; ?>',
                                    '<?php echo $av['end_time']; ?>'
                                )" class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs">
                                    Editar
                                </button>
                                <a href="space_availability_back/space_availability_back.php?action=delete&id=<?php echo $av['id']; ?>&space_id=<?php echo $space_id; ?>" onclick="return confirm('¿Seguro que deseas eliminar esta franja?')" class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-xs">
                                    Eliminar
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php include 'includes/modals/modals_space_availability.php'; ?>
    </main>
</div>
</body>
</html>
