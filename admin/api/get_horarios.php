<?php
header('Content-Type: application/json');
include '../includes/conn.php';

$cancha_id = isset($_GET['cancha_id']) ? (int)$_GET['cancha_id'] : 0;
$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';

if (!$cancha_id || !$fecha) {
    echo json_encode([]);
    exit;
}

// Determinar el día de la semana en inglés para la tabla space_availability
$timestamp = strtotime($fecha);
$days = ['Sunday'=>'sunday','Monday'=>'monday','Tuesday'=>'tuesday','Wednesday'=>'wednesday','Thursday'=>'thursday','Friday'=>'friday','Saturday'=>'saturday'];
$day_of_week = $days[date('l', $timestamp)];

try {
    // Traer horarios del espacio para ese día
    $stmt = $conn->prepare("SELECT start_time, end_time FROM space_availability WHERE space_id = :space_id AND day_of_week = :day_of_week");
    $stmt->execute(['space_id'=>$cancha_id, 'day_of_week'=>$day_of_week]);
    $horarios = $stmt->fetchAll();

    $result = [];

    foreach($horarios as $h) {
        $start = strtotime($h['start_time']);
        $end = strtotime($h['end_time']);

        // Generar bloques por hora exacta
        for($t = $start; $t < $end; $t += 3600) {
            $hora_inicio = date('H:i', $t);
            $hora_fin = date('H:i', $t + 3600);

            // Revisar reservas que caen en este bloque
            $stmt2 = $conn->prepare("
                SELECT status FROM reservations 
                WHERE space_id = :space_id
                  AND :fecha BETWEEN start_date AND end_date
                  AND ((start_time <= :hora_fin AND end_time > :hora_inicio))
                  AND status IN ('pendiente','confirmada')
            ");
            $stmt2->execute([
                'space_id'=>$cancha_id,
                'fecha'=>$fecha,
                'hora_inicio'=>$hora_inicio,
                'hora_fin'=>$hora_fin
            ]);
            $reservas = $stmt2->fetchAll(PDO::FETCH_COLUMN);

            // Determinar color según reservas
            $status = 'libre';
            $hasPendiente = in_array('pendiente', $reservas);
            $hasConfirmada = in_array('confirmada', $reservas);

            if ($hasPendiente && $hasConfirmada) $status = 'mixto'; // naranja
            elseif ($hasPendiente) $status = 'pendiente'; // amarillo
            elseif ($hasConfirmada) $status = 'confirmada'; // rojo

            $result[] = [
                'hora_inicio'=>$hora_inicio,
                'hora_fin'=>$hora_fin,
                'status'=>$status
            ];
        }
    }

    echo json_encode($result);

} catch(PDOException $e) {
    echo json_encode([]);
}
?>
