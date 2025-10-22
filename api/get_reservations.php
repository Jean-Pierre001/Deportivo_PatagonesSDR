<?php
header('Content-Type: application/json');
include '../includes/conn.php';

$space_id = isset($_GET['space_id']) ? (int)$_GET['space_id'] : 0;
$reservations = [];

try {
    $stmt = $conn->prepare("SELECT reservation_date, start_time, end_time FROM reservations WHERE space_id = ? AND status='confirmed'");
    $stmt->execute([$space_id]);
    $rows = $stmt->fetchAll();

    foreach($rows as $row){
        $date = $row['reservation_date'];
        $start_hour = (int)explode(':', $row['start_time'])[0];
        $end_hour = (int)explode(':', $row['end_time'])[0];

        if(!isset($reservations[$date])) $reservations[$date] = [];
        for($h = $start_hour; $h < $end_hour; $h++){
            $reservations[$date][] = sprintf('%02d:00', $h);
        }
    }

    // Convertir a array de objetos
    $output = [];
    foreach($reservations as $date => $slots){
        $output[] = ['date'=>$date,'slots'=>$slots];
    }

    echo json_encode($output);

} catch(PDOException $e){
    // Devuelve array vacío en caso de error
    echo json_encode([]);
}
