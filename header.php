<?php
// admin/common/header.php

// This file is now ONLY for displaying the HTML header and including config.
// The security check is handled by auth.php which is included in each page.

// Include the config file using a reliable path.
require_once __DIR__ . '/../../common/config.php';

// Get the current page name to control what is displayed.
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Quick Kart - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
    <style>
        html, body { -webkit-tap-highlight-color: transparent; }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 select-none">
    <div class="flex min-h-screen">
        <?php 
        // Only show the sidebar if not on the login page.
        if ($current_page !== 'login.php') {
            include 'sidebar.php'; 
        }
        ?>
        <div class="flex-1 flex flex-col">
            <?php if ($current_page !== 'login.php'): ?>
            <header class="bg-white shadow-sm p-4 flex justify-between items-center sticky top-0 z-50">
                <h1 class="text-xl font-bold"><?= $admin_page_title ?? 'Dashboard' ?></h1>
                <div>
                    <span class="text-gray-600 mr-4">Welcome, admin</span>
                    <a href="setting.php?logout=1" class="text-red-500 font-semibold hover:text-red-700">
                        <i class="fas fa-sign-out-alt mr-1"></i>Logout
                    </a>
                </div>
            </header>
            <?php endif; ?>
            <main class="flex-1 p-4 md:p-6">