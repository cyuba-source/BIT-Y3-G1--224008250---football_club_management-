<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

header('Content-Type: application/json; charset=utf-8');
$q = trim($_GET['q'] ?? '');
if ($q === '') {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare('SELECT player_id, full_name, position, jersey_no, profile_picture FROM players WHERE full_name LIKE :q OR position LIKE :q ORDER BY full_name LIMIT 10');
$stmt->execute(['q' => '%' . $q . '%']);
echo json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE);
