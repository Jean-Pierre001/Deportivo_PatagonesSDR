<?php
include '../includes/conn.php';

$action = $_GET['action'] ?? '';

try {
    if ($action === 'add') {
        $category_id = $_POST['category_id'] ?? null;
        $parent_id = $_POST['parent_id'] ?: null;
        $name = trim($_POST['name'] ?? '');
        $description = $_POST['description'] ?? '';

        // Validación: campos requeridos
        if (empty($name)) {
            throw new Exception('El nombre de la subcategoría es obligatorio.');
        }

        // Validación: categoría existente
        $checkCat = $conn->prepare("SELECT id FROM categories WHERE id = ?");
        $checkCat->execute([$category_id]);
        if ($checkCat->rowCount() === 0) {
            throw new Exception('La categoría seleccionada no existe.');
        }

        // Validación: nombre duplicado (mismo nombre, misma categoría y mismo parent)
        $check = $conn->prepare("
            SELECT id FROM subcategories 
            WHERE name = ? AND category_id = ? AND 
                  (parent_id = ? OR (parent_id IS NULL AND ? IS NULL))
        ");
        $check->execute([$name, $category_id, $parent_id, $parent_id]);
        if ($check->rowCount() > 0) {
            throw new Exception('Ya existe una subcategoría con ese nombre en esta categoría.');
        }

        // Insertar
        $stmt = $conn->prepare("INSERT INTO subcategories (category_id, parent_id, name, description) VALUES (?, ?, ?, ?)");
        $stmt->execute([$category_id, $parent_id, $name, $description]);

        $status = 'success';
        $message = 'Subcategoría agregada correctamente.';
    }

    elseif ($action === 'edit') {
        $id = $_POST['id'] ?? null;
        $category_id = $_POST['category_id'] ?? null;
        $parent_id = $_POST['parent_id'] ?: null;
        $name = trim($_POST['name'] ?? '');
        $description = $_POST['description'] ?? '';

        if (empty($id) || empty($name)) {
            throw new Exception('Faltan datos requeridos.');
        }

        // Validación: existencia de la subcategoría
        $checkExist = $conn->prepare("SELECT id FROM subcategories WHERE id = ?");
        $checkExist->execute([$id]);
        if ($checkExist->rowCount() === 0) {
            throw new Exception('La subcategoría no existe.');
        }

        // Validación: duplicado al editar
        $checkDup = $conn->prepare("
            SELECT id FROM subcategories 
            WHERE name = ? AND category_id = ? AND 
                  (parent_id = ? OR (parent_id IS NULL AND ? IS NULL)) AND id != ?
        ");
        $checkDup->execute([$name, $category_id, $parent_id, $parent_id, $id]);
        if ($checkDup->rowCount() > 0) {
            throw new Exception('Ya existe otra subcategoría con ese nombre en esta categoría.');
        }

        // Actualizar
        $stmt = $conn->prepare("UPDATE subcategories SET category_id=?, parent_id=?, name=?, description=? WHERE id=?");
        $stmt->execute([$category_id, $parent_id, $name, $description, $id]);

        $status = 'success';
        $message = 'Subcategoría editada correctamente.';
    }

    elseif ($action === 'delete') {
        $id = $_GET['id'] ?? null;

        if (empty($id)) {
            throw new Exception('ID inválido.');
        }

        // Validar que exista
        $checkExist = $conn->prepare("SELECT id FROM subcategories WHERE id=?");
        $checkExist->execute([$id]);
        if ($checkExist->rowCount() === 0) {
            throw new Exception('La subcategoría no existe o ya fue eliminada.');
        }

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
?>
