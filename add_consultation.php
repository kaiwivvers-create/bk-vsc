<?php
header('Content-Type: application/json');
include 'DBConnection.php';

$student_id = $_POST['student_id'] ?? null;
$teacher_id = $_POST['teacher_id'] ?? null;
$topic = $_POST['topic'] ?? null;
$description = $_POST['description'] ?? null;
$status = $_POST['status'] ?? null;
$created_at = $_POST['created_at'] ?? null;

if (!$student_id || !$teacher_id || !$topic || !$description || !$status) {
    echo json_encode([
        "success" => false,
        "message" => "Missing required fields"
    ]);
    exit;
}

$student_id = intval($student_id);
$teacher_id = intval($teacher_id);

if (!empty($created_at)) {
    $stmt = mysqli_prepare($conn,
        "INSERT INTO consultations (student_id, teacher_id, topic, description, status, created_at) VALUES (?, ?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "iissss", $student_id, $teacher_id, $topic, $description, $status, $created_at);
} else {
    $stmt = mysqli_prepare($conn,
        "INSERT INTO consultations (student_id, teacher_id, topic, description, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())"
    );
    mysqli_stmt_bind_param($stmt, "iisss", $student_id, $teacher_id, $topic, $description, $status);
}

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "success" => true,
        "message" => "Consultation added successfully",
        "id" => mysqli_insert_id($conn)
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);
}
?>
