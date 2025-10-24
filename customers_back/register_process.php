<?php
require_once '../includes/conn.php';
session_start();

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $full_name = trim($_POST['full_name']);
        $password = trim($_POST['password']);
        $phone = trim($_POST['phone']);
        $email = !empty($_POST['email']) ? trim($_POST['email']) : null;
        $is_member = 0; // no lo define el usuario

        if (empty($full_name) || empty($password) || empty($phone)) {
            throw new Exception("Por favor, complete todos los campos obligatorios.");
        }

        // Validar email único si fue proporcionado
        if ($email) {
            $stmt = $conn->prepare("SELECT id FROM customers WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            if ($stmt->fetch()) {
                throw new Exception("El correo electrónico ya está registrado. Intente con otro.");
            }
        }

        // Hash de contraseña
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Foto de perfil
        $profile_photo = null;
        if (!empty($_FILES['profile_photo']['name'])) {
            $targetDir = "../admin/uploads/customers/";
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
            $fileName = uniqid() . "_" . basename($_FILES["profile_photo"]["name"]);
            $targetFile = $targetDir . $fileName;
            move_uploaded_file($_FILES["profile_photo"]["tmp_name"], $targetFile);
            $profile_photo = $targetDir . $fileName;
        }

        // Insertar cliente
        $sql = "INSERT INTO customers (full_name, password, phone, email, is_member, profile_photo)
                VALUES (:full_name, :password, :phone, :email, :is_member, :profile_photo)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':full_name' => $full_name,
            ':password' => $password_hash,
            ':phone' => $phone,
            ':email' => $email,
            ':is_member' => $is_member,
            ':profile_photo' => $profile_photo
        ]);

        // Crear sesión
        $_SESSION['customer_id'] = $conn->lastInsertId();
        $_SESSION['customer_name'] = $full_name;
        $_SESSION['customer_phone'] = $phone;
        $_SESSION['customer_email'] = $email;
        $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
        $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];

        header("Location: ../index.php");
        exit;
    }
} catch (Exception $e) {
    // Redirigir con mensaje de error
    header("Location: ../index.php?status=error&message=" . urlencode($e->getMessage()));
    exit;
}
