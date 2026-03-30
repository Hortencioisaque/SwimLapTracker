<?php
header('Content-Type: application/json');

// Database credentials
$host = "db5018934956.hosting-data.io";
$user = "dbu4268680";
$pass = "07464113116";
$db = "dbs14924454";

// Connect to database
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die(json_encode(["success" => false, "error" => "Database connection failed."]));
}

// Get POST data
$date = $_POST['date'] ?? '';
$total_time = $_POST['total_time'] ?? '';
$distance = $_POST['distance'] ?? '';

if (!$date || !$total_time || !$distance) {
    echo json_encode(["success" => false, "error" => "Missing fields"]);
    exit;
}

// Prepare and insert
$stmt = $conn->prepare("INSERT INTO swim_entries (date, total_time, distance) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $date, $total_time, $distance);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
