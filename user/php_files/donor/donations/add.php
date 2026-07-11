<?php
session_start();
require_once __DIR__ . '/../../../../config/config.php';
require_once BASE_PATH . '/config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']); exit;
}
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'donor') {
    echo json_encode(['success' => false, 'message' => 'Only donors can log donations.']); exit;
}

$donorId = $_SESSION['user_id'];
$donationDate = trim($_POST['donation_date'] ?? '');
$location     = trim($_POST['location'] ?? '');
$notes        = trim($_POST['notes'] ?? '');
$status       = in_array($_POST['status'] ?? '', ['Completed', 'Scheduled']) ? $_POST['status'] : 'Completed';

if (empty($donationDate)) {
    echo json_encode(['success' => false, 'message' => 'Donation date is required.']); exit;
}
// Validate date is not in the future for Completed
if ($status === 'Completed' && $donationDate > date('Y-m-d')) {
    echo json_encode(['success' => false, 'message' => 'Completed donation date cannot be in the future.']); exit;
}

$stmt = $conn->prepare("INSERT INTO donations (donor_id, donation_date, location, notes, status) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("issss", $donorId, $donationDate, $location, $notes, $status);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Donation logged successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to save donation. Please try again.']);
}
$stmt->close();
$conn->close();
?>
