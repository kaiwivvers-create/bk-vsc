<?php
header('Content-Type: application/json');
include 'DBConnection.php';

$id = $_POST['id'] ?? null;
$student_id = $_POST['student_id'] ?? null;
$teacher_id = $_POST['teacher_id'] ?? null;
$topic = $_POST['topic'] ?? null;
$description = $_POST['description'] ?? null;
$status = $_POST['status'] ?? null;

if (!$id || !$student_id || !$teacher_id || !$topic || !$description || !$status) {
    echo json_encode([
        "success" => false,
        "message" => "Missing required fields"
    ]);
    exit;
}

$id = intval($id);
$student_id = intval($student_id);
$teacher_id = intval($teacher_id);

$stmt = mysqli_prepare($conn,
    "UPDATE consultations SET student_id=?, teacher_id=?, topic=?, description=?, status=? WHERE id=?"
);
mysqli_stmt_bind_param($stmt, "iisssi", $student_id, $teacher_id, $topic, $description, $status, $id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "success" => true,
        "message" => "Consultation updated successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);
}
?>
