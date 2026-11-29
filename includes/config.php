<?php
$envFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';

if (is_readable($envFile)) {
    $envValues = parse_ini_file($envFile, false, INI_SCANNER_RAW);

    if ($envValues === false) {
        http_response_code(500);
        exit('File .env tidak dapat dibaca.');
    }

    foreach ($envValues as $key => $value) {
        if (getenv($key) === false) {
            putenv($key . '=' . $value);
        }
    }
}

$host = getenv('DB_HOST');
$port = getenv('DB_PORT');
$dbname = getenv('DB_NAME');
$username = getenv('DB_USER');
$password = getenv('DB_PASSWORD');

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal.');
}
