<?php
require_once __DIR__ . '/../config.php';

// Admin: Get single campaign
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['admin']) && $_GET['admin'] === '1' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM ads_campaigns WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
    $campaign = $stmt->fetch();
    echo json_encode(['success' => (bool)$campaign, 'campaign' => $campaign ?: null]);
    exit;
}

// Admin: Get all campaigns (including inactive, for management)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['admin']) && $_GET['admin'] === '1') {
    $stmt = $pdo->prepare("SELECT * FROM ads_campaigns ORDER BY start_date DESC");
    $stmt->execute();
    $campaigns = $stmt->fetchAll();
    echo json_encode(['success' => true, 'campaigns' => $campaigns]);
    exit;
}

// Admin: Create campaign
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_campaign'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
        exit;
    }
    $title = trim($_POST['title'] ?? '');
    $file_path = trim($_POST['file_path'] ?? '');
    $type = $_POST['type'] ?? '';
    $target_user_ids = $_POST['target_user_ids'] ?? null;
    $frequency_every_n_slides = (int)($_POST['frequency_every_n_slides'] ?? 3);
    $duration_seconds = (int)($_POST['duration_seconds'] ?? 10);
    $start_date = $_POST['start_date'] ?? null;
    $end_date = $_POST['end_date'] ?? null;
    $is_active = isset($_POST['is_active']) && $_POST['is_active'] === '1';

    if ($title === '' || $file_path === '' || !in_array($type, ['image', 'video'], true)) {
        echo json_encode(['success' => false, 'error' => 'Ungültige Eingaben']);
        exit;
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $start_date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end_date) || $start_date > $end_date) {
        echo json_encode(['success' => false, 'error' => 'Ungültige Datumsangaben']);
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT INTO ads_campaigns (title, file_path, type, target_user_ids, frequency_every_n_slides, duration_seconds, start_date, end_date, is_active)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$title, $file_path, $type, $target_user_ids, $frequency_every_n_slides, $duration_seconds, $start_date, $end_date, $is_active ? 1 : 0]);

    echo json_encode(['success' => true, 'campaign_id' => $pdo->lastInsertId()]);
    exit;
}

// Admin: Update or delete campaign
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['campaign_id'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
        exit;
    }
    if (isset($_POST['delete_campaign'])) {
        $stmt = $pdo->prepare("DELETE FROM ads_campaigns WHERE id = ?");
        $stmt->execute([(int)$_POST['campaign_id']]);
        echo json_encode(['success' => true]);
        exit;
    }
    $title = trim($_POST['title'] ?? '');
    $file_path = trim($_POST['file_path'] ?? '');
    $type = $_POST['type'] ?? '';
    $target_user_ids = $_POST['target_user_ids'] ?? null;
    $frequency_every_n_slides = (int)($_POST['frequency_every_n_slides'] ?? 3);
    $duration_seconds = (int)($_POST['duration_seconds'] ?? 10);
    $start_date = $_POST['start_date'] ?? null;
    $end_date = $_POST['end_date'] ?? null;
    $is_active = isset($_POST['is_active']) && $_POST['is_active'] === '1';

    if ($title === '' || $file_path === '' || !in_array($type, ['image', 'video'], true)) {
        echo json_encode(['success' => false, 'error' => 'Ungültige Eingaben']);
        exit;
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $start_date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end_date) || $start_date > $end_date) {
        echo json_encode(['success' => false, 'error' => 'Ungültige Datumsangaben']);
        exit;
    }

    $stmt = $pdo->prepare("
        UPDATE ads_campaigns SET title = ?, file_path = ?, type = ?, target_user_ids = ?, frequency_every_n_slides = ?, duration_seconds = ?, start_date = ?, end_date = ?, is_active = ?
        WHERE id = ?
    ");
    $stmt->execute([
        $title,
        $file_path,
        $type,
        $target_user_ids,
        $frequency_every_n_slides,
        $duration_seconds,
        $start_date,
        $end_date,
        $is_active ? 1 : 0,
        (int)$_POST['campaign_id']
    ]);
    echo json_encode(['success' => true]);
    exit;
}

// Portal: Get campaigns visible to this user
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['portal']) && $_GET['portal'] === '1') {
    $userId = $_SESSION['user_id'] ?? 0;
    $stmt = $pdo->prepare("
        SELECT * FROM ads_campaigns
        WHERE (target_user_ids IS NULL OR target_user_ids = '')
           OR FIND_IN_SET(?, target_user_ids)
        ORDER BY start_date DESC
    ");
    $stmt->execute([$userId]);
    $campaigns = $stmt->fetchAll();
    echo json_encode(['success' => true, 'campaigns' => $campaigns]);
    exit;
}

http_response_code(404);
echo json_encode(['success' => false, 'error' => 'Endpoint not found']);
