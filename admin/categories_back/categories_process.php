<?php
include '../includes/conn.php';

$action = $_GET['action'] ?? '';

if($action == 'add') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
    $stmt->execute([$name, $description]);
    header("Location: ../categories.php");
    exit;
}

if($action == 'edit') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $stmt = $conn->prepare("UPDATE categories SET name=?, description=? WHERE id=?");
    $stmt->execute([$name, $description, $id]);
    header("Location: ../categories.php");
    exit;
}

if($action == 'delete') {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE id=?");
    $stmt->execute([$id]);
    header("Location: ../categories.php");
    exit;
}
