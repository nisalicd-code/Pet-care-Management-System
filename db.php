 
<?php
session_start();

$host = 'localhost';
$dbname = 'pet_care_system';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isDoctorLoggedIn() {
    return isset($_SESSION['doctor_id']);
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}
?>