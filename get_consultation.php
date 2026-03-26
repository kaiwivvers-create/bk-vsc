<?php
header('Content-Type: application/json');
include 'DBConnection.php';

$id = $_GET['id'] ?? null;
$student_id = $_GET['student_id'] ?? null;
$teacher_id = $_GET['teacher_id'] ?? null;

if ($id) {
    $id = intval($id);
    $stmt = mysqli_prepare($conn, "SELECT * FROM consultations WHERE id=?");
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
            "message" => "Consultation not found"
        ]);
    }
    exit;
}

$has_student = !empty($student_id);
$has_teacher = !empty($teacher_id);

if ($has_student && $has_teacher) {
    $student_id = intval($student_id);
    $teacher_id = intval($teacher_id);
    $stmt = mysqli_prepare($conn, "SELECT * FROM consultations WHERE student_id=? AND teacher_id=? ORDER BY created_at DESC");
    mysqli_stmt_bind_param($stmt, "ii", $student_id, $teacher_id);
    mysqli_stmt_execute($stmt);
} elseif ($has_student) {
    $student_id = intval($student_id);
    $stmt = mysqli_prepare($conn, "SELECT * FROM consultations WHERE student_id=? ORDER BY created_at DESC");
    mysqli_stmt_bind_param($stmt, "i", $student_id);
    mysqli_stmt_execute($stmt);
} elseif ($has_teacher) {
    $teacher_id = intval($teacher_id);
    $stmt = mysqli_prepare($conn, "SELECT * FROM consultations WHERE teacher_id=? ORDER BY created_at DESC");
    mysqli_stmt_bind_param($stmt, "i", $teacher_id);
    mysqli_stmt_execute($stmt);
} else {
    $stmt = mysqli_prepare($conn, "SELECT * FROM consultations ORDER BY created_at DESC");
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
