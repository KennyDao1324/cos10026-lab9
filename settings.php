<?php
declare(strict_types=1);

// XAMPP defaults; environment variables allow other local/server settings.
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pwd = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '';
$sql_db = getenv('DB_NAME') ?: 'exhibition_db';
$port = (int) (getenv('DB_PORT') ?: 3306);
$socket = getenv('DB_SOCKET') ?: null;

function connect_database(): mysqli
{
    global $host, $user, $pwd, $sql_db, $port, $socket;
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($host, $user, $pwd, $sql_db, $port, $socket);
    $conn->set_charset('utf8mb4');
    return $conn;
}
