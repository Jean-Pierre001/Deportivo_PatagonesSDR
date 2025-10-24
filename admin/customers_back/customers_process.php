<?php
include_once '../includes/conn.php';
include_once '../includes/session.php';

if (!isset($_GET['action']) && !isset($_POST['action'])) {
    die("Acción no definida.");
}

$action = $_GET['action'] ?? $_POST['action'];

try {
    switch($action) {

        // ==================== AGREGAR CLIENTE ====================
        case 'add':
            $full_name = $_POST['full_name'];
            $email = $_POST['email'] ?: null;
            $phone = $_POST['phone'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $is_member = isset($_POST['is_member']) ? (int)$_POST['is_member'] : 0;
            $profile_photo = null;

            // Subir foto si existe
            if (!empty($_FILES['profile_photo']['name'])) {
                $ext = pathinfo($_FILES['profile_photo']['name'], PATHINFO_EXTENSION);
                $profile_photo = 'uploads/customers/' . uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['profile_photo']['tmp_name'], '../' . $profile_photo);
            }

            $stmt = $conn->prepare("INSERT INTO customers (full_name, email, phone, password, is_member, profile_photo) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$full_name, $email, $phone, $password, $is_member, $profile_photo]);
            header("Location: ../customers_admin.php");
            exit;
        break;

        // ==================== EDITAR CLIENTE ====================
        case 'edit':
            $id = $_POST['id'];
            $full_name = $_POST['full_name'];
            $email = $_POST['email'] ?: null;
            $phone = $_POST['phone'];
            $is_member = isset($_POST['is_member']) ? (int)$_POST['is_member'] : 0;

            $params = [$full_name, $email, $phone, $is_member];
            $sql = "UPDATE customers SET full_name = ?, email = ?, phone = ?, is_member = ?";

            // Cambiar contraseña si se pasó
            if (!empty($_POST['password'])) {
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $sql .= ", password = ?";
                $params[] = $password;
            }

            // Cambiar foto si se pasó
            if (!empty($_FILES['profile_photo']['name'])) {
                // Obtener la ruta de la foto actual para eliminarla
                $stmtOld = $conn->prepare("SELECT profile_photo FROM customers WHERE id = ?");
                $stmtOld->execute([$id]);
                $old = $stmtOld->fetch(PDO::FETCH_ASSOC);

                if (!empty($old['profile_photo']) && file_exists('../' . $old['profile_photo'])) {
                    unlink('../' . $old['profile_photo']); // Eliminar archivo antiguo
                }

                // Subir la nueva foto
                $ext = pathinfo($_FILES['profile_photo']['name'], PATHINFO_EXTENSION);
                $profile_photo = 'uploads/customers/' . uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['profile_photo']['tmp_name'], '../' . $profile_photo);

                $sql .= ", profile_photo = ?";
                $params[] = $profile_photo;
            }

            $sql .= " WHERE id = ?";
            $params[] = $id;

            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            header("Location: ../customers_admin.php");
            exit;
        break;

        // ==================== ELIMINAR CLIENTE ====================
        case 'delete':
            $id = $_GET['id'];
            $stmt = $conn->prepare("DELETE FROM customers WHERE id = ?");
            $stmt->execute([$id]);
            header("Location: ../customers_admin.php");
            exit;
        break;

        // ==================== TOGGLE SOCIO ====================
        case 'toggle_member':
            $id = $_GET['id'];
            $is_member = $_GET['is_member'];
            $stmt = $conn->prepare("UPDATE customers SET is_member = ? WHERE id = ?");
            $stmt->execute([$is_member, $id]);
            header("Location: ../customers_admin.php");
            exit;
        break;

        default:
            die("Acción no válida.");
    }
} catch (PDOException $e) {
    die("Error en la base de datos: " . $e->getMessage());
}
