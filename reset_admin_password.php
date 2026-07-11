<?php
// reset_admin_password.php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Reset Admin Password - City University</title>
    <style>
        body { font-family: 'Poppins', sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .container { background: #f8f9fa; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #c0392b; margin-bottom: 10px; }
        .subtitle { color: #666; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50; }
        input, select { width: 100%; padding: 10px 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 1rem; }
        input:focus { border-color: #c0392b; outline: none; }
        .btn { background: #c0392b; color: white; padding: 12px 30px; border: none; border-radius: 8px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background 0.3s; }
        .btn:hover { background: #922b21; }
        .btn-secondary { background: #2c3e50; }
        .btn-secondary:hover { background: #1a252f; }
        .message { padding: 15px; border-radius: 8px; margin: 20px 0; display: none; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; display: block; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; display: block; }
        .info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; display: block; }
        .admin-list { margin: 20px 0; padding: 15px; background: white; border-radius: 8px; }
        .admin-item { padding: 8px 0; border-bottom: 1px solid #eee; }
        .admin-item:last-child { border-bottom: none; }
        .badge { display: inline-block; padding: 2px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .badge-super { background: #c0392b; color: white; }
        .badge-admin { background: #2c3e50; color: white; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔑 Reset Admin Password</h1>
        <p class='subtitle'>City University Blood Donation System</p>";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_id = isset($_POST['admin_id']) ? (int)$_POST['admin_id'] : 0;
    $new_password = isset($_POST['new_password']) ? $_POST['new_password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    
    if ($admin_id > 0 && !empty($new_password)) {
        if ($new_password === $confirm_password) {
            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
            
            $stmt = $conn->prepare("UPDATE admins SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $hashedPassword, $admin_id);
            
            if ($stmt->execute()) {
                echo "<div class='message success'>✅ Password updated successfully! New password: <strong>" . htmlspecialchars($new_password) . "</strong></div>";
                echo "<div class='message info'>📝 Please save this password and delete this file for security.</div>";
            } else {
                echo "<div class='message error'>❌ Error updating password: " . $stmt->error . "</div>";
            }
            $stmt->close();
        } else {
            echo "<div class='message error'>❌ Passwords do not match!</div>";
        }
    } else {
        echo "<div class='message error'>❌ Please select an admin and enter a password.</div>";
    }
}

// Show admin list
$admins = [];
$result = $conn->query("SELECT id, first_name, last_name, username, email, super_admin FROM admins ORDER BY id");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $admins[] = $row;
    }
}

if (empty($admins)) {
    echo "<div class='message error'>❌ No admin accounts found. Please create one first.</div>";
} else {
    echo "<div class='admin-list'>
            <h3>📋 Available Admin Accounts</h3>";
    foreach ($admins as $admin) {
        $badge = $admin['super_admin'] ? 'badge-super' : 'badge-admin';
        $badgeText = $admin['super_admin'] ? 'Super Admin' : 'Admin';
        echo "<div class='admin-item'>
                <strong>" . htmlspecialchars($admin['first_name'] . ' ' . $admin['last_name']) . "</strong>
                <br><small>Username: " . htmlspecialchars($admin['username']) . " | Email: " . htmlspecialchars($admin['email']) . "</small>
                <span class='badge $badge'>$badgeText</span>
              </div>";
    }
    echo "</div>";
}

echo "
        <form method='POST'>
            <div class='form-group'>
                <label for='admin_id'>Select Admin Account</label>
                <select id='admin_id' name='admin_id' required>
                    <option value=''>-- Select Admin --</option>";
foreach ($admins as $admin) {
    echo "<option value='" . $admin['id'] . "'>" . htmlspecialchars($admin['first_name'] . ' ' . $admin['last_name'] . ' (' . $admin['username'] . ')') . "</option>";
}
echo "      </select>
            </div>
            
            <div class='form-group'>
                <label for='new_password'>New Password</label>
                <input type='text' id='new_password' name='new_password' placeholder='Enter new password' required>
            </div>
            
            <div class='form-group'>
                <label for='confirm_password'>Confirm Password</label>
                <input type='text' id='confirm_password' name='confirm_password' placeholder='Confirm new password' required>
            </div>
            
            <button type='submit' class='btn'>🔄 Reset Password</button>
            <a href='admin/login.php' class='btn btn-secondary' style='display:inline-block; text-decoration:none; margin-left:10px;'>🔙 Go to Login</a>
        </form>
        
        <p style='margin-top: 30px; font-size: 0.9rem; color: #888;'>
            <strong>⚠️ Security Note:</strong> Delete this file after use to prevent unauthorized access.
        </p>
    </div>
</body>
</html>";

$conn->close();
?>