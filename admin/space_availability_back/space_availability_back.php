<?php
include '../includes/conn.php';

$action = $_GET['action'] ?? '';

try {
    if ($action === 'add' || $action === 'edit') {
        $id = $_POST['id'] ?? null; // Para edición
        $space_id = intval($_POST['space_id'] ?? 0);
        $day_of_week = intval($_POST['day_of_week'] ?? 0);
        $start_time = $_POST['start_time'] ?? '';
        $end_time = $_POST['end_time'] ?? '';
        $full_day = isset($_POST['full_day']) ? 1 : 0;

        // Validaciones básicas
        if ($space_id <= 0) throw new Exception("Espacio no válido.");
        if ($day_of_week < 1 || $day_of_week > 7) throw new Exception("Día de la semana inválido.");
        if (!$full_day && (!preg_match("/^\d{2}:\d{2}$/", $start_time) || !preg_match("/^\d{2}:\d{2}$/", $end_time))) {
            throw new Exception("Formato de hora inválido.");
        }
        if (!$full_day && $start_time >= $end_time) {
            throw new Exception("La hora de inicio debe ser menor que la hora de fin.");
        }

        // Validar solapamiento de horarios
        $sqlOverlap = "SELECT * FROM space_availability 
                       WHERE space_id = ? AND day_of_week = ?";

        $params = [$space_id, $day_of_week];

        if ($id) {
            // Excluir el registro actual si es edición
            $sqlOverlap .= " AND id != ?";
            $params[] = $id;
        }

        $stmtCheck = $conn->prepare($sqlOverlap);
        $stmtCheck->execute([$space_id, $day_of_week]);
        $existing = $stmtCheck->fetchAll(PDO::FETCH_ASSOC);

        foreach ($existing as $row) {
            if ($row['full_day'] || $full_day) {
                throw new Exception("Ya existe un horario de día completo para este espacio y día.");
            }
            if (($start_time < $row['end_time'] && $end_time > $row['start_time'])) {
                throw new Exception("El horario se solapa con otro existente para este día.");
            }
        }

        // Insertar o actualizar
        if ($action === 'add') {
            $stmt = $conn->prepare("INSERT INTO space_availability (space_id, day_of_week, start_time, end_time, full_day) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$space_id, $day_of_week, $start_time, $end_time, $full_day]);
            $status = 'success';
            $message = 'Horario agregado correctamente.';
        } else {
            $stmt = $conn->prepare("UPDATE space_availability SET day_of_week=?, start_time=?, end_time=?, full_day=? WHERE id=?");
            $stmt->execute([$day_of_week, $start_time, $end_time, $full_day, $id]);
            $status = 'success';
            $message = 'Horario actualizado correctamente.';
        }

    } elseif ($action === 'delete') {
        $id = intval($_GET['id'] ?? 0);
        $space_id = intval($_GET['space_id'] ?? 0);

        if ($id <= 0) throw new Exception("Horario no válido.");

        $stmt = $conn->prepare("DELETE FROM space_availability WHERE id=?");
        $stmt->execute([$id]);
        $status = 'success';
        $message = 'Horario eliminado correctamente.';
    } else {
        $space_id = $_POST['space_id'] ?? $_GET['space_id'] ?? 0;
        throw new Exception("Acción no válida.");
    }

} catch (Exception $e) {
    $status = 'error';
    $message = $e->getMessage();
    $space_id = $_POST['space_id'] ?? $_GET['space_id'] ?? 0;
}

// Redirigir con mensaje
header("Location: ../space_availability.php?space_id=$space_id&status=$status&message=" . urlencode($message));
exit;
