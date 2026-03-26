<?php
header('Content-Type: application/json');
include 'DBConnection.php';

$id = $_POST['id'] ?? null;
$consultation_id = $_POST['consultation_id'] ?? null;
$sender_id = $_POST['sender_id'] ?? null;
$message = $_POST['message'] ?? null;

if (!$id || !$consultation_id || !$sender_id || !$message) {
    echo json_encode([
        "success" => false,
        "message" => "Missing required fields"
    ]);
    exit;
}

$id = intval($id);
$consultation_id = intval($consultation_id);
$sender_id = intval($sender_id);

$stmt = mysqli_prepare($conn,
    "UPDATE messages SET consultation_id=?, sender_id=?, message=? WHERE id=?"
);
mysqli_stmt_bind_param($stmt, "iisi", $consultation_id, $sender_id, $message, $id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "success" => true,
        "message" => "Message updated successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);
}
?>
