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
    die(json_encode(["error" => "Database connection failed: " . $conn->connect_error]));
}

// Fetch swim entries
$result = $conn->query("SELECT date, total_time, distance FROM swim_entries ORDER BY date ASC");

$data = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);
$conn->close();
?>
