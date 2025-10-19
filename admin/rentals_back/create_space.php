<?php
header('Content-Type: application/json');
include '../includes/conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0);
    $subcategory_id = intval($_POST['subcategory_id'] ?? 0);
    $base_price = floatval($_POST['base_price'] ?? 0);

    if (empty($name) || !$category_id || $base_price <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Todos los campos obligatorios deben ser completados correctamente.']);
        exit;
    }

    $image_name = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = uniqid('space_').'.'.$ext;
        $target = '../assets/images/'.$image_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    try {
        $stmt = $conn->prepare("INSERT INTO spaces (category_id, subcategory_id, name, base_price, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$category_id, $subcategory_id ?: null, $name, $base_price, $image_name]);
        echo json_encode(['status' => 'success', 'message' => 'Espacio creado correctamente.']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Error al crear espacio: '.$e->getMessage()]);
    }
}
?>
