<?php
include '../includes/conn.php';

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];

    // Primero elimina espacios de la subcategoría
    $conn->prepare("DELETE FROM spaces WHERE subcategory_id = ?")->execute([$id]);

    // Luego elimina la subcategoría
    $stmt = $conn->prepare("DELETE FROM subcategories WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: ../rentals.php");
exit;
