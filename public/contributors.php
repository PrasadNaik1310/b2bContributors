<?php
header("content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once __DIR__ . '/../config/db.php';

$stmt = $pdo->query("
    SELECT unique_id as uniqueId, name FROM contributors WHERE is_active = 1 ORDER BY name ASC");

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    