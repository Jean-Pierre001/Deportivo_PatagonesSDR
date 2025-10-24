<?php
require_once '../includes/conn.php';
session_start();

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        // Buscar usuario por email
        $sql = "SELECT * FROM customers WHERE email = :email LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if (!$user) {
            throw new Exception("Correo o contraseña incorrectos.");
        }

        // Verificar contraseña
        if (!password_verify($password, $user['password'])) {
            throw new Exception("Correo o contraseña incorrectos.");
        }

        // Crear sesión
        $_SESSION['customer_id'] = $user['id'];
        $_SESSION['customer_name'] = $user['full_name'];
        $_SESSION['customer_phone'] = $user['phone'];
        $_SESSION['customer_email'] = $user['email'];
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
