<?php
include_once 'includes/header.php';
include_once 'includes/session.php';
include_once 'includes/conn.php';

// Asegurarnos que el usuario esté logueado
if (!isset($_SESSION['customer_id'])) {
    header("Location: index.php");
    exit();
}

// Traer datos del usuario (si quieres datos extra de la tabla customers, ajusta aquí)
$stmt = $conn->prepare("SELECT id, full_name, email, phone, profile_photo FROM customers WHERE id = ?");
$stmt->execute([$_SESSION['customer_id']]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

// Traer reservas del cliente
$stmt2 = $conn->prepare("
    SELECT 
        r.id,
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
    ORDER BY r.start_date DESC, r.start_time DESC
");
$stmt2->execute([$customer['full_name']]);
$reservations = $stmt2->fetchAll(PDO::FETCH_ASSOC);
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
                <form id="profileForm" onsubmit="saveProfile(event)">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-1 flex flex-col items-center justify-center border-r border-gray-200 md:pr-6">
                            <img id="profileImagePreview" src="<?= $customer['profile_photo'] ?: 'assets/img/default-profile.png' ?>" 
                                alt="Foto de Perfil" 
                                class="w-32 h-32 rounded-full object-cover mb-4 border-4 border-primary shadow-lg">
                            <label class="cursor-pointer bg-secondary hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                                <i data-feather="camera" class="w-4 h-4 inline-block mr-1"></i>
                                Cambiar Foto
                                <input type="file" id="profilePicture" class="hidden" accept="image/*" onchange="previewImage(event)">
                            </label>
                        </div>

                        <div class="md:col-span-2 space-y-4">
                            <div>
                                <label for="fullName" class="block text-sm font-medium text-gray-700">Nombre Completo</label>
                                <input type="text" id="fullName" value="<?= htmlspecialchars($customer['full_name']) ?>" 
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary p-2" required>
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email (No modificable)</label>
                                <input type="email" id="email" value="<?= htmlspecialchars($customer['email']) ?>" 
                                    class="mt-1 block w-full border-gray-300 bg-gray-100 rounded-md shadow-sm p-2 cursor-not-allowed" disabled>
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">Teléfono</label>
                                <input type="tel" id="phone" value="<?= htmlspecialchars($customer['phone']) ?>" 
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary p-2">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 flex justify-end">
                        <button type="submit" class="bg-primary hover:bg-green-700 text-white font-semibold py-2 px-6 rounded-lg transition shadow-md">
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>

            <!-- Historial de Reservas -->
            <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                    <i data-feather="calendar" class="w-6 h-6 mr-2 text-primary"></i>
                    Historial de Reservas
                </h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Reserva</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Inicio</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Fin</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cancha</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Monto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acción</th>
                            </tr>
                        </thead>
                        <tbody id="reservations-list" class="bg-white divide-y divide-gray-200">
                            <?php foreach($reservations as $res): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?= $res['id'] ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?= date("d/m/Y", strtotime($res['start_date'])) ?> <?= date("H:i", strtotime($res['start_time'])) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?= date("d/m/Y", strtotime($res['end_date'])) ?> <?= date("H:i", strtotime($res['end_time'])) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?= htmlspecialchars($res['cancha']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-700">$<?= number_format($res['total_price'],2) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?= ucfirst($res['status']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                                    <a href="reservation_details.php?id=<?= $res['id'] ?>" class="text-blue-600 hover:text-blue-800 font-medium">Ver</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($reservations)) : ?>
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-400">No hay reservas registradas</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/index.js"></script>
</body>
</html>
