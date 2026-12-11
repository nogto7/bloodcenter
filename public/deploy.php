<?php
/**
 * Git Webhook Deploy Script
 *
 * Хэрэглээ:
 *   1. git commit & push хийсний дараа
 *   2. https://yourdomain/deploy.php?token=YOUR_SECRET дуудна
 *      (эсвэл "X-Deploy-Token: YOUR_SECRET" header-ээр)
 *   3. Сервер дээр git pull + Laravel cache clear автоматаар ажиллана
 *
 * Тохиргоо:
 *   - Token-ийг КОДОНД БИЧИХГҮЙ. Хоёр аргын аль нэг:
 *     a) GitHub repo → Settings → Secrets → Actions-д DEPLOY_SECRET хадгалж,
 *        түүний SHA-256 hash-ийг доорх DEPLOY_SECRET_SHA256-д бичнэ (hash нь нууц биш).
 *        hash гаргах: printf %s 'SECRET' | shasum -a 256
 *     b) Серверийн .env-д DEPLOY_SECRET=<32+ тэмдэгт> — байвал (a)-г дарж хэрэглэнэ.
 *     (secret үүсгэх: php -r "echo bin2hex(random_bytes(24));")
 *   - .github/workflows/deploy.yml нь main руу push хийх бүрт үүнийг дуудна.
 *   - SSH key: сервер дээр GitHub-руу ssh key бүртгэсэн байх (git pull ажиллахын тулд)
 *   - Файлын эрх: www-data/apache хэрэглэгч git pull хийх эрхтэй байх
 */

// .env-ээс нэг утга унших (Laravel ачаалахгүйгээр)
function deploy_env(string $key, string $envFile): string {
    if (!is_readable($envFile)) return '';
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (preg_match('/^\s*' . preg_quote($key, '/') . '\s*=\s*(.*)$/', $line, $m)) {
            return trim($m[1], " \t\"'");
        }
    }
    return '';
}

// GitHub secret DEPLOY_SECRET-ийн SHA-256 hash (нууц биш, 192-bit санамсаргүй утгын hash)
const DEPLOY_SECRET_SHA256 = 'd2a447c50a25c99fc91b6eea4afa69067925effad8ebf05e9659f10f113702eb';

// ============================================================
// CONFIG — энд тохируулна
// ============================================================
$config = [
    'secret_token'  => deploy_env('DEPLOY_SECRET', __DIR__ . '/../.env'),
    'repo_path'     => '/opt/sites/bloodcenter.mn',           // Сервер дээрх project зам
    'branch'        => 'main',                                // Git branch
    'php_binary'    => 'php',                                 // php binary зам (жнь: /usr/bin/php)
    'log_file'      => __DIR__ . '/../storage/logs/deploy.log',   // Deploy лог
];

// ============================================================
// AUTH CHECK
// ============================================================
$token = (string) ($_SERVER['HTTP_X_DEPLOY_TOKEN'] ?? $_GET['token'] ?? '');
$secret = $config['secret_token'];

header('Content-Type: application/json; charset=utf-8');

// .env-д хангалттай урт secret байвал түүнийг, үгүй бол суулгасан hash-ийг ашиглана
$expectedHash = strlen($secret) >= 32 ? hash('sha256', $secret) : DEPLOY_SECRET_SHA256;

if (!preg_match('/^[0-9a-f]{64}$/', $expectedHash)) {
    http_response_code(503);
    echo json_encode(['status' => 'error', 'message' => 'Deploy disabled: DEPLOY_SECRET not configured']);
    exit;
}

if ($token === '' || !hash_equals($expectedHash, hash('sha256', $token))) {
    usleep(500000); // brute-force-ыг удаашруулах
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Invalid token']);
    exit;
}

// ============================================================
// DEPLOY
// ============================================================
$startTime = microtime(true);
$output = [];
$errors = [];

// Helper: run command and capture output
function run($cmd, $cwd = null) {
    $descriptors = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ];
    $process = proc_open($cmd, $descriptors, $pipes, $cwd);
    if (!is_resource($process)) {
        return ['ok' => false, 'output' => "Failed to run: {$cmd}", 'code' => -1];
    }
    fclose($pipes[0]);
    $stdout = stream_get_contents($pipes[1]); fclose($pipes[1]);
    $stderr = stream_get_contents($pipes[2]); fclose($pipes[2]);
    $code = proc_close($process);
    return [
        'ok'     => $code === 0,
        'output' => trim($stdout . "\n" . $stderr),
        'code'   => $code,
    ];
}

$steps = [];
$repoPath = $config['repo_path'];
$php = $config['php_binary'];

// Step 1: git pull
$steps[] = ['name' => 'git pull', 'result' => run("git pull origin {$config['branch']}", $repoPath)];

// Step 2: composer install (if composer.lock changed)
$steps[] = ['name' => 'composer install', 'result' => run("composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --ignore-platform-reqs 2>&1", $repoPath)];

// Step 3: Laravel cache clear
$steps[] = ['name' => 'config:clear', 'result' => run("{$php} artisan config:clear", $repoPath)];
$steps[] = ['name' => 'view:clear',   'result' => run("{$php} artisan view:clear", $repoPath)];
$steps[] = ['name' => 'cache:clear',  'result' => run("{$php} artisan cache:clear", $repoPath)];
$steps[] = ['name' => 'route:clear',  'result' => run("{$php} artisan route:clear", $repoPath)];

// Step 4: Run migrations (schema changes)
$steps[] = ['name' => 'migrate',      'result' => run("{$php} artisan migrate --force", $repoPath)];

// Step 5: Optimize (optional — production cache)
$steps[] = ['name' => 'config:cache', 'result' => run("{$php} artisan config:cache", $repoPath)];
$steps[] = ['name' => 'route:cache',  'result' => run("{$php} artisan route:cache", $repoPath)];

// Step 6: File permissions
$steps[] = ['name' => 'permissions', 'result' => run("chmod -R 775 storage bootstrap/cache", $repoPath)];

$elapsed = round((microtime(true) - $startTime) * 1000);

// ============================================================
// BUILD RESPONSE
// ============================================================
$allOk = true;
$report = [];
foreach ($steps as $step) {
    $ok = $step['result']['ok'];
    if (!$ok) $allOk = false;
    $report[] = [
        'step'   => $step['name'],
        'status' => $ok ? 'OK' : 'FAIL',
        'output' => mb_substr($step['result']['output'], 0, 500),
    ];
}

$response = [
    'status'    => $allOk ? 'success' : 'partial_failure',
    'time_ms'   => $elapsed,
    'branch'    => $config['branch'],
    'timestamp' => date('Y-m-d H:i:s'),
    'steps'     => $report,
];

// Write to log
$logLine = date('Y-m-d H:i:s') . " | " . ($allOk ? 'OK' : 'FAIL') . " | {$elapsed}ms | " . $_SERVER['REMOTE_ADDR'] . "\n";
foreach ($report as $r) {
    $logLine .= "  [{$r['status']}] {$r['step']}: " . str_replace("\n", " ", mb_substr($r['output'], 0, 200)) . "\n";
}
$logLine .= "---\n";
@file_put_contents($config['log_file'], $logLine, FILE_APPEND | LOCK_EX);

// Output
header('Content-Type: application/json; charset=utf-8');
echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);