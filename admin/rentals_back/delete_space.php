<?php
include '../includes/conn.php';

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];

    // Primero elimina servicios extra asociados
    $conn->prepare("DELETE FROM extra_services WHERE space_id = ?")->execute([$id]);

    // Luego elimina el espacio
    $stmt = $conn->prepare("DELETE FROM spaces WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: ../rentals.php");
exit;
