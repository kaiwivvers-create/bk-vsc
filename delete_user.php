<?php
header('Content-Type: application/json');
include 'DBConnection.php';

// get id
$id = $_GET['id'] ?? null;

// validation
if (!$id) {
    echo json_encode([
        "success" => false,
        "message" => "ID is required"
    ]);
    exit;
}

$id = intval($id);

// delete query
$stmt = mysqli_prepare($conn, "DELETE FROM user WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "success" => true,
        "message" => "User deleted successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);
}
?>