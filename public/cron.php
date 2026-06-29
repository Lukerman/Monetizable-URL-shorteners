<?php
// Fallback cron worker for shared hosting
// To run: curl -s http://yourdomain.com/cron.php

require __DIR__ . '/../config/database.php';
$config = require __DIR__ . '/../config/database.php';

try {
    $pdo = new PDO("mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}", $config['user'], $config['password']);

    // 1. Clean up expired links by setting status to expired
    $stmt = $pdo->prepare("UPDATE links SET status = 'expired' WHERE expires_at IS NOT NULL AND expires_at < NOW() AND status = 'active'");
    $stmt->execute();
    $expired_count = $stmt->rowCount();

    // 2. Perform any other background queue processing (e.g., aggregating stats)
    // Here we might aggregate hourly clicks into a summary table to keep the `clicks` table fast.

    echo "Cron completed successfully at " . date('Y-m-d H:i:s') . ". Expired links updated: $expired_count.";

} catch (Exception $e) {
    die("Cron Error: " . $e->getMessage());
}
