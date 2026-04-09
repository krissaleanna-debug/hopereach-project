<?php
require_once "config/db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect and sanitize form data
    $program_id = intval($_POST['program_id']);
    $full_name  = trim($_POST['full_name']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);

    // Basic validation
    if (empty($program_id) || empty($full_name) || empty($email) || empty($phone)) {
        die("Error: All fields are required.");
    }

    // Insert volunteer into database
    $stmt = $conn->prepare("INSERT INTO Volunteers (program_id, full_name, email, phone) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $program_id, $full_name, $email, $phone);

    if ($stmt->execute()) {
        // Redirect after successful submission
        header("Location: volunteer.php?success=1");
        exit();
    } else {
        echo "Database error: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>