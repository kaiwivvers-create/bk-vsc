<?php
header('Content-Type: application/json');
include 'DBConnection.php';

$consultation_id = $_POST['consultation_id'] ?? null;
$sender_id = $_POST['sender_id'] ?? null;
$message = $_POST['message'] ?? null;
$created_at = $_POST['created_at'] ?? null;

if (!$consultation_id || !$sender_id || !$message) {
    echo json_encode([
        "success" => false,
        "message" => "Missing required fields"
    ]);
    exit;
}

$consultation_id = intval($consultation_id);
$sender_id = intval($sender_id);

if (!empty($created_at)) {
    $stmt = mysqli_prepare($conn,
        "INSERT INTO messages (consultation_id, sender_id, message, created_at) VALUES (?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "iiss", $consultation_id, $sender_id, $message, $created_at);
} else {
    $stmt = mysqli_prepare($conn,
        "INSERT INTO messages (consultation_id, sender_id, message, created_at) VALUES (?, ?, ?, NOW())"
    );
    mysqli_stmt_bind_param($stmt, "iis", $consultation_id, $sender_id, $message);
}

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "success" => true,
        "message" => "Message added successfully",
        "id" => mysqli_insert_id($conn)
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);
}
?>
