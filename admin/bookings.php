<?php
session_start();
include '../db_config.php';

if(!isset($_SESSION['admin_id'])){
    session_abort();
    session_destroy();
    header("location: ../login.html");
}
else{
    $id = $_SESSION['admin_id'];
    $a = mysqli_query($conn, "SELECT * FROM users WHERE id = '$id'");

    $row = mysqli_fetch_array($a);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drivers - Truck Booking System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Base Styles */
        :root {
            --primary: #5D5CDE;
            --secondary: #6C757D;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --info:rgb(255, 187, 0);
            --light: #f8f9fa;
            --dark: #343a40;
            --body-bg: #ffffff;
            --sidebar-width: 250px;
            --header-height: 60px;
            --box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            --border-radius: 0.375rem;
            --transition-speed: 0.25s;
            --card-bg: #ffffff;
            --border-color: #e9ecef;
            --text-color: #212529;
            --text-muted: #6c757d;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--body-bg);
            color: var(--text-color);
            line-height: 1.5;
        }

        /* Layout */
        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: #ffffff;
            border-right: 1px solid var(--border-color);
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
            transition: transform var(--transition-speed) ease;
            overflow-y: auto;
            box-shadow: var(--box-shadow);
        }

        .sidebar-logo {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
        }

        .sidebar-logo img {
            width: 32px;
            height: 32px;
            margin-right: 10px;
        }

        .sidebar-logo-text {
            font-weight: 600;
            font-size: 1.25rem;
            color: var(--primary);
        }

        .sidebar-menu {
            padding: 1rem 0;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            color: var(--text-color);
            transition: all var(--transition-speed) ease;
            border-left: 3px solid transparent;
        }

        .menu-item:hover {
            background-color: rgba(93, 92, 222, 0.05);
        }

        .menu-item.active {
            color: var(--primary);
            border-left-color: var(--primary);
            background-color: rgba(93, 92, 222, 0.1);
        }

        .menu-item i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* Main Content */
        .main {
            flex: 1;
            margin-left: var(--sidebar-width);
            transition: margin-left var(--transition-speed) ease;
        }

        /* Header */
        .header {
            height: var(--header-height);
            background-color: #ffffff;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 99;
            box-shadow: var(--box-shadow);
        }

        .header-left {
            display: flex;
            align-items: center;
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.5rem;
            margin-right: 1rem;
            color: var(--text-color);
        }

        .page-title {
            font-weight: 600;
            font-size: 1.25rem;
        }

        .user-dropdown {
            position: relative;
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .user-name {
            margin-right: 0.5rem;
            font-weight: 500;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background-color: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            min-width: 160px;
            z-index: 1000;
            display: none;
        }

        .dropdown-menu.show {
            display: block;
            animation: fadeIn 0.2s ease;
        }

        .dropdown-item {
            display: block;
            padding: 0.5rem 1rem;
            text-decoration: none;
            color: var(--text-color);
            transition: background-color var(--transition-speed) ease;
        }

        .dropdown-item:hover {
            background-color: var(--light);
        }

        .dropdown-divider {
            height: 0;
            margin: 0.5rem 0;
            overflow: hidden;
            border-top: 1px solid var(--border-color);
        }

        /* Content */
        .content {
            padding: 1.5rem;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .page-header h1 {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            font-weight: 500;
            line-height: 1.5;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            cursor: pointer;
            user-select: none;
            border: 1px solid transparent;
            border-radius: var(--border-radius);
            transition: all var(--transition-speed) ease;
        }

        .btn-primary {
            color: #fff;
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background-color: #4f4ec9;
            border-color: #4f4ec9;
        }

        .btn-danger {
            color: #fff;
            background-color: var(--danger);
            border-color: var(--danger);
        }

        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }

        .btn-info {
            color: #fff;
            background-color: var(--info);
            border-color: var(--info);
        }

        .btn-info:hover {
            background-color:rgb(200, 197, 35);
            border-color:rgb(189, 186, 33);
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }

        .btn i {
            margin-right: 0.5rem;
        }

        /* Tab Navigation */
        .tab-nav {
            display: flex;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        .tab-link {
            padding: 0.75rem 1rem;
            border-bottom: 2px solid transparent;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            transition: all var(--transition-speed) ease;
            cursor: pointer;
        }

        .tab-link:hover {
            color: var(--text-color);
        }

        .tab-link.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
        }

        .tab-link .badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            border-radius: 10rem;
            margin-left: 0.5rem;
            background-color: rgba(93, 92, 222, 0.1);
            color: var(--primary);
        }

        /* Table Card */
        .card {
            background-color: var(--card-bg);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin-bottom: 1.5rem;
        }

        .card-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin: 0;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Table Tools */
        .table-tools {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .table-search {
            position: relative;
            flex: 1;
            max-width: 400px;
        }

        .table-search input {
            width: 100%;
            padding: 0.5rem 1rem 0.5rem 2.25rem;
            font-size: 0.875rem;
            line-height: 1.5;
            color: var(--text-color);
            background-color: #fff;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            transition: border-color var(--transition-speed) ease-in-out;
        }

        .table-search input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(93, 92, 222, 0.25);
        }

        .table-search i {
            position: absolute;
            top: 50%;
            left: 0.75rem;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .entries-selector {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .entries-selector select {
            padding: 0.375rem 1.75rem 0.375rem 0.75rem;
            font-size: 0.875rem;
            line-height: 1.5;
            color: var(--text-color);
            background-color: #fff;
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px 12px;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            appearance: none;
        }

        .entries-selector select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(93, 92, 222, 0.25);
        }

        /* Table */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .data-table {
            width: 100%;
            margin-bottom: 0;
            border-collapse: collapse;
        }

        .data-table th, 
        .data-table td {
            padding: 0.75rem;
            vertical-align: middle;
            border-top: 1px solid var(--border-color);
        }

        .data-table thead th {
            vertical-align: bottom;
            border-bottom: 2px solid var(--border-color);
            background-color: #f8f9fa;
            color: var(--text-muted);
            font-weight: 600;
            white-space: nowrap;
        }

        .data-table tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .driver-info {
            display: flex;
            align-items: center;
        }

        .driver-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 0.75rem;
        }

        .driver-name {
            font-weight: 500;
        }

        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 50rem;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-pending {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success);
        }

        .status-busy {
            background-color: rgba(93, 92, 222, 0.1);
            color: var(--primary);
        }

        .status-inactive {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--danger);
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        /* Pagination */
        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border-color);
        }

        .pagination-info {
            color: var(--text-muted);
            font-size: 0.875rem;
        }

        .pagination {
            display: flex;
            list-style: none;
        }

        .page-item {
            margin: 0 0.125rem;
        }

        .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 2rem;
            height: 2rem;
            padding: 0 0.5rem;
            color: var(--primary);
            text-decoration: none;
            background-color: #fff;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            transition: all var(--transition-speed) ease;
        }

        .page-link:hover {
            background-color: #f8f9fa;
            border-color: #dee2e6;
        }

        .page-item.active .page-link {
            color: #fff;
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .page-item.disabled .page-link {
            color: #6c757d;
            pointer-events: none;
            background-color: #fff;
            border-color: #dee2e6;
        }

        /* Modal */
        .modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(3px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1050;
            opacity: 0;
            visibility: hidden;
            transition: all var(--transition-speed) ease;
        }

        .modal-backdrop.show {
            opacity: 1;
            visibility: visible;
        }

        .modal {
            position: relative;
            width: 100%;
            max-width: 600px;
            background-color: #fff;
            border-radius: var(--border-radius);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            transform: scale(0.9);
            transition: transform var(--transition-speed) ease;
        }

        .modal-backdrop.show .modal {
            transform: scale(1);
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            line-height: 1;
            color: var(--text-muted);
            cursor: pointer;
            transition: color var(--transition-speed) ease;
        }

        .close-btn:hover {
            color: var(--danger);
        }

        .modal-body {
            padding: 1.5rem;
            max-height: 70vh;
            overflow-y: auto;
        }

        .modal-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border-color);
            gap: 0.5rem;
        }

        /* Form */
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin-right: -0.5rem;
            margin-left: -0.5rem;
        }

        .form-group {
            padding-right: 0.5rem;
            padding-left: 0.5rem;
            margin-bottom: 1rem;
            flex: 0 0 100%;
        }

        .form-group.col-md-6 {
            flex: 0 0 50%;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .form-control {
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            color: var(--text-color);
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            transition: border-color var(--transition-speed) ease-in-out;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(93, 92, 222, 0.25);
        }

        select.form-control {
            padding-right: 1.75rem;
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px 12px;
            appearance: none;
        }

        textarea.form-control {
            height: auto;
        }

        /* Loader */
        .loader-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 3rem 0;
        }

        .loader {
            width: 48px;
            height: 48px;
            border: 4px solid rgba(93, 92, 222, 0.1);
            border-radius: 50%;
            border-left-color: var(--primary);
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Confirm Dialog */
        .confirm-dialog {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.9);
            background: #fff;
            border-radius: var(--border-radius);
            width: 100%;
            max-width: 400px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            z-index: 1060;
            opacity: 0;
            visibility: hidden;
            transition: all var(--transition-speed) ease;
        }

        .confirm-dialog.show {
            opacity: 1;
            visibility: visible;
            transform: translate(-50%, -50%) scale(1);
        }

        .confirm-dialog-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        .confirm-dialog-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0;
            color: var(--danger);
        }

        .confirm-dialog-body {
            padding: 1.5rem;
        }

        .confirm-dialog-footer {
            display: flex;
            justify-content: flex-end;
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border-color);
            gap: 0.5rem;
        }

        /* Toast Notification */
        .toast-container {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            z-index: 1070;
        }

        .toast {
            display: flex;
            align-items: center;
            width: 350px;
            padding: 0.75rem 1.5rem;
            background-color: #fff;
            border-radius: var(--border-radius);
            box-shadow: 0 0.25rem 0.75rem rgba(0, 0, 0, 0.1);
            margin-top: 0.75rem;
            animation: slideIn 0.3s ease forwards;
        }

        .toast.success {
            border-left: 4px solid var(--success);
        }

        .toast.error {
            border-left: 4px solid var(--danger);
        }

        .toast.info {
            border-left: 4px solid var(--primary);
        }

        .toast-icon {
            margin-right: 0.75rem;
            font-size: 1.25rem;
        }

        .toast.success .toast-icon {
            color: var(--success);
        }

        .toast.error .toast-icon {
            color: var(--danger);
        }

        .toast.info .toast-icon {
            color: var(--primary);
        }

        .toast-content {
            flex: 1;
        }

        .toast-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .toast-message {
            color: var(--text-muted);
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* For tablets and mobile */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .table-tools {
                flex-direction: column;
                align-items: flex-start;
            }

            .table-search {
                max-width: 100%;
                width: 100%;
            }

            .form-group.col-md-6 {
                flex: 0 0 100%;
            }
        }
    </style>
</head>
<body>
    <div class="layout">
        <!-- Sidebar -->
        <?php include './sidebar.php' ?>

        <!-- Main Content -->
        <main class="main">
            <!-- Header -->
            <header class="header">
                <div class="header-left">
                    <button class="menu-toggle" id="menuToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 class="page-title">Bookings</h1>
                </div>
                <div class="user-dropdown" id="userDropdown">
                <span class="user-name"><?php echo $row['firstname'] . " " . $row['lastname']; ?></span>
                    <i class="fas fa-chevron-down"></i>
                    <div class="dropdown-menu">
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-user mr-2"></i> Profile
                        </a>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-cog mr-2"></i> Settings
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item" id="logoutBtn">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="content">
                <!-- Page Header -->
                <div class="page-header">
                    <h1>Bookings Management</h1>
                    <button id="addDriverBtn" class="btn btn-primary" style="display: none;">
                        <i class="fas fa-plus"></i> Add New Driver
                    </button>
                </div>

                <!-- Tab Navigation -->
                <div class="tab-nav">
                    <a class="tab-link active" data-tab="all">All Bookings <span class="badge">
                        <?php
                            echo $alld = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM bookings"));
                        ?>
                    </span></a>
                    <a class="tab-link" data-tab="pending">Pending <span class="badge">
                        <?php
                            echo $alld = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM bookings WHERE status = 'pending'"));
                        ?>
                    </span></a>
                    <a class="tab-link" data-tab="on-job">On Job <span class="badge">
                        <?php
                            echo $alld = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM bookings WHERE status = 'ongoing'"));
                        ?>
                    </span></a>
                </div>

                <!-- Drivers Table Card -->
                <div class="card">
                    <div class="card-body">
                        <!-- Table Tools -->
                        <div class="table-tools">
                            <div class="table-search">
                                <i class="fas fa-search"></i>
                                <input type="text" id="searchInput" placeholder="Search drivers...">
                            </div>
                            <div class="entries-selector">
                                <label>Show</label>
                                <select id="entriesSelect">
                                    <option value="5">5</option>
                                    <option value="10" selected>10</option>
                                    <option value="20">20</option>
                                    <option value="50">50</option>
                                </select>
                                <label>entries</label>
                            </div>
                        </div>

                        <!-- Drivers Table -->
                        <div class="table-responsive">
                            <table class="data-table" id="driversTable">
                                <thead>
                                    <tr>
                                        <th>BID</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Driver</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $drv = mysqli_query($conn, "SELECT * FROM bookings");
                                while($drow = mysqli_fetch_array($drv)){
                                    echo "
                                    <tr data-status='". $drow['status'] . "' data-id='". $drow['id'] ."'>
                                        <td><span class='driver-name'>". $drow['bid'] . "</span></td>
                                        <td>". $drow['uemail'] ."</td>
                                        <td>". $drow['uphone'] ."</td>
                                        <td data-driver='". $drow['da'] ."' class='da'>". $drow['da'] ."</td>
                                        <td><span class='status-badge status-". $drow['status'] ."'>". $drow['status'] ."</span></td>
                                        <td>
                                            <div class='action-buttons'>
                                                <button class='btn btn-primary btn-sm edit-btn' data-id='". $drow['id'] ."'>
                                                    <i class='fas fa-edit'></i>
                                                </button>
                                                <button class='btn btn-danger btn-sm delete-btn' data-id='". $drow['id'] ."'>
                                                    <i class='fas fa-trash'></i>
                                                </button>
                                                <button class='btn btn-info btn-sm view-btn' data-id='". $drow['id'] ."'>
                                                    <i class='fas fa-eye'></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    ";
                                }

                                ?>                                    
                                </tbody>
                            </table>
                        </div>

                        <!-- No Data Message -->
                        <div id="noDataMessage" class="loader-container" style="display: none;">
                            <p>No drivers found</p>
                        </div>
                    </div>

                    <!-- Table Footer with Pagination -->
                    <div class="table-footer">
                        <div class="pagination-info">Showing 1 to 10 of 24 entries</div>
                        <ul class="pagination">
                            <li class="page-item disabled">
                                <a class="page-link" href="#" aria-label="First">
                                    <i class="fas fa-angle-double-left"></i>
                                </a>
                            </li>
                            <li class="page-item disabled">
                                <a class="page-link" href="#" aria-label="Previous">
                                    <i class="fas fa-angle-left"></i>
                                </a>
                            </li>
                            <li class="page-item active">
                                <a class="page-link" href="#">1</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#">2</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#">3</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#" aria-label="Next">
                                    <i class="fas fa-angle-right"></i>
                                </a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#" aria-label="Last">
                                    <i class="fas fa-angle-double-right"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- view Modal -->
     <style>
        #viewModal label{
            font-weight: bolder;
        }
     </style>
    <div id="viewModal" class="modal-backdrop">
        <div class="modal">
            <div class="modal-header">
                <h3 id="modalTitle" class="modal-title">Booking ID: <p id="vbid" class="form-control-static"></p></h3>
                <button type="button" class="close-btn" id="closevModal">&times;</button>
            </div>
            <div class="modal-body">

                <div class="form-group">
                    <label>Email:</label>
                    <p id="vuemail" class="form-control-static"></p>
                </div>

                <div class="form-group">
                    <label>Phone:</label>
                    <p id="vuphone" class="form-control-static"></p>
                </div>

                <div class="form-group">
                    <label>Pickup City:</label>
                    <p id="vpickupCity" class="form-control-static"></p>
                </div>

                <div class="form-group">
                    <label>Delivery City:</label>
                    <p id="vdeliveryCity" class="form-control-static"></p>
                </div>

                <div class="form-group">
                    <label>Pickup Date:</label>
                    <p id="vpickupDate" class="form-control-static"></p>
                </div>

                <div class="form-group">
                    <label>Pickup Time:</label>
                    <p id="vpickupTime" class="form-control-static"></p>
                </div>

                <div class="form-group">
                    <label>Cargo Type:</label>
                    <p id="vcargoType" class="form-control-static"></p>
                </div>

                <div class="form-group">
                    <label>Cargo Weight:</label>
                    <p id="vcargoWeight" class="form-control-static"></p>
                </div>

                <div class="form-group">
                    <label>Truck Type:</label>
                    <p id="vtruckType" class="form-control-static"></p>
                </div>

                <div class="form-group">
                    <label>Price:</label>
                    <p id="vprice" class="form-control-static"></p>
                </div>

                <div class="form-group">
                    <label>Status:</label>
                    <p id="vstatus" class="form-control-static"></p>
                </div>

                <div class="form-group">
                    <label>Driver Assigned:</label>
                    <p id="vda" class="form-control-static"></p>
                </div>

            </div>

        </div>
    </div>

    <!-- Add/Edit Driver Modal -->
    <div id="driverModal" class="modal-backdrop">
        <div class="modal">
            <div class="modal-header">
                <h3 id="modalTitle" class="modal-title">Add New Booking</h3>
                <button type="button" class="close-btn" id="closeModal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="driverForm">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="form-label" for="bid">Booking ID</label>
                            <input type="text" class="form-control" id="bid" required>
                        </div>
                    </div>
                    <div class="form-row" id="fs" style="display: none;">
                            <label class="form-label" for="da">Driver Assign</label>
                            <select class="form-control" id="da" required>
                                <option value="none">None</option>
                                <?php
                                $ds = mysqli_query($conn, "SELECT * FROM drivers");
                                while($dsrow = mysqli_fetch_array($ds)){
                                    if($dsrow['onjob']==0){
                                        $oj = 'available';
                                    }
                                    if($dsrow['onjob']==1){
                                        $oj = 'busy';
                                    }
                                    echo "
                                        <option value='". $dsrow['email'] ."'>". $dsrow['firstname'] . "" . $dsrow['lastname'] ." - ". $oj ."</option>
                                    ";
                                };
                                ?>
                            </select>
                    </div>
                </form>
                <div id="formLoader" class="loader-container" style="display: none;">
                    <div class="loader"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancelBtn">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveDriverBtn">Assign Driver</button>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Dialog -->
    <div id="confirmDialog" class="modal-backdrop">
    <div id="confirmDialog2" class="confirm-dialog">
        <div class="confirm-dialog-header">
            <h3 class="confirm-dialog-title">Delete Driver</h3>
        </div>
        <div class="confirm-dialog-body">
            <p>Are you sure you want to delete this driver? This action cannot be undone.</p>
        </div>
        <div class="confirm-dialog-footer">
            <button type="button" class="btn btn-secondary" id="cancelDeleteBtn">Cancel</button>
            <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
        </div>
    </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Variables
            let currentDriverId = null;
            let currentTab = 'all';
            let currentPage = 1;
            let entriesPerPage = 10;
            let totalDrivers = 24;
            let filteredDrivers = [];
            
            // DOM Elements
            const sidebar = document.querySelector('.sidebar');
            const menuToggle = document.getElementById('menuToggle');
            const userDropdown = document.getElementById('userDropdown');
            const dropdownMenu = userDropdown.querySelector('.dropdown-menu');
            const tabLinks = document.querySelectorAll('.tab-link');
            const driversTable = document.getElementById('driversTable');
            const searchInput = document.getElementById('searchInput');
            const entriesSelect = document.getElementById('entriesSelect');
            const noDataMessage = document.getElementById('noDataMessage');
            const paginationInfo = document.querySelector('.pagination-info');
            const paginationItems = document.querySelectorAll('.page-item');
            const pagination = document.querySelector('.pagination');
            const driverModal = document.getElementById('driverModal');
            const modalTitle = document.getElementById('modalTitle');
            const driverForm = document.getElementById('driverForm');
            const formLoader = document.getElementById('formLoader');
            const confirmDialog = document.getElementById('confirmDialog');
            const confirmDialog2 = document.getElementById('confirmDialog2');
            const addDriverBtn = document.getElementById('addDriverBtn');
            const closeModal = document.getElementById('closeModal');
            const cancelBtn = document.getElementById('cancelBtn');
            const saveDriverBtn = document.getElementById('saveDriverBtn');
            const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
            const logoutBtn = document.getElementById('logoutBtn');
            
            // Event Listeners
            
            // Mobile menu toggle
            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('open');
            });
            
            // User dropdown
            userDropdown.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdownMenu.classList.toggle('show');
            });
            
            document.addEventListener('click', function() {
                dropdownMenu.classList.remove('show');
            });
            
            // Logout button
            logoutBtn.addEventListener('click', function(e) {
                // e.preventDefault();
                // if (confirm('Are you sure you want to logout?')) {
                //     alert('Logging out...');
                //     // Redirect to login page in a real app
                // }
                window.location.href = 'logout.php';
            });
            
            // Tab switching
            tabLinks.forEach(tab => {
                tab.addEventListener('click', function () {
                    tabLinks.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    currentTab = this.getAttribute('data-tab');
                    currentPage = 1;
                    updateTable();
                });
            });
            
            // Search input
            searchInput.addEventListener('input', () => {
                currentPage = 1;
                updateTable();
            });

            // Event: Entries per page
            entriesSelect.addEventListener('change', () => {
                entriesPerPage = parseInt(entriesSelect.value);
                currentPage = 1;
                updateTable();
            });
            
            // Pagination click events
            pagination.addEventListener('click', function (e) {
                e.preventDefault();
                const pageItem = e.target.closest('.page-item');

                if (pageItem && !pageItem.classList.contains('disabled') && !pageItem.classList.contains('active')) {
                    const pageLink = pageItem.querySelector('.page-link');

                    switch (pageLink.getAttribute('aria-label')) {
                        case 'First':
                            currentPage = 1;
                            break;
                        case 'Previous':
                            currentPage--;
                            break;
                        case 'Next':
                            currentPage++;
                            break;
                        case 'Last':
                            currentPage = Math.ceil(filteredDrivers.length / entriesPerPage);
                            break;
                        default:
                            currentPage = parseInt(pageLink.textContent);
                    }

                    updateTable();
                }
            });
            
            // Add driver button
            addDriverBtn.addEventListener('click', function() {
                openAddDriverModal();
            });
            
            // Close modal buttons
            closeModal.addEventListener('click', closeDriverModal);
            cancelBtn.addEventListener('click', closeDriverModal);
            
            // Save driver button
            saveDriverBtn.addEventListener('click', saveDriver);
            
            // Delete confirmation buttons
            cancelDeleteBtn.addEventListener('click', function() {
                confirmDialog.classList.remove('show');
            });
            
            // Edit and delete buttons
            document.querySelector('#driversTable tbody').addEventListener('click', function(e) {
                const editBtn = e.target.closest('.edit-btn');
                const deleteBtn = e.target.closest('.delete-btn');
                
                if (editBtn) {
                    const driverId = editBtn.getAttribute('data-id');
                    editDriver(driverId);
                } else if (deleteBtn) {
                    const driverId = deleteBtn.getAttribute('data-id');
                    openDeleteConfirmation(driverId);
                }
            });
            
            // Functions
            
            // Filter drivers based on current tab and search
            function filterDrivers() {
                const tableRows = Array.from(driversTable.querySelectorAll('tbody tr'));
                const searchTerm = searchInput.value.toLowerCase();

                return tableRows.filter(row => {
                    const name = row.querySelector('.driver-name')?.textContent.toLowerCase() || '';
                    const email = row.querySelector('td:nth-child(2)')?.textContent.toLowerCase() || '';
                    const phone = row.querySelector('td:nth-child(3)')?.textContent.toLowerCase() || '';
                    const status = row.getAttribute('data-status');

                    const searchMatch = name.includes(searchTerm) ||
                        email.includes(searchTerm) ||
                        phone.includes(searchTerm);

                    if (currentTab === 'all') return searchMatch;
                    if (currentTab === 'pending') return status === 'pending' && searchMatch;
                    if (currentTab === 'on-job') return status === 'busy' && searchMatch;

                    return false;
                });
            }

            // Render table rows
            function updateTable() {
                filteredDrivers = filterDrivers();
                const allRows = Array.from(driversTable.querySelectorAll('tbody tr'));

                allRows.forEach(row => row.style.display = 'none');

                if (filteredDrivers.length === 0) {
                    noDataMessage.style.display = 'flex';
                    document.querySelector('.table-footer').style.display = 'none';
                    return;
                }

                noDataMessage.style.display = 'none';
                document.querySelector('.table-footer').style.display = 'flex';

                const total = filteredDrivers.length;
                const startIndex = (currentPage - 1) * entriesPerPage;
                const endIndex = Math.min(startIndex + entriesPerPage, total);

                paginationInfo.textContent = `Showing ${startIndex + 1} to ${endIndex} of ${total} entries`;

                for (let i = startIndex; i < endIndex; i++) {
                    filteredDrivers[i].style.display = '';
                }

                updatePagination(total);
            }

            // Render pagination buttons
            function updatePagination(totalRows) {
                const totalPages = Math.ceil(totalRows / entriesPerPage);
                let html = '';

                // First & Prev
                html += `
                    <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                        <a class="page-link" href="#" aria-label="First">
                            <i class="fas fa-angle-double-left"></i>
                        </a>
                    </li>
                    <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                        <a class="page-link" href="#" aria-label="Previous">
                            <i class="fas fa-angle-left"></i>
                        </a>
                    </li>
                `;

                // Page numbers
                const maxPages = 5;
                let start = Math.max(1, currentPage - Math.floor(maxPages / 2));
                let end = Math.min(totalPages, start + maxPages - 1);
                if (end - start < maxPages - 1) start = Math.max(1, end - maxPages + 1);

                for (let i = start; i <= end; i++) {
                    html += `
                        <li class="page-item ${i === currentPage ? 'active' : ''}">
                            <a class="page-link" href="#">${i}</a>
                        </li>
                    `;
                }

                // Next & Last
                html += `
                    <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                        <a class="page-link" href="#" aria-label="Next">
                            <i class="fas fa-angle-right"></i>
                        </a>
                    </li>
                    <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                        <a class="page-link" href="#" aria-label="Last">
                            <i class="fas fa-angle-double-right"></i>
                        </a>
                    </li>
                `;

                pagination.innerHTML = html;
            }

            // Listen for clicks on any .view-booking buttons inside the table
            document.querySelector('#driversTable tbody').addEventListener('click', function (e) {
                const btn = e.target.closest('.view-btn');
                if (!btn) return;

                const bookingId = btn.getAttribute('data-id');
                if (!bookingId) return alert('Invalid booking ID');

                if(bookingId){
                    fetchBookingDetails(bookingId);
                }

                async function fetchBookingDetails(bookingId) {
                    console.log('Fetching details for booking ID:', bookingId); // This will show in the console

                try {
                    const response = await fetch(`get_booking.php?id=${bookingId}`);
                    console.log('Response received:', response);

                    if (!response.ok) {
                        console.error('Response was not OK:', response);
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }

                    const data = await response.json();
                    console.log('Data:', data);  // Log the response data

                    // Populate the modal with the fetched data
                    document.getElementById('vbid').textContent = data.bid || 'N/A';
                    document.getElementById('vuemail').textContent = data.uemail || 'N/A';
                    document.getElementById('vuphone').textContent = data.uphone || 'N/A';
                    document.getElementById('vpickupCity').textContent = data.pickupCity || 'N/A';
                    document.getElementById('vdeliveryCity').textContent = data.deliveryCity || 'N/A';
                    document.getElementById('vpickupDate').textContent = data.pickupDate || 'N/A';
                    document.getElementById('vpickupTime').textContent = data.pickupTime || 'N/A';
                    document.getElementById('vcargoType').textContent = data.cargoType || 'N/A';
                    document.getElementById('vcargoWeight').textContent = data.cargoWeight || 'N/A';
                    document.getElementById('vtruckType').textContent = data.truckType || 'N/A';
                    document.getElementById('vprice').textContent = `$${parseFloat(data.price).toFixed(2)}` || 'N/A';
                    document.getElementById('vstatus').textContent = data.status || 'N/A';
                    document.getElementById('vda').textContent = data.da || 'N/A';

                    console.log('Opening View Modal');

                    // Show the modal
                    document.getElementById('viewModal').classList.add('show');

                    console.log('Opening View Modal');
                } catch (error) {
                    console.error('Error fetching details:', error);
                }

                }
            });

            document.getElementById('closevModal').onclick = () => {
                console.log('close clicked');
                document.getElementById('viewModal').classList.remove('show');
            };


            
            // Open add driver modal
            function openAddDriverModal() {
                currentMode = 'add'; // Set mode to add
                modalTitle.textContent = 'Add New Driver';
                driverForm.reset();
                currentDriverId = null;
                driverModal.classList.add('show');
            }
            
            // Open edit driver modal
            function editDriver(driverId) {
                currentMode = 'edit'; // Set mode to edit
                modalTitle.textContent = 'Assign Booking';
                currentDriverId = driverId;

                // Hide form and show loader
                // driverForm.style.display = 'none';
                // formLoader.style.display = 'flex';
                document.getElementById('fs').style.display = 'block';
                driverModal.classList.add('show');

                const row = document.querySelector(`tr[data-id="${driverId}"]`);
                if (!row) {
                    alert('Driver not found.');
                    formLoader.style.display = 'none';
                    return;
                }

                // Use querySelectorAll to get <td> values
                const cells = row.querySelectorAll('td');

                const bid = cells[0]?.textContent.trim() || '';
                const daCell = row.querySelector('td.da');
                const da = daCell ? daCell.getAttribute('data-driver') : '';

                setTimeout(() => {
                    document.getElementById('bid').value = bid;
                    document.getElementById('da').value = da;

                    // formLoader.style.display = 'none';
                    // driverForm.style.display = 'block';
                }, 400);
            }

            
            // Close driver modal
            function closeDriverModal() {
                driverModal.classList.remove('show');
                setTimeout(() => {
                    driverForm.reset();
                    formLoader.style.display = 'none';
                    driverForm.style.display = 'block';
                }, 300);
            }
            
            // Save driver
            function saveDriver() {
                // Form validation
                if (!driverForm.checkValidity()) {
                    driverForm.reportValidity();
                    return;
                }
                
                // Show loader
                driverForm.style.display = 'none';
                formLoader.style.display = 'flex';

                if (currentMode === 'edit') {
                    // Simulate saving
                    setTimeout(() => {
                        const bid = document.getElementById('bid').value;
                        const da = document.getElementById('da').value;
                        
                            fetch('back_assdriver.php', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ bid, da })
                            })
                            .then(response => response.json())
                            .then(data => {
                                if(data.status === 'success'){
                                    showToast('success', 'Success', 'Driver assigned successfully');
                                }
                                else{
                                    showToast('error', 'error', 'Problem connecting server');
                                }
                            });
                            setTimeout(() => {
                                window.location.href = 'bookings.php';
                            }, 1500);
                            showToast('success', 'Success', 'Driver assigned successfully');
                            closeDriverModal();
                    }, 2000);
                } else {
                    // Simulate saving
                    setTimeout(() => {
                        showToast('error', 'error', 'Problem connecting server');
                    }, 2000);
                }             
                
            }
            
            // Open delete confirmation
            function openDeleteConfirmation(driverId) {
                currentDriverId = driverId;
                confirmDialog.classList.add('show');
                confirmDialog2.classList.add('show');
                
                // Set up confirm delete button
                confirmDeleteBtn.onclick = function() {
                    // Show toast with loading
                    showToast('info', 'Processing', 'Deleting driver...');
                    
                    // Simulate delete request
                    setTimeout(() => {
                        fetch('back_deldriver.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ currentDriverId })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if(data.status === 'success'){
                                showToast('success', 'Success', 'Driver deleted successfully');
                            }
                            else{
                                showToast('error', 'error', 'Problem connecting server');
                            }
                        });
                        setTimeout(() => {
                            confirmDialog.classList.remove('show');
                            confirmDialog2.classList.remove('show');
                            window.location.href = 'drivers.php';
                        }, 2000);
                    }, 2000);
                };
            }
            
            // Show toast notification
            function showToast(type, title, message) {
                const toastContainer = document.getElementById('toastContainer');
                const toast = document.createElement('div');
                toast.className = `toast ${type}`;
                
                toast.innerHTML = `
                    <div class="toast-icon">
                        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'times-circle' : 'info-circle'}"></i>
                    </div>
                    <div class="toast-content">
                        <div class="toast-title">${title}</div>
                        <div class="toast-message">${message}</div>
                    </div>
                `;
                
                toastContainer.appendChild(toast);
                
                // Remove after 3 seconds
                setTimeout(() => {
                    toast.style.animation = 'slideOut 0.3s ease forwards';
                    setTimeout(() => {
                        toast.remove();
                    }, 300);
                }, 3000);
            }
            
            // Initialize table
            updateTable();
        });
    </script>
</body>
</html>