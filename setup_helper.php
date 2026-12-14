<?php
/**
 * HS Creations - Shared Hosting Deployment & Diagnostic Helper
 * 
 * Usage: Upload to your public_html folder and visit:
 * https://yourdomain.com/setup_helper.php?key=deploy2026
 * 
 * For security, delete this file after completing setup!
 */

$securityKey = 'deploy2026';
if (!isset($_GET['key']) || $_GET['key'] !== $securityKey) {
    http_response_code(403);
    die('<div style="font-family:sans-serif;padding:40px;text-align:center;"><h2>403 Forbidden</h2><p>Access denied. Provide the correct security key in the URL: <code>?key=deploy2026</code></p></div>');
}

// Locate Laravel main directory
$possibleCorePaths = [
    __DIR__ . '/../hscreations_main',
    __DIR__ . '/../main',
    __DIR__ . '/../hscreations_core',
    __DIR__ . '/../core',
    __DIR__ . '/../laravel',
    __DIR__, // Single folder deployment
];

$corePath = null;
foreach ($possibleCorePaths as $path) {
    if (file_exists($path . '/bootstrap/app.php') && file_exists($path . '/artisan')) {
        $corePath = realpath($path);
        break;
    }
}

$action = $_GET['action'] ?? null;
$message = null;
$error = null;

// Parse .env if it exists
$envData = [];
$envFile = $corePath ? $corePath . '/.env' : null;
if ($envFile && file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) continue;
        if (str_contains($line, '=')) {
            [$k, $v] = explode('=', $line, 2);
            $envData[trim($k)] = trim(trim($v), '"\'');
        }
    }
}

// 1. Storage symlink action
if ($action === 'symlink') {
    if (!$corePath) {
        $error = "Could not find Laravel core directory.";
    } else {
        $target = $corePath . '/storage/app/public';
        $link = __DIR__ . '/storage';
        
        if (file_exists($link)) {
            $message = "Storage link already exists at: $link";
        } else {
            if (@symlink($target, $link)) {
                $message = "Successfully created storage symlink from $target to $link!";
            } else {
                $error = "symlink() function is disabled or failed on this shared host. You can manually copy files or ask your host to enable symlink().";
            }
        }
    }
}

// 2. Clear cache action
if ($action === 'clear_cache' && $corePath) {
    $cacheDirs = [
        $corePath . '/storage/framework/cache/data',
        $corePath . '/storage/framework/views',
        $corePath . '/storage/framework/sessions',
        $corePath . '/bootstrap/cache',
    ];
    $clearedCount = 0;
    foreach ($cacheDirs as $dir) {
        if (is_dir($dir)) {
            $files = glob($dir . '/*');
            foreach ($files as $f) {
                if (is_file($f) && basename($f) !== '.gitignore') {
                    @unlink($f);
                    $clearedCount++;
                }
            }
        }
    }
    $message = "Cache cleared successfully! Removed $clearedCount cached files.";
}

// 3. Toggle Debug Mode
if ($action === 'toggle_debug' && $envFile && file_exists($envFile)) {
    $envContent = file_get_contents($envFile);
    $currentDebug = ($envData['APP_DEBUG'] ?? 'false') === 'true';
    $newDebug = $currentDebug ? 'false' : 'true';
    $envContent = preg_replace('/^APP_DEBUG=.*$/m', 'APP_DEBUG=' . $newDebug, $envContent);
    file_put_contents($envFile, $envContent);
    // clear bootstrap cache
    @unlink($corePath . '/bootstrap/cache/config.php');
    $message = "APP_DEBUG switched to: " . strtoupper($newDebug) . "!";
    $envData['APP_DEBUG'] = $newDebug;
}

// 4. Switch to SQLite (Instant 1-Click Fix)
if ($action === 'switch_to_sqlite' && $envFile && file_exists($envFile)) {
    $envContent = file_get_contents($envFile);
    $envContent = preg_replace('/^DB_CONNECTION=.*$/m', 'DB_CONNECTION=sqlite', $envContent);
    $envContent = preg_replace('/^SESSION_DRIVER=.*$/m', 'SESSION_DRIVER=file', $envContent);
    $envContent = preg_replace('/^CACHE_STORE=.*$/m', 'CACHE_STORE=file', $envContent);
    file_put_contents($envFile, $envContent);
    @unlink($corePath . '/bootstrap/cache/config.php');
    $message = "Successfully switched database to SQLite (file-based) and sessions to file! No MySQL required.";
    $envData['DB_CONNECTION'] = 'sqlite';
    $envData['SESSION_DRIVER'] = 'file';
    $envData['CACHE_STORE'] = 'file';
}

// 5. Delete self action
if ($action === 'delete_self') {
    if (@unlink(__FILE__)) {
        die('<div style="font-family:sans-serif;padding:40px;text-align:center;color:green;"><h2>Deleted!</h2><p>setup_helper.php has been permanently deleted from your server for security.</p><p><a href="/">Go to Homepage &rarr;</a></p></div>');
    } else {
        $error = "Could not automatically delete this file. Please delete setup_helper.php manually using cPanel File Manager.";
    }
}

// System checks
$phpVersion = PHP_VERSION;
$phpPass = version_compare($phpVersion, '8.2.0', '>=');
$extensions = ['openssl', 'pdo', 'mbstring', 'tokenizer', 'xml', 'ctype', 'json', 'bcmath', 'fileinfo', 'curl'];
$extResults = [];
foreach ($extensions as $ext) {
    $extResults[$ext] = extension_loaded($ext);
}

// Storage writable check
$storageWritable = false;
$bootstrapWritable = false;
if ($corePath) {
    $storageWritable = is_writable($corePath . '/storage');
    $bootstrapWritable = is_writable($corePath . '/bootstrap/cache');
}

// Test DB Connection
$dbStatus = null;
$dbError = null;
$tableCounts = [];
if ($corePath && isset($envData['DB_CONNECTION'])) {
    $dbConn = $envData['DB_CONNECTION'];
    try {
        if ($dbConn === 'mysql') {
            $host = $envData['DB_HOST'] ?? '127.0.0.1';
            $port = $envData['DB_PORT'] ?? '3306';
            $dbname = $envData['DB_DATABASE'] ?? '';
            $user = $envData['DB_USERNAME'] ?? '';
            $pass = $envData['DB_PASSWORD'] ?? '';
            
            $pdo = new PDO("mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4", $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_TIMEOUT => 4,
            ]);
            $dbStatus = "Connected to MySQL database [{$dbname}] successfully!";
            
            // Check essential tables
            $tables = ['settings', 'categories', 'products', 'users', 'sessions', 'blog_posts'];
            foreach ($tables as $t) {
                try {
                    $c = $pdo->query("SELECT count(1) FROM `{$t}`")->fetchColumn();
                    $tableCounts[$t] = $c;
                } catch (\Exception $te) {
                    $tableCounts[$t] = 'Missing / Error';
                }
            }
        } elseif ($dbConn === 'sqlite') {
            $sqlitePath = $corePath . '/database/database.sqlite';
            if (!file_exists($sqlitePath)) {
                $dbError = "SQLite database file not found at: {$sqlitePath}";
            } else {
                $pdo = new PDO("sqlite:{$sqlitePath}");
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $dbStatus = "Connected to SQLite database successfully!";
                
                $tables = ['settings', 'categories', 'products', 'users', 'sessions', 'blog_posts'];
                foreach ($tables as $t) {
                    try {
                        $c = $pdo->query("SELECT count(1) FROM \"{$t}\"")->fetchColumn();
                        $tableCounts[$t] = $c;
                    } catch (\Exception $te) {
                        $tableCounts[$t] = 'Missing / Error';
                    }
                }
            }
        }
    } catch (\Exception $e) {
        $dbError = $e->getMessage();
    }
}

// Read last 25 lines of laravel.log
$recentLogs = null;
$logFile = $corePath ? $corePath . '/storage/logs/laravel.log' : null;
if ($logFile && file_exists($logFile) && is_readable($logFile)) {
    $logLines = file($logFile);
    if (!empty($logLines)) {
        $recentLogs = implode("", array_slice($logLines, -35));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HS Creations - Shared Hosting Deployment & Diagnostic Helper</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #f8fafc; color: #1e293b; margin: 0; padding: 30px 15px; }
        .container { max-width: 820px; margin: 0 auto; background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow: hidden; }
        .header { background: #c8102e; color: #ffffff; padding: 24px 30px; }
        .header h1 { margin: 0; font-size: 22px; font-weight: 800; }
        .header p { margin: 5px 0 0; font-size: 13px; opacity: 0.9; }
        .content { padding: 30px; }
        .card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px; margin-bottom: 20px; }
        .card h3 { margin-top: 0; font-size: 15px; color: #0f172a; margin-bottom: 12px; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .badge-green { background: #dcfce7; color: #15803d; }
        .badge-red { background: #fee2e2; color: #b91c1c; }
        .badge-amber { background: #fef3c7; color: #b45309; }
        .btn { display: inline-block; padding: 10px 18px; border-radius: 8px; font-size: 13px; font-weight: 700; text-decoration: none; cursor: pointer; transition: 0.2s; border: none; }
        .btn-primary { background: #c8102e; color: #ffffff; }
        .btn-primary:hover { background: #a60d26; }
        .btn-secondary { background: #e2e8f0; color: #334155; }
        .btn-secondary:hover { background: #cbd5e1; }
        .btn-emerald { background: #059669; color: #ffffff; }
        .btn-emerald:hover { background: #047857; }
        .btn-danger { background: #dc2626; color: #ffffff; }
        .btn-danger:hover { background: #b91c1c; }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; font-weight: 600; }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        td, th { padding: 8px 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        code { background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-size: 12px; color: #0f172a; font-family: monospace; }
        pre { background: #0f172a; color: #f8fafc; padding: 14px; border-radius: 8px; font-size: 12px; overflow-x: auto; max-height: 280px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>HS Creations — Shared Hosting Setup & Diagnostic Helper</h1>
        <p>Pre-flight verification, database testing, error log inspection & repair actions</p>
    </div>

    <div class="content">
        <?php if ($message): ?>
            <div class="alert alert-success">✓ <?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error">✕ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Database Diagnostic Card -->
        <div class="card" style="border-left: 4px solid <?= $dbStatus ? '#10b981' : '#ef4444' ?>;">
            <h3>Database Status & Connectivity</h3>
            <table>
                <tr>
                    <td style="width:200px;"><strong>Configured Driver:</strong></td>
                    <td><code><?= htmlspecialchars($envData['DB_CONNECTION'] ?? 'Not configured in .env') ?></code></td>
                </tr>
                <?php if (($envData['DB_CONNECTION'] ?? '') === 'mysql'): ?>
                <tr>
                    <td><strong>MySQL Database / User:</strong></td>
                    <td>
                        Database: <code><?= htmlspecialchars($envData['DB_DATABASE'] ?? '') ?></code> | 
                        User: <code><?= htmlspecialchars($envData['DB_USERNAME'] ?? '') ?></code>
                    </td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td><strong>Connection Status:</strong></td>
                    <td>
                        <?php if ($dbStatus): ?>
                            <span class="badge badge-green">Connected</span> <?= htmlspecialchars($dbStatus) ?>
                        <?php else: ?>
                            <span class="badge badge-red">Failed</span>
                            <div style="font-size:12px;color:#b91c1c;margin-top:5px;font-family:monospace;">
                                <?= htmlspecialchars($dbError ?: 'Could not connect. Check DB credentials in hscreations_main/.env') ?>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php if (!empty($tableCounts)): ?>
                <tr>
                    <td><strong>Table Row Counts:</strong></td>
                    <td>
                        <?php foreach ($tableCounts as $tbl => $count): ?>
                            <span style="display:inline-block;margin:3px 6px 3px 0;font-size:12px;">
                                <code><?= $tbl ?>: <?= is_numeric($count) ? "<b>$count</b> rows" : "<span style='color:red;'>$count</span>" ?></code>
                            </span>
                        <?php endforeach; ?>
                    </td>
                </tr>
                <?php endif; ?>
            </table>
        </div>

        <!-- Latest Laravel Error Log -->
        <?php if ($recentLogs): ?>
        <div class="card" style="border-color:#fca5a5;background:#fffaf0;">
            <h3 style="color:#b45309;">Latest Server Error Log (<code>storage/logs/laravel.log</code>)</h3>
            <p style="font-size:12px;color:#78350f;margin-bottom:8px;">Below is the exact error trace generated by Laravel when accessing the site:</p>
            <pre><?= htmlspecialchars($recentLogs) ?></pre>
        </div>
        <?php endif; ?>

        <!-- Detection Card -->
        <div class="card">
            <h3>Directory Detection & Environment</h3>
            <table>
                <tr>
                    <td><strong>Public Web Root:</strong></td>
                    <td><code><?= __DIR__ ?></code></td>
                </tr>
                <tr>
                    <td><strong>Laravel Core Directory:</strong></td>
                    <td>
                        <?php if ($corePath): ?>
                            <span class="badge badge-green">Detected</span> <code><?= $corePath ?></code>
                        <?php else: ?>
                            <span class="badge badge-red">Not Found</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td><strong>Debug Mode (<code>APP_DEBUG</code>):</strong></td>
                    <td>
                        <?php $isDebug = ($envData['APP_DEBUG'] ?? 'false') === 'true'; ?>
                        <span class="badge <?= $isDebug ? 'badge-amber' : 'badge-green' ?>"><?= $isDebug ? 'ENABLED (True)' : 'DISABLED (False)' ?></span>
                        <a href="?key=<?= $securityKey ?>&action=toggle_debug" class="btn btn-secondary" style="padding:4px 10px;font-size:11px;margin-left:10px;">
                            Toggle Debug Mode
                        </a>
                    </td>
                </tr>
                <tr>
                    <td><strong>PHP Version:</strong></td>
                    <td><strong><?= $phpVersion ?></strong> <span class="badge <?= $phpPass ? 'badge-green' : 'badge-red' ?>"><?= $phpPass ? 'PASS' : 'FAIL' ?></span></td>
                </tr>
                <tr>
                    <td><strong>Storage Permissions:</strong></td>
                    <td><span class="badge <?= $storageWritable ? 'badge-green' : 'badge-red' ?>"><?= $storageWritable ? 'Writable (PASS)' : 'Not Writable' ?></span></td>
                </tr>
            </table>
        </div>

        <!-- One-Click Repair Actions -->
        <div class="card">
            <h3>One-Click Repair & Management Actions</h3>
            <div class="actions">
                <a href="?key=<?= $securityKey ?>&action=switch_to_sqlite" onclick="return confirm('Switch database to pre-configured SQLite? This works instantly without MySQL credentials.');" class="btn btn-emerald">
                    ⚡ Instant Fix: Switch to SQLite (Zero Config)
                </a>
                <a href="?key=<?= $securityKey ?>&action=clear_cache" class="btn btn-secondary">
                    Clear All Caches
                </a>
                <a href="?key=<?= $securityKey ?>&action=symlink" class="btn btn-primary">
                    Create Storage Symlink
                </a>
                <a href="/" target="_blank" class="btn btn-secondary">
                    Test Homepage &rarr;
                </a>
                <a href="/admin" target="_blank" class="btn btn-secondary">
                    Test Admin Panel &rarr;
                </a>
            </div>
        </div>

        <!-- Cleanup / Security -->
        <div class="card" style="border-color:#fca5a5;background:#fff5f5;">
            <h3 style="color:#991b1b;">Security Cleanup</h3>
            <p style="font-size:12px;color:#7f1d1d;margin-bottom:12px;">
                Once your website is displaying and operating properly, permanently remove this helper script so nobody else can access it.
            </p>
            <a href="?key=<?= $securityKey ?>&action=delete_self" onclick="return confirm('Permanently delete setup_helper.php?');" class="btn btn-danger">Delete This Helper Script Now</a>
        </div>

    </div>
</div>

</body>
</html>
