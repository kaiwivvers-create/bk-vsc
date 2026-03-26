<?php
header('Content-Type: application/json');
include 'DBConnection.php';

// get data from POST (Android / API)
$name     = $_POST['name'] ?? null;
$password = $_POST['password'] ?? null;
$role     = $_POST['role'] ?? null;

// validation
if (!$name || !$password || !$role) {
    echo json_encode([
        "success" => false,
        "message" => "Missing required fields"
    ]);
    exit;
}

// hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// insert
$stmt = mysqli_prepare($conn, 
    "INSERT INTO user (name, password, role) VALUES (?, ?, ?)"
);

mysqli_stmt_bind_param($stmt, "sss", $name, $hashed_password, $role);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "success" => true,
        "message" => "User added successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);
}
?>