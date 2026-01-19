<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

function normalize_string(?string $value, int $max): string
{
    $value = trim((string) $value);
    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $max);
    }
    return substr($value, 0, $max);
}

function with_query(string $url, string $query): string
{
    $parts = explode('#', $url, 2);
    $base = $parts[0];
    $hash = $parts[1] ?? '';
    $separator = strpos($base, '?') !== false ? '&' : '?';
    $result = $base . $separator . $query;
    if ($hash !== '') {
        $result .= '#' . $hash;
    }
    return $result;
}

function log_error(string $message): void
{
    $logDir = __DIR__ . DIRECTORY_SEPARATOR . 'logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    $line = '[' . gmdate('c') . '] ' . $message . PHP_EOL;
    @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'submit.log', $line, FILE_APPEND | LOCK_EX);
}

$name = normalize_string($_POST['name'] ?? '', 120);
$email = normalize_string($_POST['email'] ?? '', 160);
$company = normalize_string($_POST['company'] ?? '', 160);
$service = normalize_string($_POST['service'] ?? '', 160);
$message = normalize_string($_POST['message'] ?? '', 2000);
$policy = isset($_POST['policy']) ? 1 : 0;
$source = normalize_string($_POST['source'] ?? 'index', 40);
$estimateTotalRaw = normalize_string($_POST['estimate_total'] ?? '', 32);
$estimateTotal = is_numeric($estimateTotalRaw) ? (float) $estimateTotalRaw : null;
$estimateBreakdown = normalize_string($_POST['estimate_breakdown'] ?? '', 2000);
$estimateOptions = normalize_string($_POST['estimate_options'] ?? '', 255);

$errors = [];
if ($name === '') {
    $errors[] = 'name';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'email';
}
if ($service === '') {
    $errors[] = 'service';
}
if ($message === '') {
    $errors[] = 'message';
}
if ($policy !== 1) {
    $errors[] = 'policy';
}

$redirects = [
    'contacts' => 'contacts.php#contact-form',
    'index' => 'index.php#cta',
];

$redirect = $redirects[$source] ?? 'index.php';

if ($errors) {
    header('Location: ' . with_query($redirect, 'error=1'));
    exit;
}

try {
    $config = require __DIR__ . DIRECTORY_SEPARATOR . 'config.php';
    if (!is_array($config) || ($config['driver'] ?? '') !== 'mysql') {
        throw new RuntimeException('Invalid database configuration');
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $config['host'],
        (int) $config['port'],
        $config['database'],
        $config['charset'] ?? 'utf8mb4'
    );

    $pdo = new PDO($dsn, $config['username'], $config['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS requests (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            email VARCHAR(160) NOT NULL,
            company VARCHAR(160) NULL,
            service VARCHAR(160) NOT NULL,
            message TEXT NOT NULL,
            policy TINYINT(1) NOT NULL,
            source VARCHAR(40) NOT NULL,
            ip_address VARCHAR(64) NULL,
            user_agent VARCHAR(255) NULL,
            estimate_total DECIMAL(10,2) NULL,
            estimate_breakdown TEXT NULL,
            estimate_options VARCHAR(255) NULL,
            created_at DATETIME NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    foreach ([
        'ALTER TABLE requests ADD COLUMN estimate_total DECIMAL(10,2) NULL',
        'ALTER TABLE requests ADD COLUMN estimate_breakdown TEXT NULL',
        'ALTER TABLE requests ADD COLUMN estimate_options VARCHAR(255) NULL',
    ] as $statement) {
        try {
            $pdo->exec($statement);
        } catch (Throwable $e) {
            // Column likely exists.
        }
    }

    $stmt = $pdo->prepare(
        'INSERT INTO requests (name, email, company, service, message, policy, source, ip_address, user_agent, estimate_total, estimate_breakdown, estimate_options, created_at)
         VALUES (:name, :email, :company, :service, :message, :policy, :source, :ip_address, :user_agent, :estimate_total, :estimate_breakdown, :estimate_options, :created_at)'
    );
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':company' => $company,
        ':service' => $service,
        ':message' => $message,
        ':policy' => $policy,
        ':source' => $source,
        ':ip_address' => normalize_string($_SERVER['REMOTE_ADDR'] ?? '', 64),
        ':user_agent' => normalize_string($_SERVER['HTTP_USER_AGENT'] ?? '', 255),
        ':estimate_total' => $estimateTotal,
        ':estimate_breakdown' => $estimateBreakdown,
        ':estimate_options' => $estimateOptions,
        ':created_at' => gmdate('Y-m-d H:i:s'),
    ]);
} catch (Throwable $e) {
    log_error($e->getMessage());
    header('Location: ' . with_query($redirect, 'error=db'));
    exit;
}

header('Location: ' . with_query($redirect, 'sent=1'));
exit;
