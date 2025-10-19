<?php
header('Content-Type: application/json');
include '../includes/conn.php';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $category_id = intval($_POST['category_id'] ?? 0);
        $subcategory_id = intval($_POST['subcategory_id'] ?? 0);
        $base_price = floatval($_POST['base_price'] ?? 0);

        if (empty($name) || !$category_id || $base_price < 0) {
            echo json_encode(['status' => 'error', 'message' => 'Todos los campos obligatorios deben ser completados correctamente.']);
            exit;
        }

        $image_name = null;

        // Verificar si se subió una imagen
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = uniqid('space_') . '.' . $ext;

            // Carpeta de uploads
            $target_dir = '../uploads/img/';
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true); // Crear carpeta si no existe
            }

            $target_file = $target_dir . $image_name;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                echo json_encode(['status' => 'error', 'message' => 'Error al subir la imagen.']);
                exit;
            }
        }

        $stmt = $conn->prepare("INSERT INTO spaces (category_id, subcategory_id, name, base_price, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$category_id, $subcategory_id ?: null, $name, $base_price, $image_name]);

        echo json_encode(['status' => 'success', 'message' => 'Espacio creado correctamente.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Método no permitido']);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
