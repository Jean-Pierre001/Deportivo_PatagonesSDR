<?php
require 'includes/conn.php';
session_start();

// Validar entrada
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    header("Location: login.php?error=Datos inválidos");
    exit();
}

try {
    $stmt = $conn->prepare("SELECT id, name, email, password, role, status FROM users WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user && $user['status'] == 1 && password_verify($password, $user['password'])) {
        // Crear sesión segura
        session_regenerate_id(true);

        $_SESSION['user_id']    = $user['id'];
        $_SESSION['username']   = $user['name'];
        $_SESSION['email']      = $user['email'];
        $_SESSION['role']       = $user['role'];
        $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
        $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
        $_SESSION['last_regen'] = time();

        // Redirección según el rol
        if ($user['role'] === 'admin' || $user['role'] == 1) {
            header("Location: admin/index.php");
        } else {
            header("Location: admin/includes/logout.php");
            //header("Location: index.php");
        }
        exit();

    } else {
        header("Location: login.php?error=Correo o contraseña incorrectos");
        exit();
    }

} catch (PDOException $e) {
    header("Location: login.php?error=Error interno en el servidor");
    exit();
}
