<?php
// ===== Конфигурация базы данных для InfinityFree =====
// Данные берутся из переменных окружения для безопасности
// В панели InfinityFree настройте их через .htaccess или напрямую

define('DB_HOST', getenv('DB_HOST') ?: 'sql313.infinityfree.com');
define('DB_NAME', getenv('DB_NAME') ?: 'if0_43795271_valeryballet_cms');
define('DB_USER', getenv('DB_USER') ?: 'if0_43795271_valeryballet_cms');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('SITE_URL', getenv('SITE_URL') ?: 'https://valeryballet.site.je');
define('ADMIN_PASSWORD', getenv('ADMIN_PASSWORD') ?: 'change_me_in_production');

// Подключение к БД
function getDb() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        // Не раскрываем детали подключения пользователю
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed']);
        exit;
    }
}

// Проверка админ-сессии
function isAdmin() {
    return isset($_SESSION['valery_admin']) && $_SESSION['valery_admin'] === true;
}

// Защита от несанкционированного доступа
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: /admin/login.php');
        exit;
    }
}

// Генерация CSRF-токена
function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>