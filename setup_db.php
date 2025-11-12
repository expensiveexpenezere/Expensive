<?php
// setup_db.php - run once to create the database and bookings table
// Usage: open in browser: http://localhost/TRIP/setup_db.php

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'adventure_trips';

// Connect to MySQL server (no database selected)
$mysqli = new mysqli($host, $user, $pass);
if ($mysqli->connect_error) {
    die('Connection failed: ' . $mysqli->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (!$mysqli->query($sql)) {
    die('Error creating database: ' . $mysqli->error);
}

// Select database
$mysqli->select_db($dbname);

// Create bookings table
$createTable = <<<'SQL'
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `first_name` VARCHAR(100) NOT NULL,
  `last_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `travelers` INT NOT NULL DEFAULT 1,
  `travel_dates` VARCHAR(100) NOT NULL,
  `accommodation` VARCHAR(100) DEFAULT 'standard',
  `special_requests` TEXT,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;

if (!$mysqli->query($createTable)) {
    die('Error creating table: ' . $mysqli->error);
}

echo '<h2>Database & table created (or already existed)</h2>';
echo '<p>Database: <strong>' . htmlspecialchars($dbname) . '</strong></p>';
echo '<p>Table: <strong>bookings</strong></p>';

echo '<p>Next steps:</p>';
echo '<ol>';
echo '<li>Open <code>http://localhost/TRIP/Index.php</code> to use the form and submit a booking.</li>';
echo '<li>Remove this file (<code>setup_db.php</code>) after use to avoid leaving a setup script on the server.</li>';
echo '</ol>';

$mysqli->close();

?>
