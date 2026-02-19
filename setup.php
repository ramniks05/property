<?php
/**
 * Auto Setup Script
 * Run this file once to set up database and create admin user
 * Access: http://localhost/Golden_Nest_369/setup.php
 */

// Check if already set up
if(file_exists('admin/config.php')) {
    include 'admin/config.php';
    $check = $conn->query("SHOW TABLES LIKE 'users'");
    if($check->num_rows > 0) {
        $admin_check = $conn->query("SELECT id FROM users WHERE role = 'admin'");
        if($admin_check->num_rows > 0) {
            die("System already set up! <a href='admin/index.php'>Go to Login</a>");
        }
    }
}

// Include database setup
include 'admin/setup/database_setup.php';

// After database setup, create admin user
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['setup_database'])) {
    // Redirect to create admin
    header('Location: admin/setup/create_admin.php');
    exit;
}

?>
