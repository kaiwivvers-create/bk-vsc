<?php
header('Content-Type: application/json');
include 'DBConnection.php';

$routes = [
    "users" => [
        "add_user.php",
        "get_user.php",
        "update_user.php",
        "delete_user.php"
    ],
    "schedules" => [
        "add_schedule.php",
        "get_schedule.php",
        "show_schedule.php"
    ],
    "consultations" => [
        "add_consultation.php",
        "get_consultation.php",
        "update_consultation.php",
        "delete_consultation.php"
    ],
    "messages" => [
        "add_message.php",
        "get_message.php",
        "update_message.php",
        "delete_message.php"
    ]
];

echo json_encode([
    "success" => true,
    "message" => "BK VSC API is running",
    "routes" => $routes
]);
?>
