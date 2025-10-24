<?php
include '../includes/conn.php';

$action = $_GET['action'] ?? '';

try {
    switch ($action) {

        // ==================== AGREGAR CATEGORÍA ====================
        case 'add':
            $name = trim($_POST['name']);
            $description = trim($_POST['description']);

            // 🚫 Validar nombre duplicado
            $check = $conn->prepare("SELECT id FROM categories WHERE name = ?");
            $check->execute([$name]);
            if ($check->rowCount() > 0) {
                header("Location: ../categories.php?status=error&message=" . urlencode("Ya existe una categoría con ese nombre"));
                exit;
            }

            $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
            $stmt->execute([$name, $description]);

            header("Location: ../categories.php?status=success&message=" . urlencode("Categoría agregada correctamente"));
            exit;
        break;

        // ==================== EDITAR CATEGORÍA ====================
        case 'edit':
            $id = (int)$_POST['id'];
            $name = trim($_POST['name']);
            $description = trim($_POST['description']);

            // 🚫 Validar que el nuevo nombre no exista en otra categoría
            $check = $conn->prepare("SELECT id FROM categories WHERE name = ? AND id != ?");
            $check->execute([$name, $id]);
            if ($check->rowCount() > 0) {
                header("Location: ../categories.php?status=error&message=" . urlencode("Ya existe otra categoría con ese nombre"));
                exit;
            }

            $stmt = $conn->prepare("UPDATE categories SET name=?, description=? WHERE id=?");
            $stmt->execute([$name, $description, $id]);

            header("Location: ../categories.php?status=success&message=" . urlencode("Categoría actualizada correctamente"));
            exit;
        break;

        // ==================== ELIMINAR CATEGORÍA ====================
        case 'delete':
            $id = (int)$_GET['id'];

            $stmt = $conn->prepare("DELETE FROM categories WHERE id=?");
            $stmt->execute([$id]);

            header("Location: ../categories.php?status=success&message=" . urlencode("Categoría eliminada correctamente"));
            exit;
        break;

        // ==================== ACCIÓN NO VÁLIDA ====================
        default:
            header("Location: ../categories.php?status=error&message=" . urlencode("Acción no válida"));
            exit;
    }

} catch (PDOException $e) {
    header("Location: ../categories.php?status=error&message=" . urlencode("Error: " . $e->getMessage()));
    exit;
}
