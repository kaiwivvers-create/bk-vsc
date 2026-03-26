<?php
header('Content-Type: application/json');
include 'DBConnection.php';

$id = $_GET['id'] ?? null;
$consultation_id = $_GET['consultation_id'] ?? null;

if ($id) {
    $id = intval($id);
    $stmt = mysqli_prepare($conn, "SELECT * FROM messages WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);

    if ($data) {
        echo json_encode([
            "success" => true,
            "data" => $data
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Message not found"
        ]);
    }
    exit;
}

if ($consultation_id) {
    $consultation_id = intval($consultation_id);
    $stmt = mysqli_prepare($conn, "SELECT * FROM messages WHERE consultation_id=? ORDER BY created_at ASC");
    mysqli_stmt_bind_param($stmt, "i", $consultation_id);
    mysqli_stmt_execute($stmt);
} else {
    $stmt = mysqli_prepare($conn, "SELECT * FROM messages ORDER BY created_at DESC");
    mysqli_stmt_execute($stmt);
}

$result = mysqli_stmt_get_result($stmt);
$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $data
]);
?>
