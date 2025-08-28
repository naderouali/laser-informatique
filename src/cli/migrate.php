<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use App\Database\Connection;

// Ensure database exists using provided credentials (laser_user by default)
try {
    $host = getenv('DB_HOST') ?: 'localhost';
    $port = (int)(getenv('DB_PORT') ?: '3307');
    $dbName = getenv('DB_DATABASE') ?: 'order_api';
    $user = getenv('DB_USERNAME') ?: 'laser_user';
    $pass = getenv('DB_PASSWORD') ?: 'laser_pass';

    // Connect without specifying dbname to allow CREATE DATABASE if needed
    $dsnNoDb = sprintf('mysql:host=%s;port=%d;charset=utf8mb4', $host, $port);
    $pdoAdmin = new PDO($dsnNoDb, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $pdoAdmin->exec(sprintf('CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci', $dbName));
} catch (Throwable $e) {
    // ignore create errors; continue to migration which will fail verbosely if truly blocked
}

$pdo = Connection::get();
$sqlFile = __DIR__ . '/../scripts/migrate.sql';
if (!file_exists($sqlFile)) {
    fwrite(STDERR, "migrate.sql not found\n");
    exit(1);
}
$sql = file_get_contents($sqlFile) ?: '';
$pdo->exec($sql);
fwrite(STDOUT, "Migrations applied.\n");


