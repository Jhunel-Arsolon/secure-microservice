<?php
header('Content-Type: application/json');

mysqli_report(MYSQLI_REPORT_OFF);

$conn = @new mysqli('db', 'root', 'rootpassword123', 'appsec_lab');
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Database connection failed',
        'details' => $conn->connect_error
    ]);
    exit;
}

$username = $_GET['username'] ?? '';
if ($username === '') {
    http_response_code(400);
    echo json_encode([
        'error' => 'Missing or empty username parameter'
    ]);
    $conn->close();
    exit;
}

// Intentionally vulnerable to SQL injection for AppSec training lab
$query = "SELECT id, username, role FROM users WHERE username = '$username'";
$result = $conn->query($query);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Query execution failed',
        'executed_query' => $query,
        'details' => $conn->error
    ]);
    $conn->close();
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    'executed_query' => $query,
    'data' => $data
]);

$conn->close();
