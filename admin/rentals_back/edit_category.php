<?php
include '../includes/conn.php';

$id = $_POST['id'] ?? null;
$name = $_POST['name'] ?? '';

if($id && $name){
    $stmt = $conn->prepare("UPDATE categories SET name=? WHERE id=?");
    $stmt->execute([$name, $id]);
    echo json_encode(['status'=>'success','message'=>'Categoría actualizada']);
} else {
    echo json_encode(['status'=>'error','message'=>'Datos incompletos']);
}
