<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deviceUid = $_POST['device_uid'] ?? '';
    $batteryLevel = (int)($_POST['battery_level'] ?? 100);
    $isCharging = (int)($_POST['is_charging'] ?? 0);

    if (empty($deviceUid)) exit;

    // Check for missed heartbeats (3 missed = >180 seconds since last heartbeat)
    $stmtDevice = $pdo->prepare("SELECT id, user_id, last_heartbeat FROM devices WHERE device_uid = ?");
    $stmtDevice->execute([$deviceUid]);
    $device = $stmtDevice->fetch();

    if ($device && $device['last_heartbeat']) {
        $now = time();
        $lastHB = strtotime($device['last_heartbeat']);
        $diff = $now - $lastHB;
        if ($diff > 180) {
            // Insert offline alert
            $stmtAlert = $pdo->prepare("INSERT INTO alerts (device_id, user_id, type, message, created_at) VALUES (?, ?, 'offline', 'Device offline - missed 3 heartbeats', CURRENT_TIMESTAMP)");
            $stmtAlert->execute([$device['id'], $device['user_id']]);
        }
    }

    $stmt = $pdo->prepare("UPDATE devices SET last_heartbeat = CURRENT_TIMESTAMP, battery_level = ?, is_charging = ?, status = 'online' WHERE device_uid = ?");
    $stmt->execute([$batteryLevel, $isCharging, $deviceUid]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['device_uid'])) {
    $deviceUid = $_GET['device_uid'];
    $stmt = $pdo->prepare("SELECT * FROM devices WHERE device_uid = ?");
    $stmt->execute([$deviceUid]);
    $device = $stmt->fetch();

    if ($device) {
        // Return media schedule for the device
        $stmt = $pdo->prepare("
            SELECT m.*
            FROM media m
            JOIN schedules s ON m.id = s.media_id
            WHERE (s.device_id = ? OR s.device_id IS NULL)
            AND s.is_active = 1
        ");
        $stmt->execute([$device['id']]);
        $media = $stmt->fetchAll();
        echo json_encode(['success' => true, 'media' => $media]);
    }
    exit;
}
?>
