<?php
header('Content-Type: application/json');
include 'DBConnection.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $id = intval($id);
    $stmt = mysqli_prepare($conn, "SELECT * FROM user WHERE id=?");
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
            "message" => "User not found"
        ]);
    }
} else {
    $query = "SELECT * FROM user ORDER BY id DESC";
    $result = mysqli_query($conn, $query);
    $data = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    echo json_encode([
        "success" => true,
        "data" => $data
    ]);
}
?>
