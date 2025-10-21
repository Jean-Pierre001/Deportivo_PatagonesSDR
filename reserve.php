<?php
include 'includes/conn.php';

$space_id = isset($_POST['space_id']) ? (int)$_POST['space_id'] : 0;
$slots_data = isset($_POST['slots_data']) ? json_decode($_POST['slots_data'], true) : [];
$customer_name = isset($_POST['customer_name']) ? trim($_POST['customer_name']) : 'Cliente';
$customer_phone = isset($_POST['customer_phone']) ? trim($_POST['customer_phone']) : '00000000';

if(!$space_id || empty($slots_data)){
    die("Datos incompletos.");
}

// Traer info del espacio
$stmt = $conn->prepare("SELECT name FROM spaces WHERE id=?");
$stmt->execute([$space_id]);
$space = $stmt->fetch();
$space_name = $space['name'] ?? 'Cancha Desconocida';

try{
    $conn->beginTransaction();

    foreach($slots_data as $date => $slots){
        foreach($slots as $start_time){
            $end_hour = (int)explode(':',$start_time)[0]+1;
            $end_time = sprintf("%02d:00",$end_hour);

            $stmt = $conn->prepare("
                INSERT INTO reservations 
                (space_id, customer_name, customer_phone, start_date, end_date, start_time, end_time, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pendiente')
            ");
            $stmt->execute([$space_id, $customer_name, $customer_phone, $date, $date, $start_time, $end_time]);
        }
    }

    $conn->commit();
} catch(PDOException $e){
    $conn->rollBack();
    die("Error al guardar la reserva: ".$e->getMessage());
}

// Preparar mensaje de WhatsApp
$phone = '5492920541084'; // Argentina +54...
$message = "Hola! Quiero reservar *$space_name*:\n\n";
foreach($slots_data as $date => $slots){
    $message .= "📅 $date: ".implode(', ', $slots)."\n";
}
$message .= "\nNombre: $customer_name\nTel: $customer_phone\nGracias!";

// URL codificada para WhatsApp
$wa_url = "https://api.whatsapp.com/send?phone=$phone&text=".urlencode($message);

// Redirigir a WhatsApp
header("Location: $wa_url");
exit;
?>
