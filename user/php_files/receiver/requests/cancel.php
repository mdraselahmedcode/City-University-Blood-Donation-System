<?php
session_start();
require_once __DIR__ . '/../../../../config/config.php';
require_once BASE_PATH . '/config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']); exit;
}

$userId = $_SESSION['user_id'];
$requestId = intval($_POST['request_id'] ?? 0);

if ($requestId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid request ID.']); exit;
}

// Make sure this request belongs to the logged-in user and is currently Open
$stmt = $conn->prepare("UPDATE blood_requests SET status = 'Cancelled' WHERE id = ? AND user_id = ? AND status = 'Open'");
$stmt->bind_param("ii", $requestId, $userId);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Blood request cancelled.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Request not found, already processed, or access denied.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to cancel blood request.']);
}
$stmt->close();
$conn->close();
?>
