<?php
// admin/common/auth.php
// This is the single, central file for handling admin security.

// Using the default session name is more reliable and avoids conflicts.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Get the name of the page the user is currently on.
$current_page = basename($_SERVER['PHP_SELF']);

// SECURITY RULE 1:
// If the 'admin_id' session does NOT exist (user is not logged in)
// AND the user is NOT on the login page,
// then force them to the login page.
if (!isset($_SESSION['admin_id']) && $current_page !== 'login.php') {
    header("Location: login.php");
    exit();
}
?>