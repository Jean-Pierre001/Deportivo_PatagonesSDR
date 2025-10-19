<?php
require '../includes/conn.php';

$action = $_GET['action'] ?? '';

switch ($action) {

    case 'add':
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = $_POST['role'];

        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, ?, 1)");
        $stmt->execute([$name, $email, $password, $role]);
        header("Location: ../users.php");
        exit();

    case 'edit':
        $id = (int)$_POST['id'];
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $role = $_POST['role'];
        $status = (int)$_POST['status'];
        $newPassword = trim($_POST['password'] ?? '');

        if (!empty($newPassword)) {
            // Si se ingresó una nueva contraseña, se hashea y se actualiza también
            $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET name=?, email=?, password=?, role=?, status=? WHERE id=?");
            $stmt->execute([$name, $email, $hashed, $role, $status, $id]);
        } else {
            // Si no se cambió la contraseña
            $stmt = $conn->prepare("UPDATE users SET name=?, email=?, role=?, status=? WHERE id=?");
            $stmt->execute([$name, $email, $role, $status, $id]);
        }

        header("Location: ../users.php");
        exit();

    case 'delete':
        $id = (int)$_GET['id'];
        $conn->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
        header("Location: ../users.php");
        exit();

    default:
        header("Location: ../users.php");
        exit();
}
