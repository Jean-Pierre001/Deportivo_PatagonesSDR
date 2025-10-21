<?php
include '../includes/conn.php';

$cancha_id = $_GET['cancha_id'] ?? null;
if (!$cancha_id) {
    echo json_encode([]);
    exit;
}

try {
    $stmt = $conn->prepare("
        SELECT start_date, status 
        FROM reservations 
        WHERE space_id = :id
        AND status IN ('pendiente','confirmada')
    ");
    $stmt->execute(['id' => $cancha_id]);

    $dias = [];

    while ($r = $stmt->fetch()) {
        $dia = $r['start_date'];
        $estado = $r['status'];

        if (!isset($dias[$dia])) {
            $dias[$dia] = ['pendiente' => 0, 'confirmada' => 0];
        }

        $dias[$dia][$estado]++;
    }

    $eventos = [];

    foreach ($dias as $fecha => $estados) {
        $color = '#facc15'; // amarillo (pendiente)
        if ($estados['confirmada'] > 0 && $estados['pendiente'] > 0) {
            $color = '#f97316'; // naranja (mixto)
        } elseif ($estados['confirmada'] > 0) {
            $color = '#ef4444'; // rojo (confirmada)
        }

        $eventos[] = [
            'title' => '',
            'start' => $fecha,
            'end' => $fecha,
            'color' => $color,
            'display' => 'background',
            'allDay' => true
        ];
    }

    echo json_encode($eventos);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}