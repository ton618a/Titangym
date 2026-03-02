<?php
declare(strict_types=1);

$config = require __DIR__ . '/../auth-service/config/config.php';
require __DIR__ . '/../auth-service/src/Database/Conexion.php';

use TitanGym\Auth\Database\Conexion;

try {
    $conn = new Conexion($config['bd']);
    $pdo = $conn->pdo();
    $stmt = $pdo->query('SELECT 1');
    $res = $stmt->fetchColumn();
    echo $res === false ? "NO_RESULT\n" : "OK\n";
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, "ERROR: " . $e->getMessage() . PHP_EOL);
    exit(1);
}

