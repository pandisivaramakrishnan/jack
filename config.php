<?php
declare(strict_types=1);

session_start();

$appConfigFile = __DIR__ . '/app_config.php';
$databaseConfigFile = __DIR__ . '/database.php';

if (is_file($appConfigFile)) {
    require $appConfigFile;
}
if (!is_file($databaseConfigFile)) {
    $databaseConfigFile = __DIR__ . '/database.example.php';
}
require $databaseConfigFile;

if (isset($BASE_URL) && trim((string)$BASE_URL) !== '') {
    $baseUrl = rtrim((string)$BASE_URL, '/') . '/';
} else {
    $baseUrl = null;
}

function app_base_url(): ?string {
    global $baseUrl;
    return $baseUrl;
}

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    $pdo = null;
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function base_url(string $path = ''): string {
    $configuredBaseUrl = app_base_url();
    if ($configuredBaseUrl !== null) {
        return $configuredBaseUrl . ltrim($path, '/');
    }

    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $marker = '/find-it/';
    $markerPosition = strpos($script, $marker);
    if ($markerPosition !== false) {
        $base = substr($script, 0, $markerPosition) . $marker;
        return rtrim($base, '/') . '/' . ltrim($path, '/');
    }

    $base = preg_replace('#/(?:admin|student)/[^/]*$#', '/', $script);
    if ($base === $script) {
        $base = preg_replace('#/[^/]*$#', '/', $script);
    }
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): bool {
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

function uploaded_image_type(array $file): ?string {
    if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return null;
    }

    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $type = $finfo ? finfo_file($finfo, $file['tmp_name']) : null;
        if ($finfo) {
            finfo_close($finfo);
        }
        if (is_string($type)) {
            return $type;
        }
    }

    $extension = strtolower(pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
    return [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
    ][$extension] ?? null;
}

function ensure_upload_directory(string $directory): bool {
    $path = __DIR__ . '/../' . trim($directory, '/');
    if (is_dir($path)) {
        return is_writable($path);
    }
    return @mkdir($path, 0755, true) && is_writable($path);
}

function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

function require_login(): void {
    if (!is_logged_in()) {
        $_SESSION['flash_error'] = 'Please sign in to continue.';
        header('Location: ' . base_url('login.php'));
        exit;
    }
}
