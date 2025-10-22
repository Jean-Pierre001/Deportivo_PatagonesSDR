<?php
header('Content-Type: application/json');
include '../includes/conn.php';

$space_id = isset($_GET['space_id']) ? (int)$_GET['space_id'] : 0;
$fecha = $_GET['fecha'] ?? '';

$reservations = [];

try {
    $stmt = $conn->prepare("
        SELECT start_time, end_time, status 
        FROM reservations 
        WHERE space_id = ? AND reservation_date = ? AND status='confirmada'
    ");
    $stmt->execute([$space_id, $fecha]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach($rows as $row){
        $reservations[] = [
            'hora_inicio' => substr($row['start_time'],0,5),
            'hora_fin' => substr($row['end_time'],0,5),
            'status' => $row['status']
        ];
    }

    echo json_encode($reservations);

} catch(PDOException $e){
    echo json_encode([]);
}
