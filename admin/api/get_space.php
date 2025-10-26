<?php
include '../includes/conn.php';

$cancha_id = $_GET['cancha_id'] ?? null;
if (!$cancha_id) {
    echo json_encode([]);
    exit;
}

try {
    $stmt = $conn->prepare("
        SELECT start_date, status, full_day 
        FROM reservations 
        WHERE space_id = :id
        AND status IN ('pendiente','confirmada')
    ");
    $stmt->execute(['id' => $cancha_id]);

    $dias = [];

    while ($r = $stmt->fetch()) {
        $dia = $r['start_date'];
        $estado = $r['status'];
        $full_day = (int)$r['full_day'];

        // 🔹 Si es full_day, marcamos el día como reservado completamente
        if ($full_day === 1) {
            $dias[$dia] = ['full_day' => true, 'color' => '#ef4444']; // rojo
            continue;
        }

        if (!isset($dias[$dia])) {
            $dias[$dia] = ['pendiente' => 0, 'confirmada' => 0];
        }

        $dias[$dia][$estado]++;
    }

    $eventos = [];

    foreach ($dias as $fecha => $estados) {
        if (isset($estados['full_day']) && $estados['full_day'] === true) {
            // 🔴 Día completo bloqueado
            $eventos[] = [
                'title' => 'Ocupado todo el día',
                'start' => $fecha,
                'end' => $fecha,
                'color' => $estados['color'],
                'display' => 'background',
                'allDay' => true
            ];
            continue;
        }

        $color = '#facc15'; // amarillo (pendiente)
        if (!empty($estados['confirmada']) && !empty($estados['pendiente'])) {
            $color = '#f97316'; // naranja (mixto)
        } elseif (!empty($estados['confirmada'])) {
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
