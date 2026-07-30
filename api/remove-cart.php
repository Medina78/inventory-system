<?php

require_once '../config.php';

session_start();

$conn = new mysqli(DB_HOST,DB_USER,DB_PASS,DB_NAME);


$cart_id = $_POST['cart_id'];


$stmt = $conn->prepare("
DELETE FROM cart 
WHERE id=?
");

$stmt->bind_param("i",$cart_id);


if($stmt->execute()){

echo json_encode([
"success"=>true
]);

}else{

echo json_encode([
"success"=>false
]);

}
