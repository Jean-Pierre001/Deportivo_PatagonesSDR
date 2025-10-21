<?php
include 'includes/conn.php';

$space_id = isset($_POST['space_id']) ? (int)$_POST['space_id'] : 0;
$slots_data = isset($_POST['slots_data']) ? json_decode($_POST['slots_data'], true) : [];
$customer_name = isset($_POST['customer_name']) ? trim($_POST['customer_name']) : 'Cliente';
$customer_phone = isset($_POST['customer_phone']) ? trim($_POST['customer_phone']) : '00000000';

if (!$space_id || empty($slots_data)) {
    die("Datos incompletos.");
}

// Traer información del espacio
$stmt = $conn->prepare("SELECT name, base_price FROM spaces WHERE id=?");
$stmt->execute([$space_id]);
$space = $stmt->fetch();
$space_name = $space['name'] ?? 'Espacio Desconocido';
$base_price = $space['base_price'] ?? 0;

$total_turns = 0;
$total_price = 0;

try {
    $conn->beginTransaction();

    foreach ($slots_data as $date => $slots) {
        foreach ($slots as $start_time) {
            $end_hour = (int)explode(':', $start_time)[0] + 1;
            $end_time = sprintf("%02d:00", $end_hour);

            $stmt = $conn->prepare("
                INSERT INTO reservations 
                (space_id, customer_name, customer_phone, start_date, end_date, start_time, end_time, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pendiente')
            ");
            $stmt->execute([$space_id, $customer_name, $customer_phone, $date, $date, $start_time, $end_time]);

            $total_turns++;
            $total_price += $base_price;
        }
    }

    $conn->commit();
} catch (PDOException $e) {
    $conn->rollBack();
    die("Error al guardar la reserva: " . $e->getMessage());
}

// Cálculo de seña y monto restante
$deposit = $total_price * 0.30;
$remaining = $total_price - $deposit;

// Mensaje de WhatsApp
$phone = '5492920541084'; // Tu número con código país +54 9
$message = "📝 *Solicitud de Reserva*\n\n";
$message .= "👤 *Nombre y apellido:* $customer_name\n";
$message .= "📞 *Teléfono:* $customer_phone\n";
$message .= "🏟️ *Espacio solicitado:* $space_name\n";
$message .= "📅 *Fechas y horarios solicitados:*\n";

foreach ($slots_data as $date => $slots) {
    $message .= "  • $date: " . implode(', ', $slots) . "\n";
}

$message .= "\n💰 *Precio total estimado:* $" . number_format($total_price, 2) . "\n";
$message .= "💵 *Seña requerida (30%):* $" . number_format($deposit, 2) . "\n";
$message .= "💳 *Restante a pagar:* $" . number_format($remaining, 2) . "\n";
$message .= "⏳ *Estado de la reserva:* Pendiente de confirmación\n\n";
$message .= "⚠️ Por favor confirme disponibilidad antes de realizar el pago.\n";
$message .= "Gracias por elegirnos! 🙌";

$wa_url = "https://api.whatsapp.com/send?phone=$phone&text=" . urlencode($message);
header("Location: $wa_url");
exit;
?>
