<?php
session_start();
include '../db_config.php';

if(!isset($_SESSION['user_id'])){
    session_abort();
    session_destroy();
    header("location: ../login.html");
}
else{
    $id = $_SESSION['user_id'];
    $a = mysqli_query($conn, "SELECT * FROM users WHERE id = '$id'");

    $row = mysqli_fetch_array($a);

    $uemail = $row['email'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TruckEase - My Shipments</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header Styles */
        header {
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo img {
            height: 40px;
            margin-right: 10px;
        }

        .logo h1 {
            color: #005cb9;
            font-size: 24px;
            font-weight: 700;
        }

        .nav-links {
            display: flex;
            gap: 25px;
        }

        .nav-links a {
            color: #333;
            text-decoration: none;
            font-weight: 500;
            position: relative;
            padding: 5px 0;
        }

        .nav-links a:hover {
            color: #005cb9;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #005cb9;
            transition: width 0.3s;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .profile-menu {
            position: relative;
        }

        .profile-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 16px;
            color: #333;
        }

        .profile-btn img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }

        .dropdown-menu {
            position: absolute;
            top: 45px;
            right: 0;
            background-color: #fff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            width: 200px;
            z-index: 1000;
            display: none;
        }

        .dropdown-menu.active {
            display: block;
        }

        .dropdown-menu ul {
            list-style: none;
        }

        .dropdown-menu ul li {
            padding: 12px 20px;
            border-bottom: 1px solid #f1f1f1;
        }

        .dropdown-menu ul li:last-child {
            border-bottom: none;
        }

        .dropdown-menu ul li a {
            color: #333;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dropdown-menu ul li a:hover {
            color: #005cb9;
        }

        /* Shipments List Styles */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title h2 {
            font-size: 32px;
            color: #005cb9;
            margin-bottom: 10px;
        }

        .page-title p {
            color: #666;
        }

        .header-actions .btn {
            display: inline-block;
            background-color: #005cb9;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn:hover {
            background-color: #004a96;
            transform: translateY(-2px);
        }

        .shipments-container {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            margin-bottom: 40px;
        }

        .shipments-tabs {
            display: flex;
            border-bottom: 1px solid #e0e0e0;
            background-color: #f5f5f5;
        }

        .tab-item {
            padding: 15px 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            color: #666;
        }

        .tab-item.active {
            color: #005cb9;
            background-color: #fff;
        }

        .tab-item.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: #005cb9;
        }

        .tab-content {
            display: none;
            padding: 20px;
        }

        .tab-content.active {
            display: block;
        }

        .search-filter {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .search-input {
            flex: 1;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.3s;
        }

        .search-input:focus {
            border-color: #005cb9;
        }

        .filter-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            background-color: #f1f7ff;
            color: #005cb9;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .filter-btn:hover {
            background-color: #e0ebf9;
        }

        .shipments-table {
            width: 100%;
            border-collapse: collapse;
        }

        .shipments-table th {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #555;
            border-bottom: 2px solid #e0e0e0;
        }

        .shipments-table td {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
            color: #333;
        }

        .shipments-table tr:last-child td {
            border-bottom: none;
        }

        .shipments-table tr:hover {
            background-color: #f5f5f5;
        }

        .table-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-transit {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .status-delivered {
            background-color: #d4edda;
            color: #155724;
        }

        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }

        .table-actions {
            display: flex;
            gap: 10px;
        }

        .action-icon {
            width: 32px;
            height: 32px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            transition: all 0.3s;
            color: #555;
        }

        .action-icon:hover {
            background-color: #f1f1f1;
        }

        .action-icon.track {
            color: #005cb9;
        }

        .action-icon.view {
            color: #28a745;
        }

        .action-icon.delete {
            color: #dc3545;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .page-item {
            width: 40px;
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
        }

        .page-item:hover {
            background-color: #f1f7ff;
            color: #005cb9;
        }

        .page-item.active {
            background-color: #005cb9;
            color: white;
        }

        .page-item.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .empty-state {
            padding: 40px;
            text-align: center;
        }

        .empty-state-icon {
            font-size: 60px;
            color: #ccc;
            margin-bottom: 20px;
        }

        .empty-state-title {
            font-size: 24px;
            margin-bottom: 15px;
            color: #555;
        }

        .empty-state-text {
            color: #777;
            max-width: 500px;
            margin: 0 auto 20px;
        }

        /* Footer */
        footer {
            background-color: #333;
            color: #fff;
            padding: 40px 0 20px;
            margin-top: 60px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .footer-logo img {
            height: 40px;
            margin-right: 10px;
        }

        .footer-logo h2 {
            color: #fff;
            font-size: 24px;
        }

        .footer-contact p {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-links h3, .footer-newsletter h3 {
            font-size: 20px;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-links h3::after, .footer-newsletter h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background-color: #ff9a00;
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links ul li {
            margin-bottom: 10px;
        }

        .footer-links ul li a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links ul li a:hover {
            color: #ff9a00;
        }

        .newsletter-form {
            display: flex;
            margin-top: 20px;
        }

        .newsletter-form input {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 4px 0 0 4px;
            outline: none;
        }

        .newsletter-form button {
            background-color: #ff9a00;
            color: white;
            border: none;
            padding: 0 20px;
            border-radius: 0 4px 4px 0;
            cursor: pointer;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 14px;
            color: #bbb;
        }

        @media (max-width: 768px) {
            .topbar {
                padding: 15px 20px;
            }
            
            .nav-links {
                display: none;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .shipments-tabs {
                overflow-x: auto;
                white-space: nowrap;
                -webkit-overflow-scrolling: touch;
            }
            
            .tab-item {
                padding: 15px 15px;
            }
            
            .shipments-table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
                -webkit-overflow-scrolling: touch;
            }
        }


        /* Tab Styles */
        .tab-container {
            border-bottom: 1px solid #E5E7EB;
            margin-bottom: 1.5rem;
        }
        
        .tab-button {
            font-size: 14px;
            font-weight: 500;
            color: #6B7280;
            padding: 12px 16px;
            border-bottom: 2px solid transparent;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-right: 4px;
            background: none;
            border-top: none;
            border-left: none;
            border-right: none;
        }
        
        .tab-button:hover:not(.active) {
            color: #1E62D0;
        }
        
        .tab-button.active {
            color: #1E62D0;
            border-bottom-color: #1E62D0;
        }
        
        /* Table Styles */
        .table-container {
            border: 1px solid #E5E7EB;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            margin-bottom: 1.5rem;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table-header {
            background-color: #F9FAFB;
            font-weight: 500;
            color: #6B7280;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #E5E7EB;
        }
        
        .table-header th {
            padding: 12px 16px;
            text-align: left;
        }
        
        .table-row {
            border-bottom: 1px solid #E5E7EB;
        }
        
        .table-row:hover {
            background-color: #F9FAFB;
        }
        
        .table-row:last-child {
            border-bottom: none;
        }
        
        .table-cell {
            padding: 12px 16px;
            color: #374151;
            font-size: 14px;
        }
        
        .font-medium {
            font-weight: 500;
        }
        
        /* Status Badge Styles */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }
        
        .status-badge.delivered {
            background-color: #DCFCE7;
            color: #166534;
        }
        
        .status-badge.cancelled {
            background-color: #FFEBEE;
            color: #B91C1C;
        }
        
        .status-badge.active {
            background-color: #E6F0FF;
            color: #1E62D0;
        }
        
        .status-badge.pending {
            background-color: #FEF3C7;
            color: #92400E;
        }
        
        /* Action Button Styles */
        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            color: #6B7280;
            border-radius: 4px;
            transition: all 0.2s ease;
            background: none;
            border: none;
            cursor: pointer;
        }
        
        .action-button:hover {
            color: #1E62D0;
            background-color: #E6F0FF;
        }
        
        /* Form Control Styles */
        .form-control {
            display: block;
            width: 100%;
            padding: 0.5rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            color: #374151;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #D1D5DB;
            border-radius: 0.375rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
            min-width: 300px;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #1E62D0;
            box-shadow: 0 0 0 3px rgba(30, 98, 208, 0.1);
        }
        
        .form-control-icon {
            position: relative;
        }
        
        .form-control-icon i {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9CA3AF;
        }
        
        .form-control-icon input {
            padding-left: 2.5rem;
        }
        
        .entries-selection {
            display: flex;
            align-items: center;
            color: #6B7280;
            font-size: 14px;
        }
        
        .entries-select {
            margin: 0 0.5rem;
            padding: 0.25rem 0.5rem;
            border: 1px solid #D1D5DB;
            border-radius: 0.25rem;
            background-color: white;
            cursor: pointer;
            font-size: 14px;
            color: #374151;
            min-width: 60px;
        }
        
        .entries-select:focus {
            outline: none;
            border-color: #1E62D0;
            box-shadow: 0 0 0 2px rgba(30, 98, 208, 0.2);
        }
        
        /* Pagination Styles */
        .pagination-container {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .pagination-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            margin: 0 2px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            background: none;
            transition: all 0.2s ease;
            color: #6B7280;
        }
        
        .pagination-button.active {
            background-color: #1E62D0;
            color: white;
        }
        
        .pagination-button:not(.active):not(.disabled):hover {
            background-color: #F3F4F6;
        }
        
        .pagination-button.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }
        
        .pagination-ellipsis {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 32px;
            padding: 0 4px;
            color: #6B7280;
        }
        
        /* Tab content visibility */
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        /* Critical fix: By default, all data rows are hidden */
        tr.data-row {
            display: none !important;
        }
        
        /* Only rows with .visible class are shown */
        tr.data-row.visible {
            display: table-row !important;
        }
        
        /* No results message */
        .no-results {
            display: none;
        }
        
        .no-results.visible {
            display: table-row;
        }
        
        .text-center {
            text-align: center;
        }
        
        /* Responsive Styles */
        @media (max-width: 768px) {
            .desktop-nav {
                display: none;
            }
            
            .flex-col-mobile {
                flex-direction: column;
            }
            
            .items-start-mobile {
                align-items: flex-start;
            }
            
            .w-full-mobile {
                width: 100%;
            }
            
            .mb-4-mobile {
                margin-bottom: 1rem;
            }
        }
                /* Typography */
                h1 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1F2937;
        }
        
        p {
            color: #6B7280;
        }
        
        /* Layout */
        .flex {
            display: flex;
        }
        
        .items-center {
            align-items: center;
        }
        
        .justify-between {
            justify-content: space-between;
        }
        
        .justify-end {
            justify-content: flex-end;
        }
        
        .flex-wrap {
            flex-wrap: wrap;
        }
        
        .gap-4 {
            gap: 1rem;
        }
        
        .space-x-2 > * + * {
            margin-left: 0.5rem;
        }
        
        .space-x-4 > * + * {
            margin-left: 1rem;
        }
        
        .space-x-8 > * + * {
            margin-left: 2rem;
        }
        
        .mr-1 {
            margin-right: 0.25rem;
        }
        
        .mr-2 {
            margin-right: 0.5rem;
        }
        
        .mr-3 {
            margin-right: 0.75rem;
        }
        
        .mr-10 {
            margin-right: 2.5rem;
        }
        
        .mb-2 {
            margin-bottom: 0.5rem;
        }
        
        .mb-4 {
            margin-bottom: 1rem;
        }
        
        .mb-6 {
            margin-bottom: 1.5rem;
        }
        
        .ml-2 {
            margin-left: 0.5rem;
        }
        
        .ml-4 {
            margin-left: 1rem;
        }
        
        .px-2 {
            padding-left: 0.5rem;
            padding-right: 0.5rem;
        }
        
        .px-3 {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }
        
        .px-4 {
            padding-left: 1rem;
            padding-right: 1rem;
        }
        
        .py-1 {
            padding-top: 0.25rem;
            padding-bottom: 0.25rem;
        }
        
        .py-2 {
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
        }
        
        .py-3 {
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }
        
        .py-4 {
            padding-top: 1rem;
            padding-bottom: 1rem;
        }
        
        .py-8 {
            padding-top: 2rem;
            padding-bottom: 2rem;
        }
        
        .pb-2 {
            padding-bottom: 0.5rem;
        }
        
        .pl-10 {
            padding-left: 2.5rem;
        }
    </style>
</head>
<body>
<?php include './nav.php'; ?>

    <main class="container">
        <div class="page-header">
            <div class="page-title">
                <h2>My Shipments</h2>
                <p>View and manage all your shipments in one place</p>
            </div>
            <div class="header-actions">
                <a href="booking.php" class="btn">
                    <i class="fas fa-plus"></i> Book New Shipment
                </a>
            </div>
        </div>

        <!-- Tabs -->
        <div class="tab-container">
            <div class="flex">
                <button class="tab-button" data-tab="pending">Pending</button>
                <button class="tab-button" data-tab="active">Active</button>
                <button class="tab-button" data-tab="completed">Completed</button>
                <button class="tab-button active" data-tab="all">All Shipments</button>
            </div>
        </div>
        
        <!-- Search, Filter and Entries -->
        <div class="flex flex-wrap justify-between mb-6 gap-4">
            <div class="entries-selection">
                <span>Show</span>
                <select id="entries-select" class="entries-select">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="20">20</option>
                </select>
                <span>entries</span>
            </div>
            
            <div class="flex space-x-4">
                <div class="form-control-icon">
                    <input type="text" id="search-input" placeholder="Search completed shipments..." class="form-control">
                    <i class="fas fa-search"></i>
                </div>
            </div>
        </div>
        
        <!-- Tab content -->
        <div id="all-tab" class="tab-content">
            <!-- Table -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr class="table-header">
                            <th>Tracking ID</th>
                            <th>Route</th>
                            <th>Truck Type</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="all-tbody">
                        <tr class="table-row no-results" id="all-no-results">
                            <td colspan="6" class="table-cell text-center">No shipments found</td>
                        </tr>
                        <?php
                            $bk = mysqli_query($conn, "SELECT * FROM bookings WHERE uemail = '$uemail'");

                            while($bkd = mysqli_fetch_array($bk)){
                                echo "
                                    <tr class='table-row data-row all-row' data-page='1'>
                                        <td class='table-cell font-medium'>". $bkd['bid'] ."</td>
                                        <td class='table-cell'>". $bkd['pickupCity'] . " to " . $bkd["deliveryCity"] ."</td>
                                        <td class='table-cell'>". $bkd['truckType'] ."</td>
                                        <td class='table-cell'>". $bkd['pickupDate'] ."</td>
                                        <td class='table-cell'>
                                            <span class='status-badge ". $bkd['status'] ."'>". $bkd['status'] ."</span>
                                        </td>
                                        <td class='table-cell'>
                                            <button class='action-button mr-3' title='View Location' onclick='track(\"" . $bkd['bid'] . "\")'>
                                                <i class='fas fa-map-marker-alt'></i>
                                            </button>
                                            <button class='action-button' title='View Details'>
                                                <i class='fas fa-eye'></i>
                                            </button>
                                        </td>
                                    </tr>
                                ";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div id="completed-tab" class="tab-content active">
            <!-- Table -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr class="table-header">
                            <th>Tracking ID</th>
                            <th>Route</th>
                            <th>Truck Type</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="completed-tbody">
                        <tr class="table-row no-results" id="completed-no-results">
                            <td colspan="6" class="table-cell text-center">No shipments found</td>
                        </tr>
                        <?php
                            $bk = mysqli_query($conn, "SELECT * FROM bookings WHERE uemail = '$uemail' and status = 'delivered'");

                            while($bkd = mysqli_fetch_array($bk)){
                                echo "
                                    <tr class='table-row data-row completed-row' data-page='1'>
                                        <td class='table-cell font-medium'>". $bkd['bid'] ."</td>
                                        <td class='table-cell'>". $bkd['pickupCity'] . " to " . $bkd["deliveryCity"] ."</td>
                                        <td class='table-cell'>". $bkd['truckType'] ."</td>
                                        <td class='table-cell'>". $bkd['pickupDate'] ."</td>
                                        <td class='table-cell'>
                                            <span class='status-badge delivered'>". $bkd['status'] ."</span>
                                        </td>
                                        <td class='table-cell'>
                                            <button class='action-button mr-3' title='View Location'>
                                                <i class='fas fa-map-marker-alt'></i>
                                            </button>
                                            <button class='action-button' title='View Details'>
                                                <i class='fas fa-eye'></i>
                                            </button>
                                        </td>
                                    </tr>
                                ";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div id="active-tab" class="tab-content">
            <!-- Table -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr class="table-header">
                            <th>Tracking ID</th>
                            <th>Route</th>
                            <th>Truck Type</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="active-tbody">
                        <tr class="table-row no-results" id="active-no-results">
                            <td colspan="6" class="table-cell text-center">No shipments found</td>
                        </tr>
                        <?php
                            $bk = mysqli_query($conn, "SELECT * FROM bookings WHERE uemail = '$uemail' and status = 'active'");

                            while($bkd = mysqli_fetch_array($bk)){
                                echo "
                                    <tr class='table-row data-row active-row' data-page='1'>
                                        <td class='table-cell font-medium'>". $bkd['bid'] ."</td>
                                        <td class='table-cell'>". $bkd['pickupCity'] . " to " . $bkd["deliveryCity"] ."</td>
                                        <td class='table-cell'>". $bkd['truckType'] ."</td>
                                        <td class='table-cell'>". $bkd['pickupDate'] ."</td>
                                        <td class='table-cell'>
                                            <span class='status-badge active'>". $bkd['status'] ."</span>
                                        </td>
                                        <td class='table-cell'>
                                            <button class='action-button mr-3' title='View Location'>
                                                <i class='fas fa-map-marker-alt'></i>
                                            </button>
                                            <button class='action-button' title='View Details'>
                                                <i class='fas fa-eye'></i>
                                            </button>
                                        </td>
                                    </tr>
                                ";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div id="pending-tab" class="tab-content">
            <!-- Table -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr class="table-header">
                            <th>Tracking ID</th>
                            <th>Route</th>
                            <th>Truck Type</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="pending-tbody">
                        <tr class="table-row no-results" id="pending-no-results">
                            <td colspan="6" class="table-cell text-center">No shipments found</td>
                        </tr>
                        <?php
                            $bk = mysqli_query($conn, "SELECT * FROM bookings WHERE uemail = '$uemail' and status = 'pending'");

                            while($bkd = mysqli_fetch_array($bk)){
                                echo "
                                    <tr class='table-row data-row pending-row' data-page='1'>
                                        <td class='table-cell font-medium'>". $bkd['bid'] ."</td>
                                        <td class='table-cell'>". $bkd['pickupCity'] . " to " . $bkd["deliveryCity"] ."</td>
                                        <td class='table-cell'>". $bkd['truckType'] ."</td>
                                        <td class='table-cell'>". $bkd['pickupDate'] ."</td>
                                        <td class='table-cell'>
                                            <span class='status-badge pending'>". $bkd['status'] ."</span>
                                        </td>
                                        <td class='table-cell'>
                                            <button class='action-button mr-3' title='View Location'>
                                                <i class='fas fa-map-marker-alt'></i>
                                            </button>
                                            <button class='action-button' title='View Details'>
                                                <i class='fas fa-eye'></i>
                                            </button>
                                        </td>
                                    </tr>
                                ";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Pagination -->
        <div class="flex flex-wrap justify-between items-center">
            <div id="table-info" style="font-size: 0.875rem; color: #6B7280; margin-bottom: 1rem;">
                Showing <span id="showing-start" style="font-weight: 500;">1</span> to <span id="showing-end" style="font-weight: 500;">5</span> of <span id="total-entries" style="font-weight: 500;">7</span> entries
            </div>
            
            <div class="pagination-container" id="pagination-container">
                <!-- Pagination will be generated by JS -->
            </div>
        </div>
    </div>

    <script>
        function track(bid) {
                // Perform the redirection using the bid parameter
                window.location.href = "dashboard.php?bid=" + bid;
            }
        document.addEventListener('DOMContentLoaded', function() {
            // Variables to track current state
            let currentTab = 'completed';
            let currentPage = 1;
            let entriesPerPage = 10;
            
            // Elements
            const tabButtons = document.querySelectorAll('.tab-button');
            const tabContents = document.querySelectorAll('.tab-content');
            const entriesSelect = document.getElementById('entries-select');
            const searchInput = document.getElementById('search-input');
            const paginationContainer = document.getElementById('pagination-container');
            const showingStart = document.getElementById('showing-start');
            const showingEnd = document.getElementById('showing-end');
            const totalEntries = document.getElementById('total-entries');
            
            // Function to count visible rows in current tab
            function countVisibleRows() {
                const rows = document.querySelectorAll(`.${currentTab}-row`);
                let count = 0;
                
                // If searching, count only matching rows
                const searchTerm = searchInput.value.toLowerCase();
                if (searchTerm.length > 0) {
                    rows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        if (text.includes(searchTerm)) {
                            count++;
                        }
                    });
                } else {
                    count = rows.length;
                }
                
                return count;
            }
            
            // Function to update pagination based on current tab and entries per page
            function updatePagination() {
                // Clear existing pagination
                paginationContainer.innerHTML = '';
                
                // Get row count for current tab
                const totalRows = countVisibleRows();
                const totalPages = Math.max(1, Math.ceil(totalRows / entriesPerPage));
                
                // If current page is beyond total pages, reset to first page
                if (currentPage > totalPages) {
                    currentPage = 1;
                }
                
                // Add previous button
                const prevButton = document.createElement('button');
                prevButton.className = `pagination-button ${currentPage === 1 ? 'disabled' : ''}`;
                prevButton.setAttribute('aria-label', 'Previous page');
                prevButton.innerHTML = '<i class="fas fa-chevron-left"></i>';
                prevButton.addEventListener('click', function() {
                    if (currentPage > 1) {
                        goToPage(currentPage - 1);
                    }
                });
                paginationContainer.appendChild(prevButton);
                
                // Max number of page buttons to show
                const maxButtons = 5;
                let startPage = Math.max(1, currentPage - Math.floor(maxButtons / 2));
                let endPage = Math.min(totalPages, startPage + maxButtons - 1);
                
                if (endPage - startPage + 1 < maxButtons) {
                    startPage = Math.max(1, endPage - maxButtons + 1);
                }
                
                // First page button (if needed)
                if (startPage > 1) {
                    const firstButton = document.createElement('button');
                    firstButton.className = 'pagination-button';
                    firstButton.textContent = '1';
                    firstButton.addEventListener('click', function() {
                        goToPage(1);
                    });
                    paginationContainer.appendChild(firstButton);
                    
                    // Add ellipsis if needed
                    if (startPage > 2) {
                        const ellipsis = document.createElement('span');
                        ellipsis.className = 'pagination-ellipsis';
                        ellipsis.textContent = '...';
                        paginationContainer.appendChild(ellipsis);
                    }
                }
                
                // Page buttons
                for (let i = startPage; i <= endPage; i++) {
                    const pageButton = document.createElement('button');
                    pageButton.className = `pagination-button ${i === currentPage ? 'active' : ''}`;
                    pageButton.textContent = i;
                    pageButton.addEventListener('click', function() {
                        goToPage(i);
                    });
                    paginationContainer.appendChild(pageButton);
                }
                
                // Last page button (if needed)
                if (endPage < totalPages) {
                    // Add ellipsis if needed
                    if (endPage < totalPages - 1) {
                        const ellipsis = document.createElement('span');
                        ellipsis.className = 'pagination-ellipsis';
                        ellipsis.textContent = '...';
                        paginationContainer.appendChild(ellipsis);
                    }
                    
                    const lastButton = document.createElement('button');
                    lastButton.className = 'pagination-button';
                    lastButton.textContent = totalPages;
                    lastButton.addEventListener('click', function() {
                        goToPage(totalPages);
                    });
                    paginationContainer.appendChild(lastButton);
                }
                
                // Add next button
                const nextButton = document.createElement('button');
                nextButton.className = `pagination-button ${currentPage === totalPages ? 'disabled' : ''}`;
                nextButton.setAttribute('aria-label', 'Next page');
                nextButton.innerHTML = '<i class="fas fa-chevron-right"></i>';
                nextButton.addEventListener('click', function() {
                    if (currentPage < totalPages) {
                        goToPage(currentPage + 1);
                    }
                });
                paginationContainer.appendChild(nextButton);
            }
            
            // Function to go to a specific page
            function goToPage(page) {
                currentPage = page;
                updateTable();
                updatePagination();
            }
            
            // Function to update table based on current tab, page, entries per page, and search
            function updateTable() {
                // Get all rows for current tab
                const allRows = document.querySelectorAll(`.${currentTab}-row`);
                const tbody = document.getElementById(`${currentTab}-tbody`);
                const noResults = document.getElementById(`${currentTab}-no-results`);
                
                // Initially hide all rows and the "no results" message
                allRows.forEach(row => row.classList.remove('visible'));
                noResults.classList.remove('visible');
                
                // Filter rows based on search term
                const searchTerm = searchInput.value.toLowerCase();
                const filteredRows = [];
                
                allRows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (searchTerm.length === 0 || text.includes(searchTerm)) {
                        filteredRows.push(row);
                    }
                });
                
                // If no rows match, show the "no results" message
                if (filteredRows.length === 0) {
                    noResults.classList.add('visible');
                    
                    // Update showing text for no results
                    showingStart.textContent = '0';
                    showingEnd.textContent = '0';
                    totalEntries.textContent = '0';
                    
                    return;
                }
                
                // Show rows for current page based on entries per page
                const start = (currentPage - 1) * entriesPerPage;
                const end = Math.min(start + entriesPerPage, filteredRows.length);
                
                for (let i = start; i < end; i++) {
                    filteredRows[i].classList.add('visible');
                }
                
                // Update showing text
                showingStart.textContent = filteredRows.length > 0 ? start + 1 : 0;
                showingEnd.textContent = end;
                totalEntries.textContent = filteredRows.length;
            }
            
            // Initialize tab functionality
            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    // Update active tab button
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    button.classList.add('active');
                    
                    // Show corresponding tab content
                    const tabName = button.getAttribute('data-tab');
                    currentTab = tabName;
                    
                    tabContents.forEach(content => content.classList.remove('active'));
                    document.getElementById(`${tabName}-tab`).classList.add('active');
                    
                    // Update search placeholder text
                    searchInput.placeholder = `Search ${tabName} shipments...`;
                    
                    // Reset to first page when changing tabs
                    currentPage = 1;
                    
                    // Update table and pagination
                    updateTable();
                    updatePagination();
                });
            });
            
            // Initialize entries selection
            entriesSelect.addEventListener('change', function() {
                entriesPerPage = parseInt(this.value);
                currentPage = 1; // Reset to first page
                updateTable();
                updatePagination();
            });
            
            // Initialize search functionality
            searchInput.addEventListener('input', function() {
                currentPage = 1; // Reset to first page when searching
                updateTable();
                updatePagination();
            });
            
            // Initial setup - show first page of completed tab
            updateTable();
            updatePagination();
        });
    </script>
</body>
</html>