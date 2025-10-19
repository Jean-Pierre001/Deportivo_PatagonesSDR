<?php
include '../includes/conn.php';

$action = $_GET['action'] ?? '';

if($action == 'add') {
    $space_id = $_POST['space_id'];
    $name = $_POST['name'];
    $price = $_POST['price'] ?: 0.00;

    $stmt = $conn->prepare("INSERT INTO extra_services (space_id, name, price) VALUES (?, ?, ?)");
    $stmt->execute([$space_id, $name, $price]);

    header("Location: ../space_services.php?space_id=$space_id");
    exit;
}

if($action == 'edit') {
    $id = $_POST['id'];
    $space_id = $_POST['space_id'];
    $name = $_POST['name'];
    $price = $_POST['price'] ?: 0.00;

    $stmt = $conn->prepare("UPDATE extra_services SET name=?, price=? WHERE id=?");
    $stmt->execute([$name, $price, $id]);

    header("Location: ../space_services.php?space_id=$space_id");
    exit;
}

if($action == 'delete') {
    $id = $_GET['id'];
    $space_id = $_GET['space_id'];

    $stmt = $conn->prepare("DELETE FROM extra_services WHERE id=?");
    $stmt->execute([$id]);

    header("Location: ../space_services.php?space_id=$space_id");
    exit;
}
