<?php
// test_db.php - simple DB connection tester
$config = include __DIR__ . '/config.php';
header('Content-Type: text/plain; charset=utf-8');
try {
    $dsn = "mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4";
    $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    echo "DB connection OK to '{$config['db_name']}'\n";
    // show a quick list of tables
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_NUM);
    if ($tables) {
        echo "Tables:\n";
        foreach ($tables as $t) echo " - " . $t[0] . "\n";
    } else {
        echo "No tables found in database.\n";
    }
} catch (PDOException $e) {
    echo "DB connection failed: " . $e->getMessage() . "\n";
}
