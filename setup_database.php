<?php
// Temporary script to migrate database columns and set up the admin account
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';

echo "Starting database setup...\n";

// Helper to check if column exists
function columnExists($conn, $table, $column) {
    $result = $conn->query("SHOW COLUMNS FROM `$table` LIKE '$column'");
    return $result && $result->num_rows > 0;
}

// 1. Alter donors table
if (!columnExists($conn, 'donors', 'department')) {
    echo "Adding 'department' column to 'donors' table...\n";
    if ($conn->query("ALTER TABLE `donors` ADD COLUMN `department` VARCHAR(100) DEFAULT NULL")) {
        echo "Successfully added 'department' to 'donors'.\n";
    } else {
        echo "Error adding 'department' to 'donors': " . $conn->error . "\n";
    }
} else {
    echo "'department' column already exists in 'donors'.\n";
}

if (!columnExists($conn, 'donors', 'student_id')) {
    echo "Adding 'student_id' column to 'donors' table...\n";
    if ($conn->query("ALTER TABLE `donors` ADD COLUMN `student_id` VARCHAR(50) DEFAULT NULL")) {
        echo "Successfully added 'student_id' to 'donors'.\n";
    } else {
        echo "Error adding 'student_id' to 'donors': " . $conn->error . "\n";
    }
} else {
    echo "'student_id' column already exists in 'donors'.\n";
}

// 2. Alter users table
if (!columnExists($conn, 'users', 'department')) {
    echo "Adding 'department' column to 'users' table...\n";
    if ($conn->query("ALTER TABLE `users` ADD COLUMN `department` VARCHAR(100) DEFAULT NULL")) {
        echo "Successfully added 'department' to 'users'.\n";
    } else {
        echo "Error adding 'department' to 'users': " . $conn->error . "\n";
    }
} else {
    echo "'department' column already exists in 'users'.\n";
}

if (!columnExists($conn, 'users', 'student_id')) {
    echo "Adding 'student_id' column to 'users' table...\n";
    if ($conn->query("ALTER TABLE `users` ADD COLUMN `student_id` VARCHAR(50) DEFAULT NULL")) {
        echo "Successfully added 'student_id' to 'users'.\n";
    } else {
        echo "Error adding 'student_id' to 'users': " . $conn->error . "\n";
    }
} else {
    echo "'student_id' column already exists in 'users'.\n";
}

// 3. Create or update City Admin account in admins table
$username = 'cityadmin';
$email = 'cityadmin@cityuniversity.edu';
$password = 'admin123';
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$checkAdmin = $conn->prepare("SELECT id FROM admins WHERE username = ? OR email = ?");
$checkAdmin->bind_param("ss", $username, $email);
$checkAdmin->execute();
$res = $checkAdmin->get_result();

if ($res->num_rows > 0) {
    echo "Admin account already exists. Updating password/details...\n";
    $row = $res->fetch_assoc();
    $adminId = $row['id'];
    $updateStmt = $conn->prepare("UPDATE admins SET password = ?, super_admin = 1, is_protected = 1 WHERE id = ?");
    $updateStmt->bind_param("si", $hashedPassword, $adminId);
    if ($updateStmt->execute()) {
        echo "Successfully updated admin 'cityadmin' with password '$password'.\n";
    } else {
        echo "Error updating admin: " . $updateStmt->error . "\n";
    }
    $updateStmt->close();
} else {
    echo "Creating new City Admin account...\n";
    $insertStmt = $conn->prepare("INSERT INTO admins (first_name, last_name, username, email, gender, country, password, super_admin, phone, is_protected) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $first_name = 'City';
    $last_name = 'Admin';
    $gender = 'Male';
    $country = 'Bangladesh';
    $super_admin = 1;
    $phone = '01900000000';
    $is_protected = 1;
    
    $insertStmt->bind_param("ssssssisis", $first_name, $last_name, $username, $email, $gender, $country, $hashedPassword, $super_admin, $phone, $is_protected);
    if ($insertStmt->execute()) {
        echo "Successfully created admin 'cityadmin' with password '$password'!\n";
    } else {
        echo "Error inserting admin: " . $insertStmt->error . "\n";
    }
    $insertStmt->close();
}

$checkAdmin->close();

// 4. Create `donations` table if not exists
echo "Creating 'donations' table if not exists...\n";
$conn->query("CREATE TABLE IF NOT EXISTS `donations` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `donor_id` int(11) NOT NULL,
    `donation_date` date NOT NULL,
    `location` varchar(200) DEFAULT NULL,
    `notes` text DEFAULT NULL,
    `status` enum('Completed','Scheduled') NOT NULL DEFAULT 'Completed',
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`),
    KEY `donor_id` (`donor_id`),
    CONSTRAINT `donations_ibfk_1` FOREIGN KEY (`donor_id`) REFERENCES `donors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");
if ($conn->error) {
    echo "Error creating 'donations' table: " . $conn->error . "\n";
} else {
    echo "'donations' table ready.\n";
}

// 5. Create `blood_requests` table if not exists
echo "Creating 'blood_requests' table if not exists...\n";
$conn->query("CREATE TABLE IF NOT EXISTS `blood_requests` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `user_id` int(11) NOT NULL,
    `blood_group_id` int(11) NOT NULL,
    `city_id` int(11) DEFAULT NULL,
    `hospital` varchar(200) DEFAULT NULL,
    `contact_name` varchar(100) DEFAULT NULL,
    `contact_phone` varchar(20) DEFAULT NULL,
    `urgency` enum('Normal','Urgent','Critical') NOT NULL DEFAULT 'Normal',
    `notes` text DEFAULT NULL,
    `status` enum('Open','Fulfilled','Cancelled') NOT NULL DEFAULT 'Open',
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`),
    KEY `blood_group_id` (`blood_group_id`),
    KEY `city_id` (`city_id`),
    CONSTRAINT `blood_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `blood_requests_ibfk_2` FOREIGN KEY (`blood_group_id`) REFERENCES `blood_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `blood_requests_ibfk_3` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");
if ($conn->error) {
    echo "Error creating 'blood_requests' table: " . $conn->error . "\n";
} else {
    echo "'blood_requests' table ready.\n";
}

$conn->close();
echo "Database migration script finished.\n";
?>
