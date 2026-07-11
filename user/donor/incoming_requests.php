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

// Fetch donor's blood group and city
$donorInfo = [];
$stmt = $conn->prepare("SELECT d.blood_group_id, d.city_id, b.name AS blood_group, c.name AS city FROM donors d LEFT JOIN blood_groups b ON d.blood_group_id = b.id LEFT JOIN cities c ON d.city_id = c.id WHERE d.id = ?");
$stmt->bind_param("i", $donorId);
$stmt->execute();
$donorInfo = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch open blood requests matching donor's blood group
// Show all open requests for same blood group (not just same city, so donor sees all opportunities)
$requests = [];
$stmt = $conn->prepare("
    SELECT br.*, 
           b.name AS blood_group_name, 
           c.name AS city_name,
           u.name AS requester_name,
           u.department,
           u.student_id
    FROM blood_requests br
    LEFT JOIN blood_groups b ON br.blood_group_id = b.id
    LEFT JOIN cities c ON br.city_id = c.id
    LEFT JOIN users u ON br.user_id = u.id
    WHERE br.blood_group_id = ? AND br.status = 'Open'
    ORDER BY 
        CASE br.urgency WHEN 'Critical' THEN 1 WHEN 'Urgent' THEN 2 ELSE 3 END ASC,
        br.created_at DESC
");
    $bloodGroupId = $donorInfo['blood_group_id'] ?? 0;
    $stmt->bind_param("i", $bloodGroupId);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $requests[] = $row;
}
$stmt->close();
?>
<?php require_once BASE_PATH . '/includes/header.php'; ?>
<?php require_once BASE_PATH . '/includes/sidebar.php'; ?>

<head>
    <title>Incoming Requests — City University Blood Donation</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/user/assets/css/dashboard.css">
    <style>
        .page-header { margin-bottom: 28px; }
        .page-header h2 { margin: 0; color: #b71c1c; }
        .page-header p { margin: 5px 0 0; color: #888; font-size: 0.9rem; }

        .filter-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }
        .filter-bar select {
            padding: 9px 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 0.9rem;
            cursor: pointer;
        }

        .requests-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 20px;
        }

        .request-card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .request-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }

        .card-top {
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .blood-badge {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: #b71c1c;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            font-weight: 700;
            flex-shrink: 0;
        }
        .urgency-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        .urgency-badge.Critical { background: #ffebee; color: #c62828; }
        .urgency-badge.Urgent   { background: #fff3e0; color: #e65100; }
        .urgency-badge.Normal   { background: #e8f5e9; color: #2e7d32; }

        .card-body { padding: 0 20px 16px; }
        .card-body h4 { margin: 0 0 10px; font-size: 1rem; color: #333; }
        .card-body p {
            margin: 5px 0;
            font-size: 0.88rem;
            color: #666;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .card-body p i { color: #c62828; width: 16px; }

        .card-footer {
            padding: 12px 20px;
            border-top: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fafafa;
        }
        .card-footer .time-ago { font-size: 0.78rem; color: #aaa; }
        .btn-accept {
            background: #c62828;
            color: #fff;
            border: none;
            padding: 8px 18px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-accept:hover { background: #9e0000; }
        .btn-accept:disabled { background: #ccc; cursor: not-allowed; }

        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: #bbb;
            grid-column: 1 / -1;
        }
        .empty-state i { font-size: 3.5rem; margin-bottom: 14px; display: block; }
        .empty-state h3 { color: #999; margin-bottom: 8px; }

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
        <h2>📋 Incoming Blood Requests</h2>
        <p>
            Showing open requests for blood group 
            <strong style="color:#c62828"><?= htmlspecialchars($donorInfo['blood_group'] ?? 'N/A') ?></strong>
            — sorted by urgency
        </p>
    </div>

    <?php if (empty($requests)): ?>
        <div class="requests-grid">
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h3>No Open Requests</h3>
                <p>There are currently no open blood requests matching your blood group (<?= htmlspecialchars($donorInfo['blood_group'] ?? 'N/A') ?>).</p>
                <p style="font-size:0.85rem">Check back later or share the donation platform with those in need.</p>
            </div>
        </div>
    <?php else: ?>
        <p style="color:#888; font-size:0.9rem; margin-bottom:18px;"><?= count($requests) ?> open request<?= count($requests) > 1 ? 's' : '' ?> found</p>
        <div class="requests-grid">
            <?php foreach ($requests as $req): ?>
                <?php
                    $ago = time() - strtotime($req['created_at']);
                    if ($ago < 3600) $timeAgo = round($ago/60) . 'm ago';
                    elseif ($ago < 86400) $timeAgo = round($ago/3600) . 'h ago';
                    else $timeAgo = round($ago/86400) . 'd ago';
                ?>
                <div class="request-card" id="req-card-<?= $req['id'] ?>">
                    <div class="card-top">
                        <div class="blood-badge"><?= htmlspecialchars($req['blood_group_name']) ?></div>
                        <span class="urgency-badge <?= $req['urgency'] ?>">
                            <?php if ($req['urgency'] === 'Critical'): ?>⚠️<?php elseif ($req['urgency'] === 'Urgent'): ?>🔔<?php else: ?>📌<?php endif; ?>
                            <?= $req['urgency'] ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <h4><?= htmlspecialchars($req['contact_name'] ?: ($req['requester_name'] ?: 'Anonymous')) ?></h4>
                        <?php if ($req['department']): ?>
                            <p><i class="bi bi-building"></i> <?= htmlspecialchars($req['department']) ?></p>
                        <?php endif; ?>
                        <?php if ($req['student_id']): ?>
                            <p><i class="bi bi-person-badge"></i> ID: <?= htmlspecialchars($req['student_id']) ?></p>
                        <?php endif; ?>
                        <?php if ($req['hospital']): ?>
                            <p><i class="bi bi-hospital"></i> <?= htmlspecialchars($req['hospital']) ?></p>
                        <?php endif; ?>
                        <?php if ($req['city_name']): ?>
                            <p><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($req['city_name']) ?></p>
                        <?php endif; ?>
                        <?php if ($req['contact_phone']): ?>
                            <p><i class="bi bi-telephone"></i> <?= htmlspecialchars($req['contact_phone']) ?></p>
                        <?php endif; ?>
                        <?php if ($req['notes']): ?>
                            <p><i class="bi bi-chat-text"></i> <?= htmlspecialchars(mb_strimwidth($req['notes'], 0, 80, '...')) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer">
                        <span class="time-ago"><?= $timeAgo ?></span>
                        <button class="btn-accept" onclick="acceptRequest(<?= $req['id'] ?>, this)">
                            ✅ I'll Donate
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php include BASE_PATH . '/includes/footer.php'; ?>

<script>
const showMsg = document.getElementById('showMessage');
function flash(msg, success = true) {
    showMsg.textContent = msg;
    showMsg.style.background = success ? '#e8f5e9' : '#ffebee';
    showMsg.style.color = success ? '#2e7d32' : '#c62828';
    showMsg.style.display = 'block';
    setTimeout(() => { showMsg.style.display = 'none'; }, 4000);
}

function acceptRequest(id, btn) {
    if (!confirm('Confirm that you will donate blood for this request?')) return;
    btn.disabled = true;
    btn.textContent = 'Processing...';
    const fd = new FormData();
    fd.append('request_id', id);
    fetch('<?= BASE_URL ?>/user/php_files/donor/requests/accept.php', {
        method: 'POST', body: fd
    })
    .then(r => r.json())
    .then(res => {
        flash(res.message, res.success);
        if (res.success) {
            const card = document.getElementById('req-card-' + id);
            if (card) {
                card.style.opacity = '0.4';
                btn.textContent = 'Accepted ✓';
            }
        } else {
            btn.disabled = false;
            btn.textContent = "I'll Donate";
        }
    })
    .catch(() => {
        flash('An error occurred. Please try again.', false);
        btn.disabled = false;
        btn.textContent = "I'll Donate";
    });
}
</script>
