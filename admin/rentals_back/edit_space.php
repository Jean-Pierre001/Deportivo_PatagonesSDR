<?php
include '../includes/conn.php';

$id = $_POST['id'] ?? null;
$name = $_POST['name'] ?? '';
$category_id = $_POST['category_id'] ?? null;
$subcategory_id = $_POST['subcategory_id'] ?? null;
$base_price = $_POST['base_price'] ?? null;

if($id && $name && $category_id && $base_price !== null){
    $stmt = $conn->prepare("UPDATE spaces SET name=?, category_id=?, subcategory_id=?, base_price=? WHERE id=?");
    $stmt->execute([$name, $category_id, $subcategory_id ?: null, $base_price, $id]);
    echo json_encode(['status'=>'success','message'=>'Espacio actualizado']);
} else {
    echo json_encode(['status'=>'error','message'=>'Datos incompletos']);
}
