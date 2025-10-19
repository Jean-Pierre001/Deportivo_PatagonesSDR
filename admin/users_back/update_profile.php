<?php
require '../includes/conn.php';
session_start();

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: ../login.php");
    exit();
}

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);

if ($password !== "") {
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, password=? WHERE id=?");
    $stmt->execute([$name, $email, $hashed, $user_id]);
} else {
    $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
    $stmt->execute([$name, $email, $user_id]);
}

// Actualizar variables de sesión
$_SESSION['username'] = $name;
$_SESSION['email'] = $email;

header("Location: ../index.php");
exit();
?>
