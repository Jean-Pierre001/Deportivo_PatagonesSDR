<?php
include '../includes/conn.php';

$action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_STRING);

try {
    if ($action === 'add') {
        $name = $_POST['name'] ?? '';
        $category_id = intval($_POST['category_id'] ?? 0);
        $subcategory_id = !empty($_POST['subcategory_id']) ? intval($_POST['subcategory_id']) : null;
        $base_price = floatval($_POST['base_price'] ?? 0);
        $attendant_phone = $_POST['attendant_phone'] ?? null;

        // Imagen opcional
        $image_path = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/spaces/$filename");
            $image_path = "uploads/spaces/$filename";
        }

        $stmt = $conn->prepare("INSERT INTO spaces (category_id, subcategory_id, name, base_price, image, is_active, attendant_phone) VALUES (?, ?, ?, ?, ?, 1, ?)");
        $stmt->execute([$category_id, $subcategory_id, $name, $base_price, $image_path, $attendant_phone]);

        header("Location: ../spaces.php?status=success&message=Espacio agregado correctamente");
        exit;
    }

    if ($action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $name = $_POST['name'] ?? '';
        $category_id = intval($_POST['category_id'] ?? 0);
        $subcategory_id = !empty($_POST['subcategory_id']) ? intval($_POST['subcategory_id']) : null;
        $base_price = floatval($_POST['base_price'] ?? 0);
        $attendant_phone = $_POST['attendant_phone'] ?? null;

        $image_set = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/spaces/$filename");
            $image_path = "uploads/spaces/$filename";
            $image_set = ", image=?";
        }

        if ($image_set) {
            $stmt = $conn->prepare("UPDATE spaces SET category_id=?, subcategory_id=?, name=?, base_price=? $image_set, attendant_phone=? WHERE id=?");
            $stmt->execute([$category_id, $subcategory_id, $name, $base_price, $image_path, $attendant_phone, $id]);
        } else {
            $stmt = $conn->prepare("UPDATE spaces SET category_id=?, subcategory_id=?, name=?, base_price=?, attendant_phone=? WHERE id=?");
            $stmt->execute([$category_id, $subcategory_id, $name, $base_price, $attendant_phone, $id]);
        }

        header("Location: ../spaces.php?status=success&message=Espacio actualizado correctamente");
        exit;
    }

    if ($action === 'delete') {
        $id = intval($_GET['id'] ?? 0);

        // Eliminar imagen si existe
        $stmt = $conn->prepare("SELECT image FROM spaces WHERE id=?");
        $stmt->execute([$id]);
        $space = $stmt->fetch();
        if ($space && !empty($space['image']) && file_exists("../" . $space['image'])) {
            unlink("../" . $space['image']);
        }

        $stmt = $conn->prepare("DELETE FROM spaces WHERE id=?");
        $stmt->execute([$id]);

        header("Location: ../spaces.php?status=success&message=Espacio eliminado correctamente");
        exit;
    }

    if ($action === 'toggle') {
        $id = intval($_GET['id'] ?? 0);
        $stmt = $conn->prepare("UPDATE spaces SET is_active = 1 - is_active WHERE id=?");
        $stmt->execute([$id]);

        header("Location: ../spaces.php?status=success&message=Estado del espacio actualizado");
        exit;
    }

} catch (PDOException $e) {
    header("Location: ../spaces.php?status=error&message=" . urlencode($e->getMessage()));
    exit;
}
