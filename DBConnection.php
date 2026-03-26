<?php
header('Content-Type: application/json');

$host = "localhost";
$user = "root";
$pass = ""; 
$db   = "bk";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed",
        "error" => mysqli_connect_error()
    ]);
    exit;
}
?>
