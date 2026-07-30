<?php
require_once __DIR__ . '/../includes/db.php';
header('Content-Type: application/json; charset=utf-8');
$pdo = getDB();

try {
	$stmt = $pdo->query('SELECT id, total, created_at FROM sales LIMIT 200');
	$rows = $stmt->fetchAll();
} catch (Exception $e) {
	$rows = [];
}

echo json_encode($rows);

?>
