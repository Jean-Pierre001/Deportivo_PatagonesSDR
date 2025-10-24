<?php
include_once '../includes/conn.php';
include_once '../includes/session.php';
header('Content-Type: application/json');

if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

$customer_id = $_SESSION['customer_id'];
$full_name   = trim($_POST['fullName'] ?? '');
$email       = trim($_POST['email'] ?? '');
$phone       = trim($_POST['phone'] ?? '');
$currentPass = trim($_POST['currentPassword'] ?? '');
$newPass     = trim($_POST['newPassword'] ?? '');
$profile_photo = null;

try {
    // Obtener datos actuales
    $stmt = $conn->prepare("SELECT email, password FROM customers WHERE id = ?");
    $stmt->execute([$customer_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // ----------------------
    // Subida de imagen
    // ----------------------
    if (!empty($_FILES['profilePicture']['name'])) {
        // Ruta absoluta para guardar el archivo
        $uploadDir = __DIR__ . '/../admin/uploads/customers/';

        // Crear carpeta si no existe
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        // Nombre único del archivo
        $filename = uniqid('') . '.' . pathinfo($_FILES['profilePicture']['name'], PATHINFO_EXTENSION);

        // Ruta completa en el servidor
        $target = $uploadDir . $filename;

        // Mover archivo
        if (move_uploaded_file($_FILES['profilePicture']['tmp_name'], $target)) {
            // Guardar ruta relativa para HTML
            $profile_photo = 'uploads/customers/' . $filename;
        }
    }

    // ----------------------
    // Preparar actualización
    // ----------------------
    $params = [$full_name, $phone];
    $sqlParts = [];

    // Cambiar email (opcional)
    if (!empty($email) && $email !== $user['email']) {
        $sqlParts[] = "email = ?";
        $params[] = $email;
    }

    // Cambiar contraseña (opcional)
    if (!empty($newPass)) {
        if (empty($currentPass)) {
            echo json_encode(['success' => false, 'message' => 'Debes ingresar tu contraseña actual.']);
            exit();
        }
        if (!password_verify($currentPass, $user['password'])) {
            echo json_encode(['success' => false, 'message' => 'La contraseña actual es incorrecta.']);
            exit();
        }
        $sqlParts[] = "password = ?";
        $params[] = password_hash($newPass, PASSWORD_DEFAULT);
    }

    // Cambiar foto de perfil (opcional)
    if ($profile_photo) {
        $sqlParts[] = "profile_photo = ?";
        $params[] = $profile_photo;
    }

    // Construir SQL final
    $sql = "UPDATE customers SET full_name = ?, phone = ?"
         . (!empty($sqlParts) ? ", " . implode(", ", $sqlParts) : "")
         . " WHERE id = ?";
    $params[] = $customer_id;

    // Ejecutar actualización
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);

    // ----------------------
    // ⚡ Actualizar sesión en vivo
    // ----------------------
    updateCustomerSession($customer_id, $conn);

    echo json_encode(['success' => true, 'message' => 'Perfil actualizado correctamente.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
