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

// Use parameterized prepared statement to prevent SQL injection
$stmt = $conn->prepare("SELECT id, username, role FROM users WHERE username = ?");
if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Query preparation failed'
    ]);
    $conn->close();
    exit;
}

$stmt->bind_param("s", $username);
if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Query execution failed'
    ]);
    $stmt->close();
    $conn->close();
    exit;
}

$result = $stmt->get_result();
if (!$result) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Failed to retrieve query results'
    ]);
    $stmt->close();
    $conn->close();
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    'data' => $data
]);

$stmt->close();
$conn->close();
