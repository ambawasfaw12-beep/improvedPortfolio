<?php

$env = parse_ini_file(__DIR__ . '/.env');

$serverName = $env['DB_SERVER']; 
$port = $env['DB_PORT'];
$database   = $env['DB_DATABASE'];
$username   = $env['USER'];
$password   = $env['DB_PASSWORD'];

// Include port with a comma only if DB_PORT is set
$server = !empty($port) ? "$serverName,$port" : $serverName;

try {
    $pdo = new PDO(
        "sqlsrv:Server=$server;Database=$database;TrustServerCertificate=true",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die(json_encode([
        "success" => false,
        "message" => "Database connection failed: " . $e->getMessage()
    ]));
}
?>