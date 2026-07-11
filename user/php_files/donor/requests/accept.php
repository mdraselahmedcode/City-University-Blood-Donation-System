<?php
session_start();
require_once __DIR__ . '/../../../../config/config.php';
require_once BASE_PATH . '/config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']); exit;
}
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'donor') {
    echo json_encode(['success' => false, 'message' => 'Only registered donors can accept donation requests.']); exit;
}

$donorId = $_SESSION['user_id'];
$requestId = intval($_POST['request_id'] ?? 0);

if ($requestId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid request ID.']); exit;
}

// 1. Verify if the request exists, is open, and matches the donor's blood group
$donorStmt = $conn->prepare("SELECT blood_group_id, name FROM donors WHERE id = ?");
$donorStmt->bind_param("i", $donorId);
$donorStmt->execute();
$donor = $donorStmt->get_result()->fetch_assoc();
$donorStmt->close();

if (!$donor) {
    echo json_encode(['success' => false, 'message' => 'Donor profile not found.']); exit;
}

$reqStmt = $conn->prepare("SELECT blood_group_id, status FROM blood_requests WHERE id = ?");
$reqStmt->bind_param("i", $requestId);
$reqStmt->execute();
$request = $reqStmt->get_result()->fetch_assoc();
$reqStmt->close();

if (!$request) {
    echo json_encode(['success' => false, 'message' => 'Request not found.']); exit;
}

if ($request['status'] !== 'Open') {
    echo json_encode(['success' => false, 'message' => 'This request is no longer open (already fulfilled or cancelled).']); exit;
}

if ($request['blood_group_id'] != $donor['blood_group_id']) {
    echo json_encode(['success' => false, 'message' => 'Your blood group does not match this request.']); exit;
}

// Begin transaction
$conn->begin_transaction();

try {
    // 2. Mark the request as Fulfilled
    $updateStmt = $conn->prepare("UPDATE blood_requests SET status = 'Fulfilled' WHERE id = ?");
    $updateStmt->bind_param("i", $requestId);
    $updateStmt->execute();
    $updateStmt->close();

    // 3. Log a Completed donation for the donor at the request hospital/city
    // Get hospital from the request
    $reqDetailStmt = $conn->prepare("
        SELECT br.hospital, c.name AS city_name 
        FROM blood_requests br 
        LEFT JOIN cities c ON br.city_id = c.id 
        WHERE br.id = ?
    ");
    $reqDetailStmt->bind_param("i", $requestId);
    $reqDetailStmt->execute();
    $reqDetail = $reqDetailStmt->get_result()->fetch_assoc();
    $reqDetailStmt->close();

    $location = trim(($reqDetail['hospital'] ?? '') . ', ' . ($reqDetail['city_name'] ?? ''));
    $location = rtrim($location, ', ');
    if (empty($location)) {
        $location = 'City University Blood Donation Match';
    }

    $today = date('Y-m-d');
    $notes = 'Fulfilled blood request #' . $requestId;

    $donationStmt = $conn->prepare("INSERT INTO donations (donor_id, donation_date, location, notes, status) VALUES (?, ?, ?, ?, 'Completed')");
    $donationStmt->bind_param("isss", $donorId, $today, $location, $notes);
    $donationStmt->execute();
    $donationStmt->close();

    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Thank you! You have accepted this request, and a completed donation has been logged in your history.']);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Failed to process accepting request.']);
}

$conn->close();
?>
