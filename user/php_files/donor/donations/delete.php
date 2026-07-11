<?php
session_start();
require_once __DIR__ . '/../../../../config/config.php';
require_once BASE_PATH . '/config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']); exit;
}
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'donor') {
    echo json_encode(['success' => false, 'message' => 'Only donors can delete their donation records.']); exit;
}

$donorId = $_SESSION['user_id'];
$donationId = intval($_POST['id'] ?? 0);

if ($donationId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid donation ID.']); exit;
}

// Make sure this donation belongs to the logged-in donor
$stmt = $conn->prepare("DELETE FROM donations WHERE id = ? AND donor_id = ?");
$stmt->bind_param("ii", $donationId, $donorId);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Donation record deleted.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Donation record not found or access denied.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to delete donation record.']);
}
$stmt->close();
$conn->close();
?>
