<?php
require_once __DIR__ . '/../config.php';

// Handle Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'error' => 'Ungültiges E-Mail Format']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['company_name'] = $user['company_name'];
        $_SESSION['role'] = $user['role'];
        echo json_encode(['success' => true, 'user_id' => $user['id'], 'company_name' => $user['company_name']]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Ungültige Anmeldedaten']);
    }
    exit;
}

// Handle Registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $company_name = trim($_POST['company_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
        exit;
    }

    if (empty($company_name) || empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'error' => 'Alle Felder ausfüllen']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'error' => 'Ungültiges E-Mail Format']);
        exit;
    }

    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'error' => 'E-Mail wird bereits verwendet']);
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (company_name, email, password_hash, role) VALUES (?, ?, ?, 'customer')");
    if ($stmt->execute([$company_name, $email, $hash])) {
        $userId = $pdo->lastInsertId();
        $_SESSION['user_id'] = $userId;
        $_SESSION['company_name'] = $company_name;
        $_SESSION['role'] = 'customer';
        echo json_encode(['success' => true, 'user_id' => $userId, 'company_name' => $company_name]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Registrierung fehlgeschlagen']);
    }
    exit;
}

// Handle Logout
if (isset($_GET['logout'])) {
    if (!verify_csrf_token($_GET['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
        exit;
    }
    session_destroy();
    echo json_encode(['success' => true]);
    exit;
}

// Authenticated checks below
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Nicht angemeldet']);
    exit;
}

$userId = $_SESSION['user_id'];

// Get My Devices
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['my_devices'])) {
    $stmt = $pdo->prepare("SELECT * FROM devices WHERE user_id = ?");
    $stmt->execute([$userId]);
    $devices = $stmt->fetchAll();
    echo json_encode(['success' => true, 'devices' => $devices]);
    exit;
}

// Get My Media
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['media'])) {
    $stmt = $pdo->prepare("SELECT * FROM media WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$userId]);
    $media = $stmt->fetchAll();
    echo json_encode(['success' => true, 'media' => $media]);
    exit;
}

// Get My Schedules
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['schedules'])) {
    $stmt = $pdo->prepare("SELECT * FROM schedules WHERE user_id = ? ORDER BY start_date DESC");
    $stmt->execute([$userId]);
    $schedules = $stmt->fetchAll();
    echo json_encode(['success' => true, 'schedules' => $schedules]);
    exit;
}

// Handle Media Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['media_file'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
        exit;
    }

    $title = trim($_POST['media_title'] ?? 'Ohne Titel');
    $type = $_POST['media_type'] ?? 'image';
    $duration = (int)($_POST['duration_seconds'] ?? 10);
    $is_ad = isset($_POST['is_ad']) && $_POST['is_ad'] == '1' ? 1 : 0;

    // Validate MIME type
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'video/mp4'];
    if (!in_array($type, $allowedTypes)) {
        echo json_encode(['success' => false, 'error' => 'Ungültiger Medientyp']);
        exit;
    }

    $uploadDir = __DIR__ . '/../uploads/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $file = $_FILES['media_file'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $extensionWhitelist = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'mp4'];
    if (!in_array($ext, $extensionWhitelist)) {
        echo json_encode(['success' => false, 'error' => 'Ungültige Dateiendung']);
        exit;
    }

    // Secure filename with uniqid prefix
    $filename = uniqid('media_') . '.' . $ext;
    $targetPath = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        $relativePath = '/uploads/' . $filename;
        $stmt = $pdo->prepare("INSERT INTO media (user_id, title, file_path, type, duration_seconds, is_ad) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $title, $relativePath, $type, $duration, $is_ad]);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Datei-Upload fehlgeschlagen']);
    }
    exit;
}

// Handle Schedule Creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_schedule'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
        exit;
    }

    $media_id = (int)$_POST['media_id'];
    $device_id = !empty($_POST['device_id']) ? (int)$_POST['device_id'] : null;

    // Validate start_date format YYYY-MM-DD
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['start_date'] ?? '')) {
        echo json_encode(['success' => false, 'error' => 'Ungültiges Start-Datum']);
        exit;
    }
    $start_date = $_POST['start_date'];

    // Validate end_date format YYYY-MM-DD
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['end_date'] ?? '')) {
        echo json_encode(['success' => false, 'error' => 'Ungültiges End-Datum']);
        exit;
    }
    $end_date = $_POST['end_date'];

    // Validate start_date <= end_date
    if (strtotime($start_date) > strtotime($end_date)) {
        echo json_encode(['success' => false, 'error' => 'End-Datum muss nach Start-Datum liegen']);
        exit;
    }

    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $weekdays = $_POST['weekdays'] ?? 'mo,di,mi,do,fr,sa,so';
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    $stmt = $pdo->prepare("INSERT INTO schedules (user_id, media_id, device_id, start_date, end_date, start_time, end_time, weekdays, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$userId, $media_id, $device_id, $start_date, $end_date, $start_time, $end_time, $weekdays, $is_active]);
    echo json_encode(['success' => true]);
    exit;
}

// Handle Media Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_media'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
        exit;
    }

    $mediaId = (int)($_POST['media_id'] ?? 0);
    if ($mediaId <= 0) {
        echo json_encode(['success' => false, 'error' => 'Ungültige media_id']);
        exit;
    }

    // Fetch the media row first to get the file path
    $stmt = $pdo->prepare("SELECT * FROM media WHERE id = ?");
    $stmt->execute([$mediaId]);
    $media = $stmt->fetch();

    if (!$media) {
        echo json_encode(['success' => false, 'error' => 'Mediendatensatz nicht gefunden']);
        exit;
    }

    // Unlink the physical file if it exists
    $filePath = dirname(__DIR__) . '/' . ltrim($media['file_path'], '/');
    if (is_file($filePath)) {
        @unlink($filePath);
    }

    $stmt = $pdo->prepare("DELETE FROM media WHERE id = ?");
    $stmt->execute([$mediaId]);
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid request']);
