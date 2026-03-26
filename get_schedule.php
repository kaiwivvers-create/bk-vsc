<?php
header('Content-Type: application/json');
include 'DBConnection.php';

$sessions = [
    "S1" => "Session 1 (7.30-8.50)",
    "S2" => "Session 2 (8.50-10.10)",
    "R1" => "Resting Session 1 (10.10-10.40)",
    "S3" => "Session 3 (10.40-12.00)",
    "R2" => "Resting Session 2 (12.00-12.30)",
    "S4" => "Session 4 (12.30-13.50)",
    "S5" => "Session 5 (13.50-15.10)"
];

$id = $_GET['id'] ?? null;

if ($id) {
    $id = intval($id);
    $stmt = mysqli_prepare($conn, "SELECT * FROM schedules WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        $row['session_text'] = $sessions[$row['time']] ?? "Unknown";
        echo json_encode([
            "success" => true,
            "data" => $row
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Schedule not found"
        ]);
    }
    exit;
}

$query = "SELECT * FROM schedules ORDER BY date, time";
$result = mysqli_query($conn, $query);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {

    // add readable session
    $row['session_text'] = $sessions[$row['time']] ?? "Unknown";

    $data[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $data
]);
?>
