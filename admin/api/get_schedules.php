<?php
header('Content-Type: application/json');
include '../includes/conn.php';

$cancha_id = isset($_GET['cancha_id']) ? (int)$_GET['cancha_id'] : 0;
$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';

if (!$cancha_id || !$fecha) {
    echo json_encode([]);
    exit;
}

// Mapeo de días de la semana
$days = [
    'Sunday' => 'sunday',
    'Monday' => 'monday',
    'Tuesday' => 'tuesday',
    'Wednesday' => 'wednesday',
    'Thursday' => 'thursday',
    'Friday' => 'friday',
    'Saturday' => 'saturday'
];
$day_of_week = $days[date('l', strtotime($fecha))];
$fecha_db = $fecha; 

try {
    // 1. Traer disponibilidad del espacio
    $stmt = $conn->prepare("
        SELECT start_time, end_time 
        FROM space_availability 
        WHERE space_id = :space_id_avail 
          AND day_of_week = :day_of_week_avail
        ORDER BY start_time
    ");
    $stmt->execute([
        'space_id_avail' => $cancha_id,
        'day_of_week_avail' => $day_of_week
    ]);
    $horarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$horarios) {
        echo json_encode([]);
        exit;
    }

    $result = [];
    $interval_minutes = 60;
    $interval_seconds = $interval_minutes * 60; 

    // 2. Preparamos la sentencia de reservas FUERA del bucle para eficiencia
    // Usamos :h_inicio1, :h_fin1, :h_inicio2, :h_fin2 para manejar la repetición de marcadores de tiempo
    // en la cláusula OR. Esto es la solución más robusta para el error HY093.
    $stmt2 = $conn->prepare("
        SELECT status
        FROM reservations
        WHERE space_id = :space_id_res
          AND start_date <= :current_date_start
          AND end_date >= :current_date_end
          AND (
              (start_time < :h_fin1 AND end_time > :h_inicio1) -- Solapamiento Parcial
              OR (start_time <= :h_inicio2 AND end_time >= :h_fin2) -- Solapamiento Total
          )
          AND status IN ('pendiente','confirmada')
    ");

    foreach ($horarios as $h) {
        $start_timestamp = strtotime("{$fecha} {$h['start_time']}");
        $end_timestamp   = strtotime("{$fecha} {$h['end_time']}");

        for ($t = $start_timestamp; $t < $end_timestamp; $t += $interval_seconds) {
            
            $hora_inicio_db = date('H:i:s', $t);
            $hora_fin_timestamp = $t + $interval_seconds;

            if ($hora_fin_timestamp > $end_timestamp) {
                 $hora_fin_timestamp = $end_timestamp;
            }
            
            $hora_fin_db = date('H:i:s', $hora_fin_timestamp);

            if ($hora_inicio_db >= $hora_fin_db) continue;

            // Ejecutamos la segunda sentencia DENTRO del bucle.
            // La clave es pasar valores individuales para cada marcador nombrado en el SQL.
            $stmt2->execute([
                'space_id_res' => $cancha_id,
                'current_date_start' => $fecha_db,
                'current_date_end' => $fecha_db,
                'h_inicio1' => $hora_inicio_db, // Para la cláusula OR 1
                'h_fin1' => $hora_fin_db,      // Para la cláusula OR 1
                'h_inicio2' => $hora_inicio_db, // Para la cláusula OR 2
                'h_fin2' => $hora_fin_db       // Para la cláusula OR 2
            ]);
            
            $reservas = $stmt2->fetchAll(PDO::FETCH_COLUMN);

            $status = 'libre';
            $has_pendiente = in_array('pendiente', $reservas);
            $has_confirmada = in_array('confirmada', $reservas);

            if ($has_confirmada && $has_pendiente) {
                $status = 'mixto';
            } elseif ($has_pendiente) {
                $status = 'pendiente';
            } elseif ($has_confirmada) {
                $status = 'confirmada';
            }

            $result[] = [
                'hora_inicio' => date('H:i', $t),
                'hora_fin'    => date('H:i', $hora_fin_timestamp),
                'status'      => $status
            ];
        }
    }

    echo json_encode($result);

} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}