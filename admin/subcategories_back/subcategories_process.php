<?php
include '../includes/conn.php';

$action = $_GET['action'] ?? '';

try {
    if ($action === 'add') {
        $category_id = $_POST['category_id'];
        $parent_id = $_POST['parent_id'] ?: null;
        $name = $_POST['name'];
        $description = $_POST['description'];

        $stmt = $conn->prepare("INSERT INTO subcategories (category_id, parent_id, name, description) VALUES (?, ?, ?, ?)");
        $stmt->execute([$category_id, $parent_id, $name, $description]);

        $status = 'success';
        $message = 'Subcategoría agregada correctamente.';
    }

    elseif ($action === 'edit') {
        $id = $_POST['id'];
        $category_id = $_POST['category_id'];
        $parent_id = $_POST['parent_id'] ?: null;
        $name = $_POST['name'];
        $description = $_POST['description'];

        $stmt = $conn->prepare("UPDATE subcategories SET category_id=?, parent_id=?, name=?, description=? WHERE id=?");
        $stmt->execute([$category_id, $parent_id, $name, $description, $id]);

        $status = 'success';
        $message = 'Subcategoría editada correctamente.';
    }

    elseif ($action === 'delete') {
        $id = $_GET['id'];
        $stmt = $conn->prepare("DELETE FROM subcategories WHERE id=?");
        $stmt->execute([$id]);

        $status = 'success';
        $message = 'Subcategoría eliminada correctamente.';
    }

    else {
        throw new Exception('Acción no válida.');
    }
} catch (Exception $e) {
    $status = 'error';
    $message = $e->getMessage();
}

// Redirigir con mensaje
header("Location: ../subcategories.php?status=$status&message=" . urlencode($message));
exit;
