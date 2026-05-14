<?php
/*
  Loads ESP32-CAM capture events for dashboard.php.

  Optional GET parameter:
    limit=30
*/

header('Content-Type: application/json');

$dbHost = 'localhost';
$dbUser = 'root';
$dbPassword = '';
$dbName = 'iot_distance_db';

$limit = 30;
if (isset($_GET['limit'])) {
    $requestedLimit = filter_var($_GET['limit'], FILTER_VALIDATE_INT);
    if ($requestedLimit !== false && $requestedLimit > 0 && $requestedLimit <= 200) {
        $limit = $requestedLimit;
    }
}

$connection = new mysqli($dbHost, $dbUser, $dbPassword);

if ($connection->connect_error) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed.',
        'error' => $connection->connect_error
    ]);
    exit;
}

if (!$connection->query('CREATE DATABASE IF NOT EXISTS `' . $connection->real_escape_string($dbName) . '`')) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to create database.',
        'error' => $connection->error
    ]);
    $connection->close();
    exit;
}

if (!$connection->select_db($dbName)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to select database.',
        'error' => $connection->error
    ]);
    $connection->close();
    exit;
}

$createTableSql = "
    CREATE TABLE IF NOT EXISTS camera_events (
        id INT AUTO_INCREMENT PRIMARY KEY,
        distance_cm DECIMAL(10,2) NOT NULL,
        action_taken VARCHAR(60) NOT NULL,
        image_path VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
";

if (!$connection->query($createTableSql)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to create camera_events table.',
        'error' => $connection->error
    ]);
    $connection->close();
    exit;
}

$statement = $connection->prepare(
    'SELECT id, distance_cm, action_taken, image_path, created_at
     FROM camera_events
     ORDER BY created_at DESC, id DESC
     LIMIT ?'
);

if (!$statement) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to prepare database query.',
        'error' => $connection->error
    ]);
    $connection->close();
    exit;
}

$statement->bind_param('i', $limit);

if (!$statement->execute()) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to load capture records.',
        'error' => $statement->error
    ]);
    $statement->close();
    $connection->close();
    exit;
}

$result = $statement->get_result();
$records = [];

while ($row = $result->fetch_assoc()) {
    $records[] = [
        'id' => (int) $row['id'],
        'distance_cm' => (float) $row['distance_cm'],
        'action_taken' => $row['action_taken'],
        'image_path' => $row['image_path'],
        'created_at' => $row['created_at']
    ];
}

echo json_encode([
    'success' => true,
    'count' => count($records),
    'data' => $records
]);

$statement->close();
$connection->close();
?>
