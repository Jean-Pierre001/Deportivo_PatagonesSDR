<?php
require '../includes/conn.php';
require '../includes/session.php'; // ✅ Para acceder a $_SESSION['user_id'] y $_SESSION['role']

$action = $_GET['action'] ?? '';

try {
    switch ($action) {

        // 🔹 AGREGAR USUARIO
        case 'add':
            // Solo los administradores pueden agregar usuarios
            if ($_SESSION['role'] !== 'admin') {
                header("Location: ../users.php?status=error&message=No tienes permiso para agregar usuarios");
                exit;
            }

            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role = $_POST['role'];

            if (empty($name) || empty($email) || empty($_POST['password'])) {
                header("Location: ../users.php?status=error&message=Datos incompletos");
                exit;
            }

            // Verificar si el correo ya existe
            $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);
            if ($check->rowCount() > 0) {
                header("Location: ../users.php?status=error&message=El correo ya está registrado");
                exit;
            }

            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, ?, 1)");
            $stmt->execute([$name, $email, $password, $role]);

            header("Location: ../users.php?status=success&message=Usuario agregado correctamente");
            exit;

        // 🔹 EDITAR USUARIO
        case 'edit':
            $id = (int)$_POST['id'];
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $role = $_POST['role'];
            $status = (int)$_POST['status'];
            $newPassword = trim($_POST['password'] ?? '');

            // Si el usuario no es admin, solo puede editarse a sí mismo (sin cambiar su rol)
            if ($_SESSION['role'] !== 'admin' && $_SESSION['user_id'] !== $id) {
                header("Location: ../users.php?status=error&message=No tienes permiso para editar a otros usuarios");
                exit;
            }

            // Si el usuario común intenta cambiar su propio rol → no permitido
            if ($_SESSION['role'] !== 'admin') {
                $role = 'user';
            }

            // Evitar dejar el nombre o email vacío
            if (empty($name) || empty($email)) {
                header("Location: ../users.php?status=error&message=Datos incompletos");
                exit;
            }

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

        // 🔹 ELIMINAR USUARIO
        case 'delete':
            $id = (int)$_GET['id'];

            // Solo los administradores pueden eliminar
            if ($_SESSION['role'] !== 'admin') {
                header("Location: ../users.php?status=error&message=No tienes permiso para eliminar usuarios");
                exit;
            }

            // No permitir que el usuario se elimine a sí mismo
            if ($id === (int)$_SESSION['user_id']) {
                header("Location: ../users.php?status=error&message=No puedes eliminar tu propia cuenta activa");
                exit;
            }

            // Verificar existencia del usuario
            $check = $conn->prepare("SELECT id FROM users WHERE id = ?");
            $check->execute([$id]);
            if ($check->rowCount() === 0) {
                header("Location: ../users.php?status=error&message=El usuario no existe o ya fue eliminado");
                exit;
            }

            // Eliminar usuario
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$id]);

            header("Location: ../users.php?status=success&message=Usuario eliminado correctamente");
            exit;

        // 🔹 ACCIÓN INVÁLIDA
        default:
            header("Location: ../users.php?status=error&message=Acción no válida o incompleta");
            exit;
    }

} catch (PDOException $e) {
    $error = urlencode("Error en la base de datos: " . $e->getMessage());
    header("Location: ../users.php?status=error&message=$error");
    exit;
}
