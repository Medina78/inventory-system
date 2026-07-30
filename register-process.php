<?php

session_start();

header('Content-Type: application/json');

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/config.php';

$response = [
    'success' => false,
    'error' => ''
];


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    $response['error'] = 'Invalid request.';
    echo json_encode($response);
    exit;

}


$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';



if ($name === '' || $email === '' || $password === '') {

    $response['error'] = 'Please fill in all fields.';
    echo json_encode($response);
    exit;

}


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $response['error'] = 'Please enter a valid email.';
    echo json_encode($response);
    exit;

}


if (strlen($password) < 6) {

    $response['error'] = 'Password must be at least 6 characters.';
    echo json_encode($response);
    exit;

}


try {

    $pdo = getDB();
    
    $check = $pdo->prepare("
        SELECT id 
        FROM users 
        WHERE email = :email
    ");

    $check->execute([
        ':email' => $email
    ]);


    if ($check->fetch()) {

        $response['error'] = 'Email already exists.';
        echo json_encode($response);
        exit;

    }

    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );



    $stmt = $pdo->prepare("
    INSERT INTO users 
    (name, email, password, role)
    VALUES
    (:name, :email, :password, :role)
");


$stmt->execute([

    ':name' => $name,

    ':email' => $email,

    ':password' => $hashedPassword,

    ':role' => 'client'

]);


$_SESSION['user_id'] = $pdo->lastInsertId();
$_SESSION['name'] = $name;
$_SESSION['role'] = 'client';


$response['success'] = true;

$response['redirect'] = rtrim(BASE_URL, '/') . '/client/client-index.php';



} catch (PDOException $e) {


    $response['error'] = 'Database error: ' . $e->getMessage();


}



echo json_encode($response);

?>