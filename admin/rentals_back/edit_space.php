<?php
header('Content-Type: application/json');
include '../includes/conn.php';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $id = intval($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $category_id = intval($_POST['category_id'] ?? 0);
        $subcategory_id = intval($_POST['subcategory_id'] ?? 0);
        $base_price = floatval($_POST['base_price'] ?? 0);

        if (!$id || !$name || !$category_id || $base_price < 0) {
            echo json_encode(['status' => 'error', 'message' => 'Datos incompletos o inválidos.']);
            exit;
        }

        // Obtener imagen actual
        $stmt = $conn->prepare("SELECT image FROM spaces WHERE id=?");
        $stmt->execute([$id]);
        $space = $stmt->fetch();
        $image_name = $space['image'];

        // Verificar si se subió una nueva imagen
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = uniqid('space_') . '.' . $ext;

            $target_dir = '../uploads/img/';
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }

            $target_file = $target_dir . $image_name;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                echo json_encode(['status' => 'error', 'message' => 'Error al subir la imagen.']);
                exit;
            }
        }

        // Actualizar registro
        $stmt = $conn->prepare("UPDATE spaces SET name=?, category_id=?, subcategory_id=?, base_price=?, image=? WHERE id=?");
        $stmt->execute([$name, $category_id, $subcategory_id ?: null, $base_price, $image_name, $id]);

        echo json_encode(['status' => 'success', 'message' => 'Espacio actualizado correctamente.']);
        
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Método no permitido']);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
