<?php
require_once __DIR__ . '/../includes/db.php';
header('Content-Type: application/json; charset=utf-8');
if (session_status() === PHP_SESSION_NONE) session_start();
$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
	if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
		http_response_code(403);
		echo json_encode(['error' => 'Forbidden']);
		exit;
	}
	$id = intval($_POST['id'] ?? 0);
	if ($id <= 0) {
		echo json_encode(['error' => 'Invalid id']);
		exit;
	}
	$stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
	$stmt->execute([$id]);
	echo json_encode(['success' => true]);
	exit;
}

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
try {
	if ($q !== '') {
		$stmt = $pdo->prepare('SELECT id, name, price, stock FROM products WHERE name LIKE ? OR id = ? LIMIT 200');
		$stmt->execute(["%$q%", intval($q)]);
	} else {
		$stmt = $pdo->query('SELECT id, name, price, stock FROM products LIMIT 200');
	}
	$rows = $stmt->fetchAll();
} catch (Exception $e) {
	$rows = [];
}

echo json_encode($rows);

?>
