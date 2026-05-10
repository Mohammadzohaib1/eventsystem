<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

$db   = getDB();
$stmt = $db->prepare(
    'SELECT * FROM notifications WHERE user_id = :uid ORDER BY created_at DESC LIMIT 20'
);
$stmt->execute(['uid' => $_SESSION['user_id']]);

jsonResponse(['success' => true, 'notifications' => $stmt->fetchAll()]);
