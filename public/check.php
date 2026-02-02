<?php
// check.php

// Ambil data PHP
$phpVersion = phpversion();
$memoryLimit = ini_get("memory_limit");
$executionTime = ini_get("max_execution_time");
$serverSoftware = $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown';
$framework = 'Plain PHP';

// Deteksi framework sederhana
if (file_exists(__DIR__ . '/artisan')) {
    $framework = 'Laravel';
} elseif (file_exists(__DIR__ . '/system/core/CodeIgniter.php')) {
    $framework = 'CodeIgniter';
}

// Ambil info OS & hostname
$os = PHP_OS;
$host = gethostname();

// Fungsi untuk warna status
function statusBadge($condition, $okText = "OK", $badText = "Check") {
    if ($condition) {
        return "<span style='color:white; background:green; padding:2px 6px; border-radius:4px;'>$okText</span>";
    } else {
        return "<span style='color:white; background:red; padding:2px 6px; border-radius:4px;'>$badText</span>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Server Health Check</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f5f5f5; color:#333; padding:20px; }
        h1 { color:#444; }
        table { width:60%; border-collapse: collapse; margin:20px auto; background:#fff; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
        th, td { padding:12px 15px; border:1px solid #ddd; text-align:left; }
        th { background:#007bff; color:white; }
        tr:nth-child(even) { background:#f9f9f9; }
        .center { text-align:center; }
    </style>
</head>
<body>
    <h1 class="center">⚡ Server Health Check</h1>
    <table>
        <tr>
            <th>Parameter</th>
            <th>Value</th>
            <th>Status</th>
        </tr>
        <tr>
            <td>PHP Version</td>
            <td><?= $phpVersion ?></td>
            <td><?= statusBadge(version_compare($phpVersion, "8.0", ">=")) ?></td>
        </tr>
        <tr>
            <td>Memory Limit</td>
            <td><?= $memoryLimit ?></td>
            <td><?= statusBadge((int)$memoryLimit >= 256) ?></td>
        </tr>
        <tr>
            <td>Max Execution Time</td>
            <td><?= $executionTime ?> sec</td>
            <td><?= statusBadge($executionTime >= 30) ?></td>
        </tr>
        <tr>
            <td>Web Server</td>
            <td><?= $serverSoftware ?></td>
            <td><?= statusBadge(stripos($serverSoftware, 'nginx') !== false || stripos($serverSoftware, 'apache') !== false) ?></td>
        </tr>
        <tr>
            <td>Framework</td>
            <td><?= $framework ?></td>
            <td><?= statusBadge($framework !== "Plain PHP") ?></td>
        </tr>
        <tr>
            <td>Operating System</td>
            <td><?= $os ?></td>
            <td><?= statusBadge(true) ?></td>
        </tr>
        <tr>
            <td>Hostname</td>
            <td><?= $host ?></td>
            <td><?= statusBadge(true) ?></td>
        </tr>
    </table>
    <p class="center">💡 Tips: Pastikan PHP ≥ 8.0, Memory ≥ 256M, Execution Time ≥ 30s, gunakan web server modern (Nginx/Apache).</p>
</body>
</html>
