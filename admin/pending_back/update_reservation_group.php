<?php
include '../includes/conn.php';
include '../includes/session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET') {

    $group_id = $_REQUEST['group_id'] ?? '';
    $action = $_REQUEST['action'] ?? '';
    $redirect = $_REQUEST['redirect'] ?? '../pending.php'; // Redirección por defecto

    if (!$group_id || !in_array($action, ['confirmar', 'cancelar', 'pendiente'])) {
        die("Parámetros inválidos.");
    }

    // Determinar el nuevo estado
    switch ($action) {
        case 'confirmar':
            $new_status = 'confirmada';
            break;
        case 'cancelar':
            $new_status = 'cancelada';
            break;
        case 'pendiente':
            $new_status = 'pendiente';
            break;
        default:
            die("Acción no válida.");
    }

    try {
        $conn->beginTransaction();

        if (strpos($group_id, 'individual_') === 0) {
            // Reserva individual
            $id = (int) str_replace('individual_', '', $group_id);
            $stmt = $conn->prepare("UPDATE reservations SET status = ? WHERE id = ?");
            $stmt->execute([$new_status, $id]);
        } else {
            // Grupo de reservas
            $stmt = $conn->prepare("UPDATE reservations SET status = ? WHERE reservation_group_id = ?");
            $stmt->execute([$new_status, $group_id]);
        }

        $conn->commit();

        // Mensaje dinámico
        $msg = match ($action) {
            'confirmar' => 'confirmadas',
            'cancelar' => 'canceladas',
            'pendiente' => 'marcadas como pendientes',
            default => ''
        };

        // Redirigir a la página de origen con mensaje
        header("Location: $redirect?msg=success&text=Reservas $msg correctamente");
        exit;

    } catch (PDOException $e) {
        $conn->rollBack();
        $error = addslashes($e->getMessage());
        echo "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error al actualizar',
                text: '$error',
                confirmButtonColor: '#3085d6'
            }).then(() => {
                window.location.href = '$redirect';
            });
        </script>";
        exit;
    }
}
?>
