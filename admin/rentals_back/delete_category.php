<?php
include '../includes/conn.php';

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];

    // Primero elimina subcategorías y espacios relacionados (opcional según tu diseño)
    $conn->prepare("DELETE FROM spaces WHERE category_id = ?")->execute([$id]);
    $conn->prepare("DELETE FROM subcategories WHERE category_id = ?")->execute([$id]);

    // Luego elimina la categoría
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: ../rentals.php");
exit;
