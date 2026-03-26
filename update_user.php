<?php
header('Content-Type: application/json');
include 'DBConnection.php';

$id   = $_POST['id'] ?? null;
$name = $_POST['name'] ?? null;
$role = $_POST['role'] ?? null;
$password = $_POST['password'] ?? null;

if (!$id || !$name || !$role) {
    echo json_encode([
        "success" => false,
        "message" => "Missing required fields"
    ]);
    exit;
}

$id = intval($id);

// if password is filled → update it
if (!empty($password)) {
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($conn,
        "UPDATE user SET name=?, password=?, role=? WHERE id=?"
    );
    mysqli_stmt_bind_param($stmt, "sssi", $name, $hashed, $role, $id);

} else {
    // if password empty → keep old password
    $stmt = mysqli_prepare($conn,
        "UPDATE user SET name=?, role=? WHERE id=?"
    );
    mysqli_stmt_bind_param($stmt, "ssi", $name, $role, $id);
}

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "success" => true,
        "message" => "User updated successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);
}
?>