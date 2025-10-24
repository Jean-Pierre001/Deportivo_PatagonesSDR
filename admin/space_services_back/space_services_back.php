<?php
include '../includes/conn.php';

$action = $_GET['action'] ?? '';

try {
    if ($action == 'add') {
        $space_id = intval($_POST['space_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $price = floatval($_POST['price'] ?? 0.00);

        // Validaciones
        if (empty($name)) {
            throw new Exception('El nombre del servicio es obligatorio.');
        }
        if ($price < 0) {
            throw new Exception('El precio no puede ser negativo.');
        }

        // Validar que no exista otro servicio con el mismo nombre en el mismo espacio
        $checkDup = $conn->prepare("SELECT id FROM extra_services WHERE space_id=? AND name=?");
        $checkDup->execute([$space_id, $name]);
        if ($checkDup->rowCount() > 0) {
            throw new Exception('Ya existe un servicio con ese nombre en este espacio.');
        }

        $stmt = $conn->prepare("INSERT INTO extra_services (space_id, name, price) VALUES (?, ?, ?)");
        $stmt->execute([$space_id, $name, $price]);

        header("Location: ../space_services.php?space_id=$space_id&status=success&message=Servicio agregado correctamente");
        exit;
    }

    if ($action == 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $space_id = intval($_POST['space_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $price = floatval($_POST['price'] ?? 0.00);

        // Validaciones
        if (empty($name)) {
            throw new Exception('El nombre del servicio es obligatorio.');
        }
        if ($price < 0) {
            throw new Exception('El precio no puede ser negativo.');
        }

        // Validar que no exista otro servicio con el mismo nombre en el mismo espacio (excepto este)
        $checkDup = $conn->prepare("SELECT id FROM extra_services WHERE space_id=? AND name=? AND id != ?");
        $checkDup->execute([$space_id, $name, $id]);
        if ($checkDup->rowCount() > 0) {
            throw new Exception('Ya existe otro servicio con ese nombre en este espacio.');
        }

        $stmt = $conn->prepare("UPDATE extra_services SET name=?, price=? WHERE id=?");
        $stmt->execute([$name, $price, $id]);

        header("Location: ../space_services.php?space_id=$space_id&status=success&message=Servicio editado correctamente");
        exit;
    }

    if ($action == 'delete') {
        $id = intval($_GET['id'] ?? 0);
        $space_id = intval($_GET['space_id'] ?? 0);

        $stmt = $conn->prepare("DELETE FROM extra_services WHERE id=?");
        $stmt->execute([$id]);

        header("Location: ../space_services.php?space_id=$space_id&status=success&message=Servicio eliminado correctamente");
        exit;
    }

    // Acción inválida
    $space_id = intval($_GET['space_id'] ?? 0);
    header("Location: ../space_services.php?space_id=$space_id&status=error&message=Acción no válida");
    exit;

} catch (Exception $e) {
    $space_id = intval($_POST['space_id'] ?? $_GET['space_id'] ?? 0);
    header("Location: ../space_services.php?space_id=$space_id&status=error&message=" . urlencode($e->getMessage()));
    exit;
}
