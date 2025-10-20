<?php
include '../includes/conn.php';

$action = $_GET['action'] ?? '';

try {
    switch ($action) {

        case 'add':
            $name = trim($_POST['name']);
            $description = trim($_POST['description']);

            $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
            $stmt->execute([$name, $description]);

            header("Location: ../categories.php?status=success&message=Categoría agregada correctamente");
            exit;

        case 'edit':
            $id = (int)$_POST['id'];
            $name = trim($_POST['name']);
            $description = trim($_POST['description']);

            $stmt = $conn->prepare("UPDATE categories SET name=?, description=? WHERE id=?");
            $stmt->execute([$name, $description, $id]);

            header("Location: ../categories.php?status=success&message=Categoría actualizada correctamente");
            exit;

        case 'delete':
            $id = (int)$_GET['id'];

            $stmt = $conn->prepare("DELETE FROM categories WHERE id=?");
            $stmt->execute([$id]);

            header("Location: ../categories.php?status=success&message=Categoría eliminada correctamente");
            exit;

        default:
            header("Location: ../categories.php?status=error&message=Acción no válida");
            exit;
    }
} catch (PDOException $e) {
    // Redirigir con mensaje de error en caso de fallo
    header("Location: ../categories.php?status=error&message=" . urlencode("Error: " . $e->getMessage()));
    exit;
}
