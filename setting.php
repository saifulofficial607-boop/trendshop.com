<?php
// admin/setting.php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Handle Logout Request FIRST.
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

// If the user is NOT logged in, redirect them.
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_page_title = 'Settings';
require_once 'common/header.php';

// Handle Password Change Form Submission
// ... (rest of the password change code remains the same)
?>

<!-- HTML for the settings page -->
<div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-xl font-bold mb-4">Change Admin Password</h2>
    <!-- The form for changing password goes here -->
</div>

<?php 
require_once 'common/bottom.php'; 
?>