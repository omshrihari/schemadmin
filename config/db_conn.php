<?php

session_start();

if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
    if (class_exists('Dotenv\Dotenv')) {
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
        $dotenv->load();
    }
} else if (file_exists(__DIR__ . '/../.env')) {
    $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            putenv(trim($name) . '=' . trim($value));
            $_ENV[trim($name)] = trim($value);
            $_SERVER[trim($name)] = trim($value);
        }
    }
}

$hostname = getenv('DB_HOSTNAME') ?: "localhost";
$dbusername = getenv('DB_USERNAME') ?: "root";
$dbpassword = getenv('DB_PASSWORD') ?: "";
$dbname = getenv('DB_NAME') ?: "db_name";

@define('SITE_NAME', getenv('SITE_NAME') ?: 'Site Name');
@define('SITE_URL', getenv('SITE_URL') ?: 'http://localhost/project/');
@define('SITE_EMAIL', getenv('SITE_EMAIL') ?: 'info@domain.com');

$conn = mysqli_connect($hostname, $dbusername, $dbpassword, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

date_default_timezone_set('Asia/Kolkata');
