<?php
session_start();
require_once __DIR__ . '/../../../../config/config.php';
require_once BASE_PATH . '/config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']); exit;
}
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'donor') {
    echo json_encode(['success' => false, 'message' => 'Only normal users/receivers can request blood.']); exit;
}

$userId = $_SESSION['user_id'];
$bloodGroupId = intval($_POST['blood_group_id'] ?? 0);
$cityId       = intval($_POST['city_id'] ?? 0);
$urgency      = in_array($_POST['urgency'] ?? '', ['Normal', 'Urgent', 'Critical']) ? $_POST['urgency'] : 'Normal';
$hospital     = trim($_POST['hospital'] ?? '');
$contactName  = trim($_POST['contact_name'] ?? '');
$contactPhone = trim($_POST['contact_phone'] ?? '');
$notes        = trim($_POST['notes'] ?? '');

if ($bloodGroupId <= 0 || $cityId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Please select blood group and city.']); exit;
}

$stmt = $conn->prepare("INSERT INTO blood_requests (user_id, blood_group_id, city_id, hospital, contact_name, contact_phone, urgency, notes, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Open')");
$stmt->bind_param("iiisssss", $userId, $bloodGroupId, $cityId, $hospital, $contactName, $contactPhone, $urgency, $notes);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Blood request submitted successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to submit blood request.']);
}
$stmt->close();
$conn->close();
?>
