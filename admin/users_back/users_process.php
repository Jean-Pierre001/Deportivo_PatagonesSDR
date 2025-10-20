<?php
require '../includes/conn.php';

$action = $_GET['action'] ?? '';

try {
    switch ($action) {

        // AGREGAR USUARIO
        case 'add':
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role = $_POST['role'];

            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, ?, 1)");
            $stmt->execute([$name, $email, $password, $role]);

            header("Location: ../users.php?status=success&message=Usuario agregado correctamente");
            exit;

        // EDITAR USUARIO
        case 'edit':
            $id = (int)$_POST['id'];
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $role = $_POST['role'];
            $status = (int)$_POST['status'];
            $newPassword = trim($_POST['password'] ?? '');

            if (!empty($newPassword)) {
                $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET name=?, email=?, password=?, role=?, status=? WHERE id=?");
                $stmt->execute([$name, $email, $hashed, $role, $status, $id]);
            } else {
                $stmt = $conn->prepare("UPDATE users SET name=?, email=?, role=?, status=? WHERE id=?");
                $stmt->execute([$name, $email, $role, $status, $id]);
            }

            header("Location: ../users.php?status=success&message=Usuario actualizado correctamente");
            exit;

        // ELIMINAR USUARIO
        case 'delete':
            $id = (int)$_GET['id'];

            // Verificamos que el ID exista antes de eliminar
            $check = $conn->prepare("SELECT id FROM users WHERE id=?");
            $check->execute([$id]);
            if ($check->rowCount() === 0) {
                header("Location: ../users.php?status=error&message=El usuario no existe o ya fue eliminado");
                exit;
            }

            $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
            $stmt->execute([$id]);

            header("Location: ../users.php?status=success&message=Usuario eliminado correctamente");
            exit;

        // ACCIÓN NO VÁLIDA
        default:
            header("Location: ../users.php?status=error&message=Acción no válida o incompleta");
            exit;
    }

} catch (PDOException $e) {
    // Manejo de errores de base de datos con alerta visual
    $error = urlencode("Error en la base de datos: " . $e->getMessage());
    header("Location: ../users.php?status=error&message=$error");
    exit;
}
