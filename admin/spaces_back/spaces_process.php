<?php
include '../includes/conn.php';

$action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_STRING);

try {
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $category_id = intval($_POST['category_id'] ?? 0);
        $subcategory_id = !empty($_POST['subcategory_id']) ? intval($_POST['subcategory_id']) : null;
        $base_price = floatval($_POST['base_price'] ?? 0);
        $attendant_phone = $_POST['attendant_phone'] ?? null;

        // Validación: nombre obligatorio
        if (empty($name)) {
            throw new Exception('El nombre del espacio es obligatorio.');
        }

        // Validación: categoría existente
        $checkCat = $conn->prepare("SELECT id FROM categories WHERE id=?");
        $checkCat->execute([$category_id]);
        if ($checkCat->rowCount() === 0) {
            throw new Exception('La categoría seleccionada no existe.');
        }

        // Validación: nombre único
        $checkDup = $conn->prepare("SELECT id FROM spaces WHERE name = ?");
        $checkDup->execute([$name]);
        if ($checkDup->rowCount() > 0) {
            throw new Exception('Ya existe un espacio con ese nombre.');
        }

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
        $name = trim($_POST['name'] ?? '');
        $category_id = intval($_POST['category_id'] ?? 0);
        $subcategory_id = !empty($_POST['subcategory_id']) ? intval($_POST['subcategory_id']) : null;
        $base_price = floatval($_POST['base_price'] ?? 0);
        $attendant_phone = $_POST['attendant_phone'] ?? null;

        if (empty($id) || empty($name)) {
            throw new Exception('Faltan datos obligatorios.');
        }

        // Validar existencia del espacio
        $checkExist = $conn->prepare("SELECT id FROM spaces WHERE id=?");
        $checkExist->execute([$id]);
        if ($checkExist->rowCount() === 0) {
            throw new Exception('El espacio no existe.');
        }

        // Validación: nombre único (excepto el espacio actual)
        $checkDup = $conn->prepare("SELECT id FROM spaces WHERE name = ? AND id != ?");
        $checkDup->execute([$name, $id]);
        if ($checkDup->rowCount() > 0) {
            throw new Exception('Ya existe otro espacio con ese nombre.');
        }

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

} catch (Exception $e) {
    header("Location: ../spaces.php?status=error&message=" . urlencode($e->getMessage()));
    exit;
}
?>
