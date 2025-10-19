<?php
include '../includes/conn.php';

$action = $_GET['action'] ?? '';

if ($action == 'add') {
    $space_id = $_POST['space_id'];
    $day_of_week = $_POST['day_of_week'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    $stmt = $conn->prepare("INSERT INTO space_availability (space_id, day_of_week, start_time, end_time) VALUES (?, ?, ?, ?)");
    $stmt->execute([$space_id, $day_of_week, $start_time, $end_time]);

    header("Location: ../space_availability.php?space_id=$space_id");
    exit;
}

if ($action == 'edit') {
    $id = $_POST['id'];
    $space_id = $_POST['space_id'];
    $day_of_week = $_POST['day_of_week'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    $stmt = $conn->prepare("UPDATE space_availability SET day_of_week=?, start_time=?, end_time=? WHERE id=?");
    $stmt->execute([$day_of_week, $start_time, $end_time, $id]);

    header("Location: ../space_availability.php?space_id=$space_id");
    exit;
}

if ($action == 'delete') {
    $id = $_GET['id'];
    $space_id = $_GET['space_id'];

    $stmt = $conn->prepare("DELETE FROM space_availability WHERE id=?");
    $stmt->execute([$id]);

    header("Location: ../space_availability.php?space_id=$space_id");
    exit;
}
