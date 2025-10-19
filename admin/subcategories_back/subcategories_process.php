<?php
include '../includes/conn.php';

$action = $_GET['action'] ?? '';

if($action == 'add') {
    $category_id = $_POST['category_id'];
    $parent_id = $_POST['parent_id'] ?: null; // null si no hay subcategoría padre
    $name = $_POST['name'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO subcategories (category_id, parent_id, name, description) VALUES (?, ?, ?, ?)");
    $stmt->execute([$category_id, $parent_id, $name, $description]);

    header("Location: ../subcategories.php");
    exit;
}

if($action == 'edit') {
    $id = $_POST['id'];
    $category_id = $_POST['category_id'];
    $parent_id = $_POST['parent_id'] ?: null;
    $name = $_POST['name'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("UPDATE subcategories SET category_id=?, parent_id=?, name=?, description=? WHERE id=?");
    $stmt->execute([$category_id, $parent_id, $name, $description, $id]);

    header("Location: ../subcategories.php");
    exit;
}

if($action == 'delete') {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM subcategories WHERE id=?");
    $stmt->execute([$id]);

    header("Location: ../subcategories.php");
    exit;
}
