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
$id = $_POST['id'] ?? '';
if (!$id) {
    echo json_encode(["success" => false, "error" => "Missing entry ID"]);
    exit;
}

// Prepare and delete
$stmt = $conn->prepare("DELETE FROM swim_entries WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
