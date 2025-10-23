<?php
require_once '../includes/conn.php';
session_start();

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $full_name = trim($_POST['full_name']);
        $password = trim($_POST['password']);

        $sql = "SELECT * FROM customers WHERE full_name = :full_name LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':full_name' => $full_name]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            throw new Exception("Nombre o contraseña incorrectos.");
        }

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
    echo "❌ Error: " . $e->getMessage();
}
