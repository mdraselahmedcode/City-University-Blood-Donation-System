<?php
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once BASE_PATH . '/config/db.php';

// Auth check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . BASE_URL . '/admin/login.php');
    exit;
}

require_once BASE_PATH . '/admin/includes/header_admin.php';
require_once BASE_PATH . '/admin/includes/sidebar_admin.php';

// Fetch blood requests
$requests = [];
$sql = "SELECT br.*, 
               u.name AS requester_name, 
               u.student_id, 
               u.department, 
               bg.name AS blood_group_name, 
               c.name AS city_name
        FROM blood_requests br
        LEFT JOIN users u ON br.user_id = u.id
        LEFT JOIN blood_groups bg ON br.blood_group_id = bg.id
        LEFT JOIN cities c ON br.city_id = c.id
        ORDER BY br.created_at DESC";

$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $requests[] = $row;
    }
}
?>

<head>
    <link rel="stylesheet" href="<?= BASE_URL . '/admin/assets/css/donors_admin.css' ?>">
    <style>
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .badge.Open { background: #e3f2fd; color: #1565c0; }
        .badge.Fulfilled { background: #e8f5e9; color: #2e7d32; }
        .badge.Cancelled { background: #ffebee; color: #c62828; }
        
        .badge.Critical { background: #ffeb3b; color: #000; border: 1px solid #ffeb3b; }
        .badge.Urgent { background: #ff9800; color: #fff; }
        .badge.Normal { background: #4caf50; color: #fff; }

        select.status-select {
            padding: 5px 8px;
            border-radius: 4px;
            border: 1px solid #ccc;
            font-size: 0.85rem;
            cursor: pointer;
        }
    </style>
</head>

<!-- Sliding Message Box -->
<div id="showMessage" style="display:none; position: fixed; top: 70px; left: 56%; transform: translateX(-56%);
    background-color: #e8f5e9; color: green; padding: 12px 25px; border-radius: 0 0 6px 6px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); z-index: 9999; font-weight: 500;">
</div>

<main class="content">
    <h2>Blood Requests Management</h2>

    <a href="<?= BASE_URL ?>/admin/dashboard.php" class="back-button">← Back</a>

    <div class="scroll-table" style="max-height: 600px;">
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Requester</th>
                    <th>Student Details</th>
                    <th>Blood Group</th>
                    <th>City & Hospital</th>
                    <th>Urgency</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($requests) === 0): ?>
                    <tr>
                        <td colspan="9" style="text-align:center;">No blood requests found.</td>
                    </tr>
                <?php else: ?>
                    <?php $i = 1; foreach ($requests as $req): ?>
                        <tr id="req-row-<?= $req['id'] ?>">
                            <td><?= $i++ ?></td>
                            <td>
                                <strong><?= htmlspecialchars($req['contact_name'] ?: $req['requester_name']) ?></strong>
                                <br><small>Phone: <?= htmlspecialchars($req['contact_phone'] ?: 'N/A') ?></small>
                            </td>
                            <td>
                                <small>
                                    ID: <?= htmlspecialchars($req['student_id'] ?: 'N/A') ?><br>
                                    Dept: <?= htmlspecialchars($req['department'] ?: 'N/A') ?>
                                </small>
                            </td>
                            <td><strong style="color: #c62828;"><?= htmlspecialchars($req['blood_group_name']) ?></strong></td>
                            <td>
                                <?= htmlspecialchars($req['hospital'] ?: '—') ?>
                                <br><small>City: <?= htmlspecialchars($req['city_name'] ?? 'N/A') ?></small>
                            </td>
                            <td><span class="badge <?= $req['urgency'] ?>"><?= $req['urgency'] ?></span></td>
                            <td>
                                <select class="status-select" onchange="updateStatus(<?= $req['id'] ?>, this.value)">
                                    <option value="Open" <?= $req['status'] === 'Open' ? 'selected' : '' ?>>Open</option>
                                    <option value="Fulfilled" <?= $req['status'] === 'Fulfilled' ? 'selected' : '' ?>>Fulfilled</option>
                                    <option value="Cancelled" <?= $req['status'] === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                            </td>
                            <td><small><?= date('d M Y h:i A', strtotime($req['created_at'])) ?></small></td>
                            <td>
                                <button class="btn-delete" onclick="deleteRequest(<?= $req['id'] ?>)" style="padding: 6px 12px; font-size: 0.8rem;">Delete</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<script src="<?= BASE_URL ?>/vendor/jquery/jquery.min.js"></script>
<script>
    function flash(msg, success = true) {
        $('#showMessage')
            .stop(true, true)
            .hide()
            .text(msg)
            .css({
                'background-color': success ? '#e8f5e9' : '#ffebee',
                'color': success ? 'green' : 'red'
            })
            .slideDown();
        setTimeout(() => {
            $('#showMessage').slideUp();
        }, 3000);
    }

    function updateStatus(id, newStatus) {
        $.ajax({
            url: '<?= BASE_URL ?>/admin/php_files/sections/requests/update_status.php',
            type: 'POST',
            data: { id: id, status: newStatus },
            dataType: 'json',
            success: function(res) {
                flash(res.message, res.success);
            },
            error: function() {
                flash('An error occurred while updating status.', false);
            }
        });
    }

    function deleteRequest(id) {
        if (!confirm('Are you sure you want to permanently delete this blood request?')) return;
        
        $.ajax({
            url: '<?= BASE_URL ?>/admin/php_files/sections/requests/delete.php',
            type: 'POST',
            data: { id: id },
            dataType: 'json',
            success: function(res) {
                flash(res.message, res.success);
                if (res.success) {
                    $('#req-row-' + id).fadeOut(500, function() {
                        $(this).remove();
                    });
                }
            },
            error: function() {
                flash('An error occurred while deleting the request.', false);
            }
        });
    }
</script>

<?php require_once BASE_PATH . '/admin/includes/footer_admin.php'; ?>
