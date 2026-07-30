<?php
require_once __DIR__ . '/auth.php';
require_login();
require_once __DIR__ . '/db.php';

$pdo = getDB();

$id = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$id = $_POST['id'] ?? null;
} else {
	$id = $_GET['id'] ?? null;
}

if (empty($id) || !ctype_digit((string)$id)) {
	header('Location: ' . rtrim(BASE_URL, '/') . '/admin/products.php?error=invalid_id');
	exit;
}

try {
	$stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
	$stmt->execute([':id' => $id]);
	header('Location: ' . rtrim(BASE_URL, '/') . '/admin/products.php?deleted=1');
	exit;
} catch (Exception $e) {
	header('Location: ' . rtrim(BASE_URL, '/') . '/admin/products.php?error=delete_failed');
	exit;
}

?>
