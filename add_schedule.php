<?php
header('Content-Type: application/json');
include 'DBConnection.php';

$consultation_id = $_POST['consultation_id'] ?? null;
$date = $_POST['date'] ?? null;
$time = $_POST['time'] ?? ($_POST['session'] ?? null);
$status = $_POST['status'] ?? null;

if (!$consultation_id || !$date || !$time || !$status) {
    echo json_encode([
        "success" => false,
        "message" => "Missing required fields"
    ]);
    exit;
}

$check = mysqli_prepare($conn, 
    "SELECT id FROM schedules WHERE date=? AND time=?"
);

mysqli_stmt_bind_param($check, "ss", $date, $time);
mysqli_stmt_execute($check);
$result = mysqli_stmt_get_result($check);

if (mysqli_num_rows($result) > 0) {
    echo json_encode([
        "success" => false,
        "message" => "This session is already booked for that day"
    ]);
    exit;
}


$stmt = mysqli_prepare($conn, 
    "INSERT INTO schedules (consultation_id, date, time, status) VALUES (?, ?, ?, ?)"
);

mysqli_stmt_bind_param($stmt, "isss", $consultation_id, $date, $time, $status);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "success" => true,
        "message" => "Schedule added successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);
}
?>
