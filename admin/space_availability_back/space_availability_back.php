<?php
include '../includes/conn.php';

$action = $_GET['action'] ?? '';

try {
    if ($action == 'add') {
        $space_id = $_POST['space_id'];
        $day_of_week = $_POST['day_of_week'];
        $start_time = $_POST['start_time'];
        $end_time = $_POST['end_time'];
        $full_day = isset($_POST['full_day']) ? 1 : 0;

        $stmt = $conn->prepare("INSERT INTO space_availability (space_id, day_of_week, start_time, end_time, full_day) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$space_id, $day_of_week, $start_time, $end_time, $full_day]);

        header("Location: ../space_availability.php?space_id=$space_id&status=success&message=Horario agregado correctamente");
        exit;
    }

    if ($action == 'edit') {
        $id = $_POST['id'];
        $space_id = $_POST['space_id'];
        $day_of_week = $_POST['day_of_week'];
        $start_time = $_POST['start_time'];
        $end_time = $_POST['end_time'];
        $full_day = isset($_POST['full_day']) ? 1 : 0;

        $stmt = $conn->prepare("UPDATE space_availability SET day_of_week=?, start_time=?, end_time=?, full_day=? WHERE id=?");
        $stmt->execute([$day_of_week, $start_time, $end_time, $full_day, $id]);

        header("Location: ../space_availability.php?space_id=$space_id&status=success&message=Horario actualizado correctamente");
        exit;
    }

    if ($action == 'delete') {
        $id = $_GET['id'];
        $space_id = $_GET['space_id'];

        $stmt = $conn->prepare("DELETE FROM space_availability WHERE id=?");
        $stmt->execute([$id]);

        header("Location: ../space_availability.php?space_id=$space_id&status=success&message=Horario eliminado correctamente");
        exit;
    }

    // Acción no válida
    $space_id = $_POST['space_id'] ?? $_GET['space_id'] ?? 0;
    header("Location: ../space_availability.php?space_id=$space_id&status=error&message=Acción no válida");
    exit;

} catch (PDOException $e) {
    $space_id = $_POST['space_id'] ?? $_GET['space_id'] ?? 0;
    $msg = urlencode("Error: " . $e->getMessage());
    header("Location: ../space_availability.php?space_id=$space_id&status=error&message=$msg");
    exit;
}
