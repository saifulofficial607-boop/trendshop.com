<?php
// admin/index.php

// Start the session at the absolute beginning of the file.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// If the user is NOT logged in, redirect them to the login page immediately.
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Now that security is handled, set the title and include the header.
$admin_page_title = 'Dashboard';
require_once 'common/header.php';

// Fetch data for the dashboard.
$total_users = $conn->query("SELECT COUNT(id) as count FROM users")->fetch_assoc()['count'];
?>

<!-- HTML for the dashboard -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <div class="bg-white p-5 rounded-lg shadow-md flex items-center space-x-4">
        <div class="bg-blue-100 text-blue-600 p-3 rounded-full"><i class="fas fa-users text-2xl"></i></div>
        <div>
            <p class="text-gray-500 text-sm font-medium">Total Users</p>
            <p class="text-2xl font-bold text-gray-800"><?= $total_users ?></p>
        </div>
    </div>
</div>

<?php 
require_once 'common/bottom.php'; 
?>