<?php
require_once "config/db_connect.php";
session_start();

/* SECURITY */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo "Unauthorized";
    exit;
}

/* GET JSON DATA */
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo "No data received";
    exit;
}

/* UPDATE DATABASE */
foreach ($data as $section => $content) {

    $stmt = $conn->prepare("
        UPDATE PageContent 
        SET content=? 
        WHERE section=? AND page='home'
    ");

    $stmt->bind_param("ss", $content, $section);
    $stmt->execute();
}

echo "success";