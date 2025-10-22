<?php
include '../includes/conn.php';
include '../includes/session.php';

$group_id = $_GET['group_id'] ?? '';
$action = $_GET['action'] ?? '';

if (!$group_id || !in_array($action, ['confirmar', 'cancelar'])) {
    die("Parámetros inválidos.");
}

// Determinar el nuevo estado
$new_status = $action === 'confirmar' ? 'confirmada' : 'cancelada';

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

    // Redirigir a pending.php con mensaje
    $msg = $action === 'confirmar' ? 'confirmadas' : 'canceladas';
    header("Location: ../pending.php?msg=success&text=Reservas $msg correctamente");
    exit;

} catch (PDOException $e) {
    $conn->rollBack();
    $msg = addslashes($e->getMessage());
    header("Location: ../pending.php?msg=error&text=Error al actualizar reservas: $msg");
    exit;
}
?>
