<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once BASE_PATH . '/config/db.php';

// Redirect if user or donor is logged in
if (!empty($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header('Location: ' . BASE_URL . '/user/dashboard.php');
    exit;
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . BASE_URL . '/admin/login.php');
    exit;
}

// Query total donors
$donorCount = 0;
$res = $conn->query("SELECT COUNT(*) AS total FROM donors");
if ($res && $row = $res->fetch_assoc()) {
    $donorCount = (int)$row['total'];
}

// Query total users
$normalUserCount = 0;
$res = $conn->query("SELECT COUNT(*) AS total FROM users");
if ($res && $row = $res->fetch_assoc()) {
    $normalUserCount = (int)$row['total'];
}

// Query total admins
$adminCount = 0;
$res = $conn->query("SELECT COUNT(*) AS total FROM admins");
if ($res && $row = $res->fetch_assoc()) {
    $adminCount = (int)$row['total'];
}

// Query total blood groups
$bloodGroupCount = 0;
$res = $conn->query("SELECT COUNT(*) AS total FROM blood_groups");
if ($res && $row = $res->fetch_assoc()) {
    $bloodGroupCount = (int)$row['total'];
}

// Query total cities
$cityCount = 0;
$res = $conn->query("SELECT COUNT(*) AS total FROM cities");
if ($res && $row = $res->fetch_assoc()) {
    $cityCount = (int)$row['total'];
}

// Query total blood requests
$bloodRequestCount = 0;
$res = $conn->query("SELECT COUNT(*) AS total FROM blood_requests");
if ($res && $row = $res->fetch_assoc()) {
    $bloodRequestCount = (int)$row['total'];
}

// Query open blood requests (for pending count)
$openRequestCount = 0;
$res = $conn->query("SELECT COUNT(*) AS total FROM blood_requests WHERE status = 'Open'");
if ($res && $row = $res->fetch_assoc()) {
    $openRequestCount = (int)$row['total'];
}

// Query active donors count
$activeDonorCount = 0;
$res = $conn->query("SELECT COUNT(*) AS total FROM donors WHERE status = 'Active'");
if ($res && $row = $res->fetch_assoc()) {
    $activeDonorCount = (int)$row['total'];
}

// Query inactive donors count
$inactiveDonorCount = 0;
$res = $conn->query("SELECT COUNT(*) AS total FROM donors WHERE status = 'Inactive'");
if ($res && $row = $res->fetch_assoc()) {
    $inactiveDonorCount = (int)$row['total'];
}
?>

<?php require_once BASE_PATH . '/admin/includes/header_admin.php'; ?>
<?php require_once BASE_PATH . '/admin/includes/sidebar_admin.php'; ?>

<main class="content">
    <h2 style="display: flex; align-items: center; gap: 10px; margin-bottom: 40px; flex-wrap: wrap;">
        Welcome, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?>!

        <?php
        $is_protected = $_SESSION['is_protected'] ?? 0;

        if (!empty($_SESSION['super_admin']) && $_SESSION['super_admin'] == 1):
            if ($is_protected == 1):
        ?>
                <span style="
                    display: inline-flex;
                    align-items: center;
                    background: linear-gradient(90deg, #4caf50 60%, #81c784 100%);
                    color: #fff;
                    font-size: 0.85em;
                    padding: 3px 14px 3px 8px;
                    border-radius: 999px;
                    margin-left: 8px;
                    box-shadow: 0 0 10px 3px rgba(76, 175, 80, 0.7);
                    font-weight: 600;
                    letter-spacing: 0.5px;
                    gap: 6px;
                ">
                    <span style="font-size:1.1em; margin-right:3px;">👑</span> Super Admin
                    <span style="font-size: 0.75em; font-weight: 500; opacity: 0.9; margin-left: 6px;">(Protected)</span>
                </span>
            <?php else: ?>
                <span style="
                    display: inline-flex;
                    align-items: center;
                    background: linear-gradient(90deg, #ff9800 60%, #ffc107 100%);
                    color: #fff;
                    font-size: 0.85em;
                    padding: 3px 14px 3px 8px;
                    border-radius: 999px;
                    margin-left: 8px;
                    box-shadow: 0 2px 8px rgba(255,152,0,0.10);
                    font-weight: 600;
                    letter-spacing: 0.5px;
                    gap: 6px;
                ">
                    <span style="font-size:1.1em; margin-right:3px;">👑</span> Super Admin
                </span>
        <?php
            endif;
        endif;
        ?>
    </h2>

    <!-- Quick Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; padding: 20px; background: linear-gradient(135deg, #1a1a2e, #16213e); border-radius: 12px; color: white;">
        <div style="text-align: center;">
            <div style="font-size: 2.5rem; font-weight: 700; color: #f1948a;"><?= $bloodRequestCount ?></div>
            <div style="opacity: 0.8; font-size: 0.9rem;">Total Blood Requests</div>
        </div>
        <div style="text-align: center;">
            <div style="font-size: 2.5rem; font-weight: 700; color: #ffeb3b;"><?= $openRequestCount ?></div>
            <div style="opacity: 0.8; font-size: 0.9rem;">Open Requests</div>
        </div>
        <div style="text-align: center;">
            <div style="font-size: 2.5rem; font-weight: 700; color: #4caf50;"><?= $activeDonorCount ?></div>
            <div style="opacity: 0.8; font-size: 0.9rem;">Active Donors</div>
        </div>
        <div style="text-align: center;">
            <div style="font-size: 2.5rem; font-weight: 700; color: #ff9800;"><?= $donorCount ?></div>
            <div style="opacity: 0.8; font-size: 0.9rem;">Total Donors</div>
        </div>
    </div>

    <!-- Dashboard Cards -->
    <div class="dashboard-cards">
        <a href="<?= BASE_URL ?>/admin/blood_groups/index.php" class="card">
            <h3>Total Blood Group</h3>
            <p><?= $bloodGroupCount ?></p>
        </a>

        <a href="<?= BASE_URL ?>/admin/cities/index.php" class="card">
            <h3>Total City</h3>
            <p><?= $cityCount ?></p>
        </a>

        <a href="<?= BASE_URL ?>/admin/donors/index.php" class="card">
            <h3>Total Donors</h3>
            <p><?= $donorCount ?></p>
            <small style="color: #888; font-size: 0.75rem;">
                Active: <?= $activeDonorCount ?> | Inactive: <?= $inactiveDonorCount ?>
            </small>
        </a>

        <a href="<?= BASE_URL ?>/admin/users/index.php" class="card">
            <h3>Total Users</h3>
            <p><?= $normalUserCount ?></p>
        </a>

        <?php if (!empty($_SESSION['super_admin']) && $_SESSION['super_admin'] == 1): ?>
            <a href="<?= BASE_URL ?>/admin/admins/index.php" class="card">
                <h3>Admins</h3>
                <p><?= $adminCount ?></p>
            </a>
        <?php endif; ?>

        <a href="<?= BASE_URL ?>/admin/requests/index.php" class="card" style="border-left: 4px solid #f1948a;">
            <h3>Blood Requests</h3>
            <p><?= $bloodRequestCount ?></p>
            <small style="color: #888; font-size: 0.75rem;">
                Open: <?= $openRequestCount ?>
                <?php if ($openRequestCount > 0): ?>
                    <span style="color: #ff9800;">🔔</span>
                <?php endif; ?>
            </small>
        </a>
    </div>

    <!-- Recent Activity Section -->
    <div style="margin-top: 40px; display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <!-- Recent Blood Requests -->
        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
            <h3 style="color: #c0392b; margin-bottom: 15px;">📋 Recent Blood Requests</h3>
            <?php
            $recentRequests = [];
            $res = $conn->query("SELECT br.*, b.name AS blood_group, u.name AS requester_name 
                                 FROM blood_requests br 
                                 LEFT JOIN blood_groups b ON br.blood_group_id = b.id 
                                 LEFT JOIN users u ON br.user_id = u.id 
                                 ORDER BY br.created_at DESC LIMIT 5");
            if ($res && $res->num_rows > 0):
                while ($row = $res->fetch_assoc()):
            ?>
                <div style="padding: 12px; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <strong><?= htmlspecialchars($row['requester_name'] ?? 'Anonymous') ?></strong>
                        <span style="display: inline-block; padding: 2px 10px; border-radius: 12px; font-size: 0.75rem; background: #ffebee; color: #c62828; margin-left: 8px;">
                            <?= htmlspecialchars($row['blood_group']) ?>
                        </span>
                        <br>
                        <small style="color: #999;">
                            <?= htmlspecialchars($row['hospital'] ?? 'No hospital specified') ?>
                            <?php if ($row['status'] === 'Open'): ?>
                                <span style="color: #4caf50;">● Open</span>
                            <?php else: ?>
                                <span style="color: #999;">● <?= $row['status'] ?></span>
                            <?php endif; ?>
                        </small>
                    </div>
                    <div>
                        <span style="font-size: 0.8rem; padding: 3px 12px; border-radius: 12px; 
                            <?php if ($row['urgency'] === 'Critical'): ?>background: #ffebee; color: #c62828;
                            <?php elseif ($row['urgency'] === 'Urgent'): ?>background: #fff3e0; color: #e65100;
                            <?php else: ?>background: #e8f5e9; color: #2e7d32;<?php endif; ?>">
                            <?= $row['urgency'] ?>
                        </span>
                    </div>
                </div>
            <?php 
                endwhile;
            else:
            ?>
                <p style="color: #999; text-align: center; padding: 20px;">No blood requests yet</p>
            <?php endif; ?>
            <div style="margin-top: 15px; text-align: right;">
                <a href="<?= BASE_URL ?>/admin/requests/index.php" style="color: #c0392b; text-decoration: none; font-weight: 600;">View All →</a>
            </div>
        </div>

        <!-- Recent Donors -->
        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
            <h3 style="color: #c0392b; margin-bottom: 15px;">🩸 Recent Donors</h3>
            <?php
            $recentDonors = [];
            $res = $conn->query("SELECT d.*, b.name AS blood_group, c.name AS city 
                                 FROM donors d 
                                 LEFT JOIN blood_groups b ON d.blood_group_id = b.id 
                                 LEFT JOIN cities c ON d.city_id = c.id 
                                 ORDER BY d.created_at DESC LIMIT 5");
            if ($res && $res->num_rows > 0):
                while ($row = $res->fetch_assoc()):
            ?>
                <div style="padding: 12px; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <strong><?= htmlspecialchars($row['name']) ?></strong>
                        <span style="display: inline-block; padding: 2px 10px; border-radius: 12px; font-size: 0.75rem; background: #e8f5e9; color: #2e7d32; margin-left: 8px;">
                            <?= htmlspecialchars($row['blood_group'] ?? 'N/A') ?>
                        </span>
                        <br>
                        <small style="color: #999;">
                            <?= htmlspecialchars($row['city'] ?? 'No city') ?>
                            <?php if ($row['status'] === 'Active'): ?>
                                <span style="color: #4caf50;">● Active</span>
                            <?php else: ?>
                                <span style="color: #f44336;">● Inactive</span>
                            <?php endif; ?>
                        </small>
                    </div>
                    <div style="font-size: 0.75rem; color: #999;">
                        <?= date('M d, Y', strtotime($row['created_at'])) ?>
                    </div>
                </div>
            <?php 
                endwhile;
            else:
            ?>
                <p style="color: #999; text-align: center; padding: 20px;">No donors registered yet</p>
            <?php endif; ?>
            <div style="margin-top: 15px; text-align: right;">
                <a href="<?= BASE_URL ?>/admin/donors/index.php" style="color: #c0392b; text-decoration: none; font-weight: 600;">View All →</a>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div style="margin-top: 30px; padding: 20px; background: white; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <h3 style="color: #c0392b; margin-bottom: 15px;">⚡ Quick Actions</h3>
        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
            <a href="<?= BASE_URL ?>/admin/donors/add_donor.php" style="padding: 10px 20px; background: #c0392b; color: white; text-decoration: none; border-radius: 8px; transition: background 0.3s;">
                ➕ Add Donor
            </a>
            <a href="<?= BASE_URL ?>/admin/blood_groups/index.php" style="padding: 10px 20px; background: #2c3e50; color: white; text-decoration: none; border-radius: 8px; transition: background 0.3s;">
                ➕ Add Blood Group
            </a>
            <a href="<?= BASE_URL ?>/admin/cities/index.php" style="padding: 10px 20px; background: #2c3e50; color: white; text-decoration: none; border-radius: 8px; transition: background 0.3s;">
                ➕ Add City
            </a>
            <?php if (!empty($_SESSION['super_admin']) && $_SESSION['super_admin'] == 1): ?>
                <a href="<?= BASE_URL ?>/admin/admins/add_admin.php" style="padding: 10px 20px; background: #ff9800; color: white; text-decoration: none; border-radius: 8px; transition: background 0.3s;">
                    ➕ Add Admin
                </a>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require_once BASE_PATH . '/admin/includes/footer_admin.php'; ?>