<?php
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once BASE_PATH . '/config/db.php';

// Auth guards
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: ' . BASE_URL . '/admin/dashboard.php'); exit;
}
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: ' . BASE_URL . '/user/login.php'); exit;
}
// Only for non-donor users (receivers)
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'donor') {
    header('Location: ' . BASE_URL . '/user/dashboard.php'); exit;
}

$userId = $_SESSION['user_id'];

// Fetch user info
$userInfo = [];
$stmt = $conn->prepare("SELECT u.name, u.city_id, c.name AS city FROM users u LEFT JOIN cities c ON u.city_id = c.id WHERE u.id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$userInfo = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch user's blood requests
$myRequests = [];
$stmt = $conn->prepare("
    SELECT br.*, b.name AS blood_group_name, c.name AS city_name
    FROM blood_requests br
    LEFT JOIN blood_groups b ON br.blood_group_id = b.id
    LEFT JOIN cities c ON br.city_id = c.id
    WHERE br.user_id = ?
    ORDER BY br.created_at DESC
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $myRequests[] = $row;
}
$stmt->close();

// Fetch blood groups & cities for the form
$bloodGroups = $conn->query("SELECT id, name FROM blood_groups ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$cities = $conn->query("SELECT id, name FROM cities ORDER BY name")->fetch_all(MYSQLI_ASSOC);
?>
<?php require_once BASE_PATH . '/includes/header.php'; ?>
<?php require_once BASE_PATH . '/includes/sidebar.php'; ?>

<head>
    <title>My Blood Requests — City University Blood Donation</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/user/assets/css/dashboard.css">
    <style>
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .page-header h2 { margin: 0; color: #b71c1c; }
        .btn-primary {
            background: #c62828;
            color: #fff;
            border: none;
            padding: 10px 22px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-primary:hover { background: #9e0000; }

        /* Stats */
        .stats-row {
            display: flex;
            gap: 16px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }
        .stat-card {
            background: #fff;
            border-radius: 10px;
            padding: 18px 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            flex: 1;
            min-width: 120px;
            text-align: center;
        }
        .stat-card .stat-num { font-size: 2rem; font-weight: 700; color: #c62828; }
        .stat-card .stat-label { font-size: 0.82rem; color: #888; margin-top: 4px; }

        /* Table */
        .table-container {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            overflow: auto;
        }
        .table-container table {
            width: 100%;
            border-collapse: collapse;
            min-width: 680px;
        }
        .table-container thead { background: #b71c1c; color: #fff; }
        .table-container th { padding: 14px 16px; text-align: left; font-size: 0.87rem; font-weight: 600; }
        .table-container td { padding: 12px 16px; border-bottom: 1px solid #f0f0f0; font-size: 0.9rem; color: #444; vertical-align: middle; }
        .table-container tr:last-child td { border-bottom: none; }
        .table-container tr:hover td { background: #fafafa; }

        .badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .badge.Open       { background: #e3f2fd; color: #1565c0; }
        .badge.Fulfilled  { background: #e8f5e9; color: #2e7d32; }
        .badge.Cancelled  { background: #fce4ec; color: #880e4f; }
        .badge.Critical   { background: #ffebee; color: #c62828; }
        .badge.Urgent     { background: #fff3e0; color: #e65100; }
        .badge.Normal     { background: #f1f8e9; color: #558b2f; }

        .btn-sm-cancel {
            background: transparent;
            border: 1px solid #e53935;
            color: #e53935;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-sm-cancel:hover { background: #e53935; color: #fff; }

        .empty-state { text-align: center; padding: 60px 20px; color: #bbb; }
        .empty-state i { font-size: 3rem; margin-bottom: 12px; display: block; }

        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }
        .modal-overlay.active { display: flex; }
        .modal-box {
            background: #fff;
            border-radius: 14px;
            padding: 30px;
            width: 100%;
            max-width: 520px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.18);
            animation: modalIn 0.25s ease;
            max-height: 90vh;
            overflow-y: auto;
        }
        @keyframes modalIn {
            from { transform: translateY(20px); opacity: 0; }
            to   { transform: translateY(0); opacity: 1; }
        }
        .modal-box h3 { margin: 0 0 20px; color: #b71c1c; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-size: 0.87rem; color: #555; margin-bottom: 5px; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px 13px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 0.92rem;
            outline: none;
            transition: border 0.2s;
            box-sizing: border-box;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: #c62828;
        }
        .form-row { display: flex; gap: 12px; }
        .form-row .form-group { flex: 1; }
        .modal-actions { display: flex; gap: 10px; margin-top: 18px; justify-content: flex-end; }
        .btn-cancel-modal {
            background: #f5f5f5;
            color: #555;
            border: 1px solid #ddd;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
        }

        #showMessage {
            position: fixed;
            top: 80px;
            left: 50%;
            transform: translateX(-50%);
            padding: 12px 28px;
            border-radius: 8px;
            font-weight: 500;
            z-index: 9999;
            display: none;
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        }
    </style>
</head>

<div id="showMessage"></div>

<main class="content">
    <div class="page-header">
        <div>
            <h2>🩸 My Blood Requests</h2>
            <p style="margin:5px 0 0; color:#888; font-size:0.88rem;">Track your requests and get matched with donors</p>
        </div>
        <button class="btn-primary" onclick="openModal()">+ New Request</button>
    </div>

    <!-- Stats -->
    <?php
        $openCount      = count(array_filter($myRequests, fn($r) => $r['status'] === 'Open'));
        $fulfilledCount = count(array_filter($myRequests, fn($r) => $r['status'] === 'Fulfilled'));
        $cancelledCount = count(array_filter($myRequests, fn($r) => $r['status'] === 'Cancelled'));
    ?>
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-num"><?= count($myRequests) ?></div>
            <div class="stat-label">Total Requests</div>
        </div>
        <div class="stat-card">
            <div class="stat-num"><?= $openCount ?></div>
            <div class="stat-label">Open</div>
        </div>
        <div class="stat-card">
            <div class="stat-num"><?= $fulfilledCount ?></div>
            <div class="stat-label">Fulfilled</div>
        </div>
        <div class="stat-card">
            <div class="stat-num"><?= $cancelledCount ?></div>
            <div class="stat-label">Cancelled</div>
        </div>
    </div>

    <!-- Requests Table -->
    <div class="table-container">
        <?php if (empty($myRequests)): ?>
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <p>You haven't submitted any blood requests yet.</p>
                <p style="font-size:0.85rem">Click <strong>"New Request"</strong> to request blood from donors.</p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Blood Group</th>
                        <th>Hospital</th>
                        <th>City</th>
                        <th>Urgency</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($myRequests as $req): ?>
                        <tr id="req-row-<?= $req['id'] ?>">
                            <td><?= $i++ ?></td>
                            <td><strong><?= htmlspecialchars($req['blood_group_name']) ?></strong></td>
                            <td><?= htmlspecialchars($req['hospital'] ?: '—') ?></td>
                            <td><?= htmlspecialchars($req['city_name'] ?: '—') ?></td>
                            <td><span class="badge <?= $req['urgency'] ?>"><?= $req['urgency'] ?></span></td>
                            <td><span class="badge <?= $req['status'] ?>"><?= $req['status'] ?></span></td>
                            <td><?= date('d M Y', strtotime($req['created_at'])) ?></td>
                            <td>
                                <?php if ($req['status'] === 'Open'): ?>
                                    <button class="btn-sm-cancel" onclick="cancelRequest(<?= $req['id'] ?>, this)">Cancel</button>
                                <?php else: ?>
                                    <span style="color:#bbb; font-size:0.8rem">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</main>

<!-- New Request Modal -->
<div class="modal-overlay" id="requestModal">
    <div class="modal-box">
        <h3>🩸 New Blood Request</h3>
        <form id="addRequestForm">
            <div class="form-row">
                <div class="form-group">
                    <label>Blood Group Needed *</label>
                    <select name="blood_group_id" required>
                        <option value="">Select Blood Group</option>
                        <?php foreach ($bloodGroups as $bg): ?>
                            <option value="<?= $bg['id'] ?>"><?= htmlspecialchars($bg['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Urgency *</label>
                    <select name="urgency" required>
                        <option value="Normal">Normal</option>
                        <option value="Urgent">Urgent</option>
                        <option value="Critical">Critical</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Hospital / Clinic</label>
                <input type="text" name="hospital" placeholder="e.g. City University Medical Centre">
            </div>
            <div class="form-group">
                <label>City *</label>
                <select name="city_id" required>
                    <option value="">Select City</option>
                    <?php foreach ($cities as $city): ?>
                        <option value="<?= $city['id'] ?>" <?= ($city['id'] == ($userInfo['city_id'] ?? '')) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($city['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Contact Name</label>
                    <input type="text" name="contact_name" placeholder="Person to contact">
                </div>
                <div class="form-group">
                    <label>Contact Phone</label>
                    <input type="text" name="contact_phone" placeholder="01XXXXXXXXX">
                </div>
            </div>
            <div class="form-group">
                <label>Additional Notes</label>
                <textarea name="notes" rows="3" placeholder="Any additional information for the donor..."></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel-modal" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn-primary" id="submitRequestBtn">Submit Request</button>
            </div>
        </form>
    </div>
</div>

<?php include BASE_PATH . '/includes/footer.php'; ?>

<script>
function openModal()  { document.getElementById('requestModal').classList.add('active'); }
function closeModal() { document.getElementById('requestModal').classList.remove('active'); }
document.getElementById('requestModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

const showMsg = document.getElementById('showMessage');
function flash(msg, success = true) {
    showMsg.textContent = msg;
    showMsg.style.background = success ? '#e8f5e9' : '#ffebee';
    showMsg.style.color = success ? '#2e7d32' : '#c62828';
    showMsg.style.display = 'block';
    setTimeout(() => { showMsg.style.display = 'none'; }, 4000);
}

// Submit new request
document.getElementById('addRequestForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('submitRequestBtn');
    btn.disabled = true; btn.textContent = 'Submitting...';
    const fd = new FormData(this);
    fetch('<?= BASE_URL ?>/user/php_files/receiver/requests/add.php', {
        method: 'POST', body: fd
    })
    .then(r => r.json())
    .then(res => {
        flash(res.message, res.success);
        if (res.success) { closeModal(); setTimeout(() => location.reload(), 1300); }
        btn.disabled = false; btn.textContent = 'Submit Request';
    })
    .catch(() => { flash('An error occurred.', false); btn.disabled = false; btn.textContent = 'Submit Request'; });
});

// Cancel request
function cancelRequest(id, btn) {
    if (!confirm('Cancel this blood request?')) return;
    btn.disabled = true; btn.textContent = 'Cancelling...';
    const fd = new FormData(); fd.append('request_id', id);
    fetch('<?= BASE_URL ?>/user/php_files/receiver/requests/cancel.php', {
        method: 'POST', body: fd
    })
    .then(r => r.json())
    .then(res => {
        flash(res.message, res.success);
        if (res.success) setTimeout(() => location.reload(), 1300);
        else { btn.disabled = false; btn.textContent = 'Cancel'; }
    })
    .catch(() => { flash('An error occurred.', false); btn.disabled = false; btn.textContent = 'Cancel'; });
}
</script>
