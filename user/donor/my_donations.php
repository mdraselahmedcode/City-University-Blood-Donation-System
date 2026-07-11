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
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'donor') {
    header('Location: ' . BASE_URL . '/user/dashboard.php'); exit;
}

$donorId = $_SESSION['user_id'];

// Fetch donor's blood group for display
$donorInfo = [];
$stmt = $conn->prepare("SELECT d.name, b.name AS blood_group, d.status FROM donors d LEFT JOIN blood_groups b ON d.blood_group_id = b.id WHERE d.id = ?");
$stmt->bind_param("i", $donorId);
$stmt->execute();
$donorInfo = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch all donations for this donor (newest first)
$donations = [];
$stmt = $conn->prepare("SELECT * FROM donations WHERE donor_id = ? ORDER BY donation_date DESC");
$stmt->bind_param("i", $donorId);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $donations[] = $row;
}
$stmt->close();

// Calculate next eligible date (56 days after last donation)
$nextEligible = null;
$lastCompleted = null;
foreach ($donations as $d) {
    if ($d['status'] === 'Completed') {
        $lastCompleted = $d['donation_date'];
        break;
    }
}
if ($lastCompleted) {
    $nextEligible = date('Y-m-d', strtotime($lastCompleted . ' +56 days'));
}
$isEligible = !$nextEligible || $nextEligible <= date('Y-m-d');
?>
<?php require_once BASE_PATH . '/includes/header.php'; ?>
<?php require_once BASE_PATH . '/includes/sidebar.php'; ?>

<head>
    <title>My Donations — City University Blood Donation</title>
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
        .btn-danger {
            background: #e53935;
            color: #fff;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 0.82rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-danger:hover { background: #b71c1c; }

        /* Eligibility banner */
        .eligibility-banner {
            border-radius: 10px;
            padding: 14px 20px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 0.95rem;
            font-weight: 500;
        }
        .eligibility-banner.eligible {
            background: #e8f5e9;
            color: #2e7d32;
            border-left: 5px solid #43a047;
        }
        .eligibility-banner.not-eligible {
            background: #fff3e0;
            color: #e65100;
            border-left: 5px solid #fb8c00;
        }
        .eligibility-banner i { font-size: 1.4rem; }

        /* Stats row */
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
            min-width: 130px;
            text-align: center;
        }
        .stat-card .stat-num {
            font-size: 2rem;
            font-weight: 700;
            color: #c62828;
        }
        .stat-card .stat-label {
            font-size: 0.82rem;
            color: #888;
            margin-top: 4px;
        }

        /* Donations table */
        .donations-container {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            overflow: hidden;
        }
        .donations-container table {
            width: 100%;
            border-collapse: collapse;
        }
        .donations-container thead {
            background: #b71c1c;
            color: #fff;
        }
        .donations-container th {
            padding: 14px 18px;
            text-align: left;
            font-size: 0.88rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .donations-container td {
            padding: 13px 18px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.92rem;
            color: #444;
        }
        .donations-container tr:last-child td { border-bottom: none; }
        .donations-container tr:hover td { background: #fafafa; }
        .status-badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .status-badge.Completed { background: #e8f5e9; color: #2e7d32; }
        .status-badge.Scheduled { background: #e3f2fd; color: #1565c0; }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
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
            padding: 32px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.18);
            animation: modalIn 0.25s ease;
        }
        @keyframes modalIn {
            from { transform: translateY(20px); opacity: 0; }
            to   { transform: translateY(0); opacity: 1; }
        }
        .modal-box h3 { margin: 0 0 22px; color: #b71c1c; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 0.88rem; color: #555; margin-bottom: 6px; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 0.93rem;
            outline: none;
            transition: border 0.2s;
            box-sizing: border-box;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: #c62828;
        }
        .form-row { display: flex; gap: 12px; }
        .form-row .form-group { flex: 1; }
        .modal-actions { display: flex; gap: 10px; margin-top: 20px; justify-content: flex-end; }
        .btn-cancel {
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
        }
    </style>
</head>

<div id="showMessage"></div>

<main class="content">
    <div class="page-header">
        <div>
            <h2>🩸 My Donations</h2>
            <p style="margin:4px 0 0; color:#888; font-size:0.88rem;">Blood group: <strong><?= htmlspecialchars($donorInfo['blood_group'] ?? 'N/A') ?></strong></p>
        </div>
        <button class="btn-primary" onclick="openModal()">+ Log New Donation</button>
    </div>

    <!-- Eligibility Banner -->
    <?php if ($isEligible): ?>
        <div class="eligibility-banner eligible">
            <i class="bi bi-check-circle-fill"></i>
            <div>You are <strong>eligible to donate</strong>! <?= $lastCompleted ? 'Last donation: ' . date('d M Y', strtotime($lastCompleted)) : 'No previous donations recorded.' ?></div>
        </div>
    <?php else: ?>
        <div class="eligibility-banner not-eligible">
            <i class="bi bi-clock-fill"></i>
            <div>You can donate again on <strong><?= date('d M Y', strtotime($nextEligible)) ?></strong> (56 days after last donation).</div>
        </div>
    <?php endif; ?>

    <!-- Stats -->
    <?php
        $total = count($donations);
        $completed = count(array_filter($donations, fn($d) => $d['status'] === 'Completed'));
        $scheduled = count(array_filter($donations, fn($d) => $d['status'] === 'Scheduled'));
    ?>
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-num"><?= $total ?></div>
            <div class="stat-label">Total Logged</div>
        </div>
        <div class="stat-card">
            <div class="stat-num"><?= $completed ?></div>
            <div class="stat-label">Completed</div>
        </div>
        <div class="stat-card">
            <div class="stat-num"><?= $scheduled ?></div>
            <div class="stat-label">Scheduled</div>
        </div>
    </div>

    <!-- Donations Table -->
    <div class="donations-container">
        <?php if (empty($donations)): ?>
            <div class="empty-state">
                <i class="bi bi-droplet"></i>
                <p>No donations logged yet.</p>
                <p style="font-size:0.85rem">Click <strong>"Log New Donation"</strong> to record your first donation!</p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Donation Date</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Notes</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($donations as $d): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= date('d M Y', strtotime($d['donation_date'])) ?></td>
                            <td><?= htmlspecialchars($d['location'] ?? '—') ?></td>
                            <td><span class="status-badge <?= $d['status'] ?>"><?= $d['status'] ?></span></td>
                            <td><?= htmlspecialchars($d['notes'] ?? '—') ?></td>
                            <td>
                                <button class="btn-danger" onclick="deleteDonation(<?= $d['id'] ?>, this)">Delete</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</main>

<!-- Log Donation Modal -->
<div class="modal-overlay" id="donationModal">
    <div class="modal-box">
        <h3>🩸 Log New Donation</h3>
        <form id="addDonationForm">
            <div class="form-row">
                <div class="form-group">
                    <label>Donation Date</label>
                    <input type="date" name="donation_date" id="donationDate" max="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="Completed">Completed</option>
                        <option value="Scheduled">Scheduled</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Location / Hospital</label>
                <input type="text" name="location" placeholder="e.g. City University Health Centre, Dhaka">
            </div>
            <div class="form-group">
                <label>Notes (optional)</label>
                <textarea name="notes" rows="3" placeholder="Any additional notes..."></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn-primary" id="submitDonationBtn">Save Donation</button>
            </div>
        </form>
    </div>
</div>

<?php include BASE_PATH . '/includes/footer.php'; ?>

<script>
// Set today as default date
document.getElementById('donationDate').value = new Date().toISOString().split('T')[0];

function openModal() { document.getElementById('donationModal').classList.add('active'); }
function closeModal() { document.getElementById('donationModal').classList.remove('active'); }

// Close on backdrop click
document.getElementById('donationModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

const showMsg = document.getElementById('showMessage');
function flash(msg, success = true) {
    showMsg.textContent = msg;
    showMsg.style.background = success ? '#e8f5e9' : '#ffebee';
    showMsg.style.color = success ? '#2e7d32' : '#c62828';
    showMsg.style.display = 'block';
    setTimeout(() => { showMsg.style.display = 'none'; }, 3500);
}

// Add donation
document.getElementById('addDonationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('submitDonationBtn');
    btn.disabled = true; btn.textContent = 'Saving...';
    const fd = new FormData(this);
    fetch('<?= BASE_URL ?>/user/php_files/donor/donations/add.php', {
        method: 'POST', body: fd
    })
    .then(r => r.json())
    .then(res => {
        flash(res.message, res.success);
        if (res.success) { closeModal(); setTimeout(() => location.reload(), 1200); }
        btn.disabled = false; btn.textContent = 'Save Donation';
    })
    .catch(() => { flash('An error occurred.', false); btn.disabled = false; btn.textContent = 'Save Donation'; });
});

// Delete donation
function deleteDonation(id, btn) {
    if (!confirm('Remove this donation record?')) return;
    btn.disabled = true;
    const fd = new FormData(); fd.append('id', id);
    fetch('<?= BASE_URL ?>/user/php_files/donor/donations/delete.php', {
        method: 'POST', body: fd
    })
    .then(r => r.json())
    .then(res => {
        flash(res.message, res.success);
        if (res.success) setTimeout(() => location.reload(), 1200);
        else btn.disabled = false;
    })
    .catch(() => { flash('An error occurred.', false); btn.disabled = false; });
}
</script>
