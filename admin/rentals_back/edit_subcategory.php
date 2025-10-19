<?php
include '../includes/conn.php';

$id = $_POST['id'] ?? null;
$name = $_POST['name'] ?? '';
$category_id = $_POST['category_id'] ?? null;

if($id && $name && $category_id){
    $stmt = $conn->prepare("UPDATE subcategories SET name=?, category_id=? WHERE id=?");
    $stmt->execute([$name, $category_id, $id]);
    echo json_encode(['status'=>'success','message'=>'Subcategoría actualizada']);
} else {
    echo json_encode(['status'=>'error','message'=>'Datos incompletos']);
}
