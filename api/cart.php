<?php

require_once __DIR__ . '/../config.php';

if(session_status() === PHP_SESSION_NONE){
    session_start();
}


header('Content-Type: application/json');


if(empty($_SESSION['user_id'])){

    echo json_encode([
        "success"=>false,
        "message"=>"Not logged in"
    ]);

    exit;

}


$conn = new mysqli(DB_HOST,DB_USER,DB_PASS,DB_NAME);


if($conn->connect_error){

    echo json_encode([
        "success"=>false
    ]);

    exit;

}


$product_id = $_POST['product_id'] ?? 0;


$user_id = $_SESSION['user_id'];



$check = $conn->prepare("
SELECT id 
FROM cart 
WHERE user_id=? AND product_id=?
");


$check->bind_param(
"ii",
$user_id,
$product_id
);


$check->execute();


$result=$check->get_result();



if($result->num_rows > 0){


    $update=$conn->prepare("
    UPDATE cart 
    SET quantity = quantity + 1
    WHERE user_id=? AND product_id=?
    ");


    $update->bind_param(
    "ii",
    $user_id,
    $product_id
    );


    $update->execute();


}else{


    $insert=$conn->prepare("
    INSERT INTO cart(user_id,product_id)
    VALUES(?,?)
    ");


    $insert->bind_param(
    "ii",
    $user_id,
    $product_id
    );


    $insert->execute();

}



echo json_encode([
    "success"=>true
]);