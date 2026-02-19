<?php
/**
 * Database Connection Checker
 * Use this file to test your database connection
 * Access: http://localhost/Golden_Nest_369/check_database.php
 */

echo "<!DOCTYPE html>
<html>
<head>
    <title>Database Connection Check</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .success {
            background: #d4edda;
            border: 2px solid #c3e6cb;
            color: #155724;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .error {
            background: #f8d7da;
            border: 2px solid #f5c6cb;
            color: #721c24;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .info {
            background: #d1ecf1;
            border: 2px solid #bee5eb;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        h1 {
            color: #333;
        }
        .step {
            background: white;
            padding: 15px;
            margin: 10px 0;
            border-left: 4px solid #007bff;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <h1>🔍 Database Connection Checker</h1>";

// Test connection
$host = "localhost";
$user = "root";
$password = "";
$database = "real_state";

echo "<div class='info'><strong>Testing Connection:</strong><br>";
echo "Host: $host<br>";
echo "User: $user<br>";
echo "Database: $database<br>";
echo "</div>";

// Step 1: Check if MySQL server is running
echo "<div class='step'><strong>Step 1:</strong> Checking MySQL Server...</div>";

$mysqli = @new mysqli($host, $user, $password);

if ($mysqli->connect_error) {
    echo "<div class='error'>
        <h2>❌ MySQL Server Not Running</h2>
        <p><strong>Error:</strong> " . $mysqli->connect_error . "</p>
        <h3>Solution:</h3>
        <ol>
            <li>Open <strong>XAMPP Control Panel</strong></li>
            <li>Click the <strong>'Start'</strong> button next to <strong>MySQL</strong></li>
            <li>Wait until the MySQL status turns <strong>green</strong></li>
            <li>Refresh this page</li>
        </ol>
        <p><strong>Note:</strong> If MySQL doesn't start, check the XAMPP Control Panel for error messages.</p>
    </div>";
    exit;
} else {
    echo "<div class='success'>✅ MySQL Server is running!</div>";
}

// Step 2: Check if database exists
echo "<div class='step'><strong>Step 2:</strong> Checking Database...</div>";

$result = $mysqli->query("SHOW DATABASES LIKE '$database'");

if ($result->num_rows == 0) {
    echo "<div class='info'>Database '$database' does not exist. Creating it now...</div>";
    
    if ($mysqli->query("CREATE DATABASE `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
        echo "<div class='success'>✅ Database '$database' created successfully!</div>";
    } else {
        echo "<div class='error'>❌ Error creating database: " . $mysqli->error . "</div>";
        $mysqli->close();
        exit;
    }
} else {
    echo "<div class='success'>✅ Database '$database' exists!</div>";
}

$mysqli->close();

// Step 3: Connect to the database
echo "<div class='step'><strong>Step 3:</strong> Connecting to Database...</div>";

$conn = @new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    echo "<div class='error'>
        <h2>❌ Cannot Connect to Database</h2>
        <p><strong>Error:</strong> " . $conn->connect_error . "</p>
    </div>";
} else {
    echo "<div class='success'>
        <h2>✅ Successfully Connected to Database!</h2>
        <p>You can now proceed with the setup:</p>
        <ul>
            <li><a href='admin/setup/database_setup.php' style='color: #155724;'><strong>Setup Database Tables</strong></a></li>
            <li><a href='admin/setup/create_admin.php' style='color: #155724;'><strong>Create Admin User</strong></a></li>
        </ul>
    </div>";
    
    // Check existing tables
    $tables = $conn->query("SHOW TABLES");
    if ($tables->num_rows > 0) {
        echo "<div class='info'>
            <h3>Existing Tables:</h3>
            <ul>";
        while ($row = $tables->fetch_array()) {
            echo "<li>" . $row[0] . "</li>";
        }
        echo "</ul></div>";
    }
    
    $conn->close();
}

echo "</body></html>";
?>
