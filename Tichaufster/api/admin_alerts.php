<?php
require_once __DIR__ . '/../config.php';

// Admin: Get all alerts
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['admin']) && $_GET['admin'] === '1') {
    $stmt = $pdo->prepare("
        SELECT a.*, d.device_uid, u.company_name, u.email
        FROM alerts a
        JOIN devices d ON a.device_id = d.id
        JOIN users u ON a.user_id = u.id
        ORDER BY a.created_at DESC
    ");
    $stmt->execute();
    $alerts = $stmt->fetchAll();
    echo json_encode(['success' => true, 'alerts' => $alerts]);
    exit;
}

// Admin: Mark alert as read
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['alert_id'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
        exit;
    }
    $alertId = (int)$_POST['alert_id'];
    $stmt = $pdo->prepare("UPDATE alerts SET is_read = TRUE WHERE id = ?");
    $stmt->execute([$alertId]);
    echo json_encode(['success' => true]);
    exit;
}

http_response_code(404);
echo json_encode(['success' => false, 'error' => 'Endpoint not found']);

