<?php
require_once __DIR__ . '/../config.php';

// API: Pairing code verification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pair_code'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
        exit;
    }

    $pairCode = trim($_POST['pair_code']);
    if ($pairCode === '') {
        echo json_encode(['success' => false, 'error' => 'Pairing-Code erforderlich']);
        exit;
    }

    // Check if pairing code exists and is valid
    $stmt = $pdo->prepare("SELECT * FROM devices WHERE pairing_code = ?");
    $stmt->execute([$pairCode]);
    $device = $stmt->fetch();

    if ($device) {
        // Update device to mark it as paired with this user
        $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
        $stmt = $pdo->prepare("UPDATE devices SET user_id = ?, status = 'online' WHERE pairing_code = ?");
        $stmt->execute([$userId, $pairCode]);

        echo json_encode(['success' => true, 'device_uid' => $device['device_uid'], 'device_name' => $device['name']]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Ungültiger Pairing-Code']);
    }
    exit;
}

// Default
http_response_code(404);
echo json_encode(['success' => false, 'error' => 'Endpoint not found']);

