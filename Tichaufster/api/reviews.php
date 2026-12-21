<?php
require_once __DIR__ . '/../config.php';

// Admin: Get all reviews
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['admin']) && $_GET['admin'] === '1') {
    $stmt = $pdo->prepare("
        SELECT r.*, d.device_uid, u.company_name
        FROM reviews r
        JOIN devices d ON r.device_id = d.id
        JOIN users u ON r.user_id = u.id
        ORDER BY r.created_at DESC
    ");
    $stmt->execute();
    $reviews = $stmt->fetchAll();
    echo json_encode(['success' => true, 'reviews' => $reviews]);
    exit;
}

// Portal: Get reviews for user
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['my_reviews'])) {
    $userId = $_SESSION['user_id'] ?? 0;
    $stmt = $pdo->prepare("
        SELECT r.*, d.device_uid
        FROM reviews r
        JOIN devices d ON r.device_id = d.id
        WHERE r.user_id = ?
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$userId]);
    $reviews = $stmt->fetchAll();
    echo json_encode(['success' => true, 'reviews' => $reviews]);
    exit;
}

// Admin: Delete review
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_id'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
        exit;
    }
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->execute([(int)$_POST['review_id']]);
    echo json_encode(['success' => true]);
    exit;
}

// Portal: Submit review
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
        exit;
    }
    $userId = $_SESSION['user_id'] ?? 0;
    $deviceId = (int)$_POST['device_id'];
    $stars = (int)$_POST['stars'];
    $comment = trim($_POST['comment'] ?? '');

    // 60-second cooldown check
    $stmt = $pdo->prepare("SELECT created_at FROM reviews WHERE device_id = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->execute([$deviceId]);
    $lastReview = $stmt->fetch();
    if ($lastReview && (time() - strtotime($lastReview['created_at'])) < 60) {
        echo json_encode(['success' => false, 'error' => 'Bitte warten Sie kurz vor der nächsten Bewertung.']);
        exit;
    }

    if ($stars < 0 || $stars > 5) {
        echo json_encode(['success' => false, 'error' => 'Invalid stars']);
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT INTO reviews (user_id, device_id, stars, comment, redirected_to_google)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$userId, $deviceId, $stars, htmlspecialchars($comment, ENT_QUOTES, 'UTF-8'), 0]);

    echo json_encode(['success' => true]);
    exit;
}

http_response_code(404);
echo json_encode(['success' => false, 'error' => 'Endpoint not found']);

