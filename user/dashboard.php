<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once BASE_PATH . '/config/db.php';

// Redirect if admin is logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

// Redirect if not logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: ' . BASE_URL . '/user/login.php');
    exit;
}



// Get session variables
$userId = $_SESSION['user_id'];
$userType = $_SESSION['user_type'] ?? 'user';
$name = $_SESSION['user_name'] ?? 'User';

// Initialize counts
$donationCount = 0;
$incomingRequestCount = 0;
$requestCount = 0;

if ($userType === 'donor') {
    // 1. Count donor's logged donations
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM donations WHERE donor_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    if ($res = $stmt->get_result()->fetch_assoc()) {
        $donationCount = $res['total'];
    }
    $stmt->close();

    // 2. Get donor's blood group
    $stmt = $conn->prepare("SELECT blood_group_id FROM donors WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $donorBg = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($donorBg) {
        // 3. Count open requests matching donor's blood group
        $bgId = $donorBg['blood_group_id'];
        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM blood_requests WHERE blood_group_id = ? AND status = 'Open'");
        $stmt->bind_param("i", $bgId);
        $stmt->execute();
        if ($res = $stmt->get_result()->fetch_assoc()) {
            $incomingRequestCount = $res['total'];
        }
        $stmt->close();
    }
} else {
    // Count user's blood requests
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM blood_requests WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    if ($res = $stmt->get_result()->fetch_assoc()) {
        $requestCount = $res['total'];
    }
    $stmt->close();
}
?>

<?php include BASE_PATH . '/includes/header.php'; ?>
<?php include BASE_PATH . '/includes/sidebar.php'; ?>

<head>
  <link rel="stylesheet" href="<?= BASE_URL . '/user/assets/css/dashboard.css' ?>">
</head>

<main class="content" >
    <h2>Welcome, <?= htmlspecialchars($name) ?>!</h2>

    <div class="dashboard-cards">
        <?php if ($userType === 'donor'): ?>
            <a href="<?= BASE_URL . '/user/donor/my_donations.php' ?>" class="card">
                <h3>My Donations</h3>
                <p><?= $donationCount ?></p>
            </a>

            <a href="<?= BASE_URL . '/user/donor/incoming_requests.php' ?>" class="card">
                <h3>Incoming Requests</h3>
                <p><?= $incomingRequestCount ?></p>
            </a>

            <a href="<?= BASE_URL . '/user/donor/profile.php' ?>" class="card">
                <h3>Profile</h3>
                <p>View / Update</p>
            </a>
        <?php elseif ($userType === 'user'): ?>
            <a href="<?= BASE_URL . '/user/receiver/my_requests.php' ?>" class="card">
                <h3>My Blood Requests</h3>
                <p><?= $requestCount ?></p>
            </a>

            <a href="<?= BASE_URL . '/user/receiver/find_donor.php' ?>" class="card">
                <h3>Find Donor</h3>
                <p>Search Nearby</p>
            </a>
            <a href="<?= BASE_URL . '/user/receiver/profile.php' ?>" class="card">
                <h3>Profile</h3>
                <p>View / Update</p>
            </a>
        <?php endif; ?>
    </div>
</main>

<?php include BASE_PATH . '/includes/footer.php'; ?>