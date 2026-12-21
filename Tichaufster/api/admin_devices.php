<?php
require_once __DIR__ . '/../config.php';

// Check for admin
$isAdmin = isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0; // Simplified for now, should check role
// Assuming a role check exists in session or via database if needed later.

// Admin: Get all devices
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['admin']) && $_GET['admin'] === '1') {
    $stmt = $pdo->prepare("SELECT * FROM devices");
    $stmt->execute();
    $devices = $stmt->fetchAll();
    echo json_encode(['success' => true, 'devices' => $devices]);
    exit;
}

// Admin: Lock/Unlock device
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['device_id']) && isset($_POST['action'])) {
    $deviceId = (int)$_POST['device_id'];
    $action = $_POST['action']; // 'online', 'locked'

    $stmt = $pdo->prepare("UPDATE devices SET status = ? WHERE id = ?");
    $stmt->execute([$action, $deviceId]);
    echo json_encode(['success' => true]);
    exit;
}

http_response_code(404);
echo json_encode(['success' => false, 'error' => 'Endpoint not found']);
