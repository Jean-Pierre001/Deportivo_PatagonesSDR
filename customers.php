<?php
include_once 'includes/header.php';
include_once 'includes/session.php';
include_once 'includes/conn.php';

// Asegurar que el usuario esté logueado
if (!isset($_SESSION['customer_id'])) {
    header("Location: index.php");
    exit();
}

// Traer datos del usuario
$stmt = $conn->prepare("SELECT id, full_name, email, phone, profile_photo FROM customers WHERE id = ?");
$stmt->execute([$_SESSION['customer_id']]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

// Traer reservas del cliente
$stmt2 = $conn->prepare("
    SELECT 
        r.id,
        r.reservation_group_id,
        r.start_date,
        r.end_date,
        r.start_time,
        r.end_time,
        r.full_day,
        r.status,
        r.total_price,
        s.name AS cancha
    FROM reservations r
    JOIN spaces s ON r.space_id = s.id
    WHERE r.customer_name = ?
    ORDER BY COALESCE(r.reservation_group_id, r.id) DESC, r.start_date, r.start_time
");
$stmt2->execute([$customer['full_name']]);
$reservas = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>

<script>
tailwind.config = {
    theme: {
        extend: {
            colors: {
                primary: '#10B981',
                secondary: '#3B82F6',
                darkBg: '#111827',
            }
        }
    }
}
</script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

<?php include 'includes/navbar.php'; ?>

<div class="flex-1 w-full content-area-wrapper pt-[64px]">
    <div class="flex-1 p-4 lg:p-8">
        <div class="max-w-7xl mx-auto">
            <header class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800 border-b pb-2">Mi Perfil y Reservas</h1>
                <p class="text-gray-600 mt-2">Administra tu información personal y revisa tu historial de reservas.</p>
            </header>

            <!-- Datos Personales -->
            <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                    <i data-feather="user" class="w-6 h-6 mr-2 text-primary"></i>
                    Datos Personales
                </h2>

                <form id="profileForm" enctype="multipart/form-data">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-1 flex flex-col items-center justify-center border-r border-gray-200 md:pr-6">
                            <img id="profileImagePreview" 
                                src="<?= $customer['profile_photo'] ? 'customers_back/' . $customer['profile_photo'] : 'assets/img/profile.jpg' ?>"
                                alt="Foto de Perfil" 
                                class="w-32 h-32 rounded-full object-cover mb-4 border-4 border-primary shadow-lg">
                            <label class="cursor-pointer bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                                <i class="fas fa-camera fill-white w-4 h-4 inline-block mr-1"></i>
                                Cambiar Foto
                                <input type="file" id="profilePicture" name="profilePicture" class="hidden" accept="image/*" onchange="previewImage(event)">
                            </label>
                        </div>

                        <div class="md:col-span-2 space-y-4">
                            <div>
                                <label for="fullName" class="block text-sm font-medium text-gray-700">Nombre Completo</label>
                                <input type="text" id="fullName" name="fullName" value="<?= htmlspecialchars($customer['full_name']) ?>" 
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary p-2" required>
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email (opcional)</label>
                                <input type="email" id="email" name="email" placeholder="Solo si deseas cambiarlo"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary p-2">
                                <p class="text-xs text-gray-400 mt-1">Tu email actual es: <?= htmlspecialchars($customer['email']) ?></p>
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">Teléfono</label>
                                <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($customer['phone']) ?>" 
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary p-2">
                            </div>

                            <hr class="my-4">

                            <h3 class="text-lg font-semibold text-gray-800 mt-4">Cambiar Contraseña (opcional)</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="currentPassword" class="block text-sm font-medium text-gray-700">Contraseña Actual</label>
                                    <input type="password" id="currentPassword" name="currentPassword" placeholder="Deja en blanco si no deseas cambiarla"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary p-2">
                                </div>
                                <div>
                                    <label for="newPassword" class="block text-sm font-medium text-gray-700">Nueva Contraseña</label>
                                    <input type="password" id="newPassword" name="newPassword" placeholder="Deja en blanco si no deseas cambiarla"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary p-2">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit" class="bg-green-600 hover:bg-green-500 text-white font-semibold py-2 px-6 rounded-lg transition shadow-md">
                            Guardar Cambios
                        </button>
                    </div>
                </form>

                <div id="updateMessage" class="mt-4 text-center text-sm hidden"></div>
            </div>

            <!-- HISTORIAL DE RESERVAS (AGRUPO COMO ADMIN) -->
            <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                    <i data-feather="calendar" class="w-6 h-6 mr-2 text-primary"></i>
                    Historial de Reservas
                </h2>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Espacio</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Inicio</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fin</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                        <?php
                        $grupos = [];
                        foreach ($reservas as $r) {
                            $grupo = $r['reservation_group_id'] ?: 'individual_' . $r['id'];
                            $grupos[$grupo][] = $r;
                        }

                        foreach ($grupos as $group_id => $items) {
                            $total = array_sum(array_column($items, 'total_price'));
                            $senia = $total * 0.30;
                            $restante = $total - $senia;

                            // Fila principal del grupo (sin nombre ni teléfono)
                            echo "
                            <tr class='bg-gray-100 border-t-4 border-green-500'>
                                <td colspan='8' class='px-6 py-3'>
                                    <div class='flex justify-between items-center'>
                                        <p class='font-bold text-lg text-gray-800'>".
                                            ($group_id !== 'individual_'.$items[0]['id'] ? "Reserva grupal" : "Reserva individual")
                                        ."</p>
                                        <div class='text-right'>
                                            <p class='font-semibold text-gray-800'>Total: $".number_format($total,2)."</p>
                                            <p class='text-sm text-green-700'>Seña (30%): $".number_format($senia,2)."</p>
                                            <p class='text-sm text-red-600'>Restante: $".number_format($restante,2)."</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            ";

                            // Filas individuales
                            foreach ($items as $reserva) {
                                echo "
                                <tr class='hover:bg-gray-50 transition-colors'>
                                    <td class='px-6 py-3 text-gray-700'>".htmlspecialchars($reserva['cancha'])."</td>
                                    <td class='px-6 py-3 text-gray-700'>".date("d/m/Y H:i", strtotime($reserva['start_date'].' '.$reserva['start_time']))."</td>
                                    <td class='px-6 py-3 text-gray-700'>".date("d/m/Y H:i", strtotime($reserva['end_date'].' '.$reserva['end_time']))."</td>
                                    <td class='px-6 py-3 text-gray-700'>".ucfirst($reserva['status'])."</td>
                                </tr>
                                ";
                            }
                        }

                        if(empty($reservas)) {
                            echo "<tr><td colspan='8' class='px-6 py-4 text-center text-gray-400'>No hay reservas registradas</td></tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = () => document.getElementById('profileImagePreview').src = reader.result;
    reader.readAsDataURL(event.target.files[0]);
}

document.getElementById('profileForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);

    const res = await fetch('customers_back/update_profile.php', {
        method: 'POST',
        body: formData
    });
    const data = await res.json();

    const msg = document.getElementById('updateMessage');
    msg.classList.remove('hidden');
    msg.textContent = data.message;
    msg.className = `mt-4 text-center text-sm font-semibold ${data.success ? 'text-green-600' : 'text-red-600'}`;
});
</script>

</body>
</html>
