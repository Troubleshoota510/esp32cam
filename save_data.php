<?php
/*
  Receives automatic ESP32-CAM capture events.

  Expected multipart/form-data POST fields:
    distance = 25.50
    action   = photo_taken
    photo    = JPEG file
*/

header('Content-Type: application/json');

$dbHost = 'localhost';
$dbUser = 'root';
$dbPassword = '';
$dbName = 'iot_distance_db';

$uploadDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'captures';
$publicUploadBase = 'uploads/captures/';

function respond($statusCode, $payload) {
    http_response_code($statusCode);
    echo json_encode($payload);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, [
        'success' => false,
        'message' => 'Only POST requests are allowed.'
    ]);
}

if (!isset($_POST['distance'])) {
    respond(400, [
        'success' => false,
        'message' => 'Missing distance value.'
    ]);
}

$distance = filter_var($_POST['distance'], FILTER_VALIDATE_FLOAT);
if ($distance === false || $distance < 0) {
    respond(400, [
        'success' => false,
        'message' => 'Invalid distance value.'
    ]);
}

$action = isset($_POST['action']) && trim($_POST['action']) !== ''
    ? trim($_POST['action'])
    : 'photo_taken';

if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    respond(400, [
        'success' => false,
        'message' => 'Missing uploaded photo.'
    ]);
}

$imageInfo = getimagesize($_FILES['photo']['tmp_name']);
if ($imageInfo === false || $imageInfo['mime'] !== 'image/jpeg') {
    respond(400, [
        'success' => false,
        'message' => 'Uploaded file must be a JPEG image.'
    ]);
}

if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true)) {
    respond(500, [
        'success' => false,
        'message' => 'Failed to create upload directory.'
    ]);
}

$fileName = 'capture_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.jpg';
$targetPath = $uploadDirectory . DIRECTORY_SEPARATOR . $fileName;
$publicPath = $publicUploadBase . $fileName;

if (!move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
    respond(500, [
        'success' => false,
        'message' => 'Failed to save uploaded photo.'
    ]);
}

$connection = new mysqli($dbHost, $dbUser, $dbPassword);

if ($connection->connect_error) {
    @unlink($targetPath);
    respond(500, [
        'success' => false,
        'message' => 'Database connection failed.',
        'error' => $connection->connect_error
    ]);
}

if (!$connection->query('CREATE DATABASE IF NOT EXISTS `' . $connection->real_escape_string($dbName) . '`')) {
    @unlink($targetPath);
    $error = $connection->error;
    $connection->close();
    respond(500, [
        'success' => false,
        'message' => 'Failed to create database.',
        'error' => $error
    ]);
}

if (!$connection->select_db($dbName)) {
    @unlink($targetPath);
    $error = $connection->error;
    $connection->close();
    respond(500, [
        'success' => false,
        'message' => 'Failed to select database.',
        'error' => $error
    ]);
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
    @unlink($targetPath);
    $error = $connection->error;
    $connection->close();
    respond(500, [
        'success' => false,
        'message' => 'Failed to create camera_events table.',
        'error' => $error
    ]);
}

$statement = $connection->prepare(
    'INSERT INTO camera_events (distance_cm, action_taken, image_path) VALUES (?, ?, ?)'
);

if (!$statement) {
    @unlink($targetPath);
    $error = $connection->error;
    $connection->close();
    respond(500, [
        'success' => false,
        'message' => 'Failed to prepare database query.',
        'error' => $error
    ]);
}

$statement->bind_param('dss', $distance, $action, $publicPath);

if (!$statement->execute()) {
    @unlink($targetPath);
    $error = $statement->error;
    $statement->close();
    $connection->close();
    respond(500, [
        'success' => false,
        'message' => 'Failed to save capture event.',
        'error' => $error
    ]);
}

respond(201, [
    'success' => true,
    'message' => 'Capture event saved successfully.',
    'id' => $statement->insert_id,
    'distance_cm' => round($distance, 2),
    'action_taken' => $action,
    'image_path' => $publicPath
]);
?>
