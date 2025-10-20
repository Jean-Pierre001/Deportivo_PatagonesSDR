<?php
include 'includes/session.php';
include 'includes/conn.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $reservation_id = intval($_POST['reservation_id']);

    try {
        if($action === 'confirmar') {
            $stmt = $conn->prepare("UPDATE reservations SET status = 'confirmada' WHERE id = ?");
        } elseif($action === 'cancelar') {
            $stmt = $conn->prepare("UPDATE reservations SET status = 'cancelada' WHERE id = ?");
        } elseif($action === 'pendiente') {
            $stmt = $conn->prepare("UPDATE reservations SET status = 'pendiente' WHERE id = ?");
        }
        $stmt->execute([$reservation_id]);
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    } catch(PDOException $e) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '".addslashes($e->getMessage())."',
                confirmButtonColor: '#3085d6'
            });
        </script>";
    }
}
?>
