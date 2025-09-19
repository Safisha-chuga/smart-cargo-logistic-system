<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trucks - TruckEase</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4169E1;
            --secondary: #FF8C00;
            --light: #f8f9fa;
            --dark: #343a40;
            --success: #28a745;
            --danger: #dc3545;
            --warning: #ffc107;
            --info: #17a2b8;
            --white: #ffffff;
            --body-bg: #f5f5f5;
            --sidebar-width: 250px;
            --header-height: 70px;
            --border-radius: 8px;
            --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--body-bg);
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .layout-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--white);
            box-shadow: var(--box-shadow);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
            transition: var(--transition);
            z-index: 1000;
        }

        .sidebar-header {
            height: var(--header-height);
            display: flex;
            align-items: center;
            padding: 0 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo i {
            color: var(--secondary);
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-category {
            font-size: 12px;
            text-transform: uppercase;
            color: #999;
            padding: 12px 20px;
            letter-spacing: 1px;
            margin-top: 10px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--dark);
            text-decoration: none;
            transition: var(--transition);
            border-left: 3px solid transparent;
            position: relative;
        }

        .menu-item:hover, .menu-item.active {
            background-color: rgba(65, 105, 225, 0.1);
            color: var(--primary);
            border-left-color: var(--primary);
        }

        .menu-item i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .menu-badge {
            position: absolute;
            right: 20px;
            background-color: var(--danger);
            color: var(--white);
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 10px;
        }

        /* Header Styles */
        .main-content {
            flex-grow: 1;
            margin-left: var(--sidebar-width);
            transition: var(--transition);
        }

        .header {
            height: var(--header-height);
            background-color: var(--white);
            box-shadow: var(--box-shadow);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .toggle-sidebar {
            background: none;
            border: none;
            font-size: 20px;
            color: var(--dark);
            cursor: pointer;
            display: none;
        }

        .search-box {
            flex-grow: 1;
            margin: 0 30px;
            position: relative;
            max-width: 400px;
        }

        .search-box input {
            width: 100%;
            height: 40px;
            border-radius: var(--border-radius);
            border: 1px solid rgba(0, 0, 0, 0.1);
            padding: 0 40px 0 15px;
            font-size: 14px;
            transition: var(--transition);
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(65, 105, 225, 0.2);
        }

        .search-box i {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            color: #999;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .notification-bell {
            background: none;
            border: none;
            color: var(--dark);
            font-size: 20px;
            cursor: pointer;
            position: relative;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--danger);
            color: var(--white);
            font-size: 10px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-image {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 600;
        }

        .profile-name {
            font-weight: 600;
        }

        .profile-dropdown {
            position: relative;
            cursor: pointer;
        }

        .profile-dropdown i {
            margin-left: 5px;
            font-size: 12px;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background-color: var(--white);
            box-shadow: var(--box-shadow);
            border-radius: var(--border-radius);
            min-width: 180px;
            padding: 10px 0;
            margin-top: 10px;
            display: none;
            z-index: 1000;
            animation: fadeIn 0.3s ease;
        }

        .dropdown-menu.show {
            display: block;
        }

        .dropdown-item {
            padding: 8px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--dark);
            text-decoration: none;
            transition: var(--transition);
        }

        .dropdown-item:hover {
            background-color: rgba(0, 0, 0, 0.05);
            color: var(--primary);
        }

        .dropdown-divider {
            height: 1px;
            background-color: rgba(0, 0, 0, 0.1);
            margin: 5px 0;
        }

        /* Page Content */
        .page-content {
            padding: 30px;
        }

        .page-title {
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title h1 {
            font-size: 24px;
            font-weight: 600;
            color: var(--dark);
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
            color: #777;
        }

        .breadcrumb a {
            color: var(--primary);
            text-decoration: none;
        }

        /* Table Styles */
        .table-container {
            background-color: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 20px;
            overflow-x: auto;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-title {
            font-size: 18px;
            font-weight: 600;
        }

        .add-truck-btn {
            background-color: var(--primary);
            color: var(--white);
            border: none;
            padding: 10px 20px;
            border-radius: var(--border-radius);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: var(--transition);
        }

        .add-truck-btn:hover {
            background-color: #3050c0;
        }

        .table-filters {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .filter-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-label {
            font-weight: 500;
            color: #666;
        }

        .filter-select {
            height: 38px;
            border-radius: var(--border-radius);
            border: 1px solid rgba(0, 0, 0, 0.1);
            padding: 0 10px;
            font-size: 14px;
            min-width: 150px;
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--primary);
        }

        .table-search {
            position: relative;
            margin-left: auto;
        }

        .table-search input {
            height: 38px;
            border-radius: var(--border-radius);
            border: 1px solid rgba(0, 0, 0, 0.1);
            padding: 0 40px 0 15px;
            font-size: 14px;
            min-width: 250px;
        }

        .table-search input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(65, 105, 225, 0.2);
        }

        .table-search i {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            color: #999;
        }

        .trucks-table {
            width: 100%;
            border-collapse: collapse;
        }

        .trucks-table th, .trucks-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .trucks-table th {
            font-weight: 600;
            background-color: rgba(0, 0, 0, 0.02);
            position: relative;
            cursor: pointer;
        }

        .trucks-table th:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        .trucks-table th i {
            margin-left: 5px;
            font-size: 12px;
        }

        .trucks-table tbody tr {
            transition: var(--transition);
        }

        .trucks-table tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
            min-width: 100px;
        }

        .status-available {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success);
        }

        .status-on-duty {
            background-color: rgba(65, 105, 225, 0.1);
            color: var(--primary);
        }

        .status-maintenance {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--danger);
        }

        .status-reserved {
            background-color: rgba(255, 140, 0, 0.1);
            color: var(--secondary);
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .action-btn {
            background: none;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            font-size: 14px;
        }

        .view-btn {
            background-color: rgba(23, 162, 184, 0.1);
            color: var(--info);
        }

        .view-btn:hover {
            background-color: var(--info);
            color: var(--white);
        }

        .edit-btn {
            background-color: rgba(65, 105, 225, 0.1);
            color: var(--primary);
        }

        .edit-btn:hover {
            background-color: var(--primary);
            color: var(--white);
        }

        .delete-btn {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--danger);
        }

        .delete-btn:hover {
            background-color: var(--danger);
            color: var(--white);
        }

        /* Pagination */
        .table-pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }

        .page-info {
            color: #777;
            font-size: 14px;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .page-item {
            min-width: 32px;
            height: 32px;
            border-radius: var(--border-radius);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid rgba(0, 0, 0, 0.1);
            background-color: var(--white);
            color: var(--dark);
            font-size: 14px;
        }

        .page-item:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .page-item.active {
            background-color: var(--primary);
            color: var(--white);
            border-color: var(--primary);
        }

        .page-item.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Modal Styles */
        .modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1100;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
        }

        .modal-backdrop.show {
            opacity: 1;
            visibility: visible;
        }

        .modal {
            background-color: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            width: 100%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            transform: translateY(-20px);
            transition: transform 0.3s ease;
        }

        .modal-backdrop.show .modal {
            transform: translateY(0);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        .modal-title {
            font-size: 18px;
            font-weight: 600;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #999;
            transition: color 0.3s ease;
        }

        .modal-close:hover {
            color: var(--danger);
        }

        .modal-body {
            padding: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: var(--dark);
        }

        .form-control {
            width: 100%;
            height: 38px;
            padding: 8px 12px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: var(--border-radius);
            font-size: 14px;
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(65, 105, 225, 0.2);
        }

        select.form-control {
            appearance: none;
            padding-right: 30px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8' viewBox='0 0 8 8'%3E%3Cpath fill='%23343a40' d='M.727 2.5h6.546c.4 0 .6.5.3.8L4.3 6.8a.5.5 0 01-.6 0L.427 3.3c-.3-.3-.1-.8.3-.8z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-size: 10px 10px;
            background-position: right 12px center;
        }

        textarea.form-control {
            height: auto;
            min-height: 100px;
            resize: vertical;
        }

        .form-text {
            font-size: 12px;
            color: #777;
            margin-top: 5px;
        }

        .modal-footer {
            padding: 15px 20px;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn {
            padding: 8px 16px;
            border-radius: var(--border-radius);
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid transparent;
        }

        .btn-primary {
            background-color: var(--primary);
            color: var(--white);
        }

        .btn-primary:hover {
            background-color: #3050c0;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: var(--white);
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        /* Confirm Delete Modal */
        .confirm-delete-modal .modal-body {
            text-align: center;
            padding: 30px 20px;
        }

        .confirm-delete-modal .modal-icon {
            font-size: 50px;
            color: var(--danger);
            margin-bottom: 20px;
        }

        .confirm-delete-modal .modal-text {
            font-size: 18px;
            margin-bottom: 15px;
        }

        .confirm-delete-modal .modal-subtext {
            color: #777;
            margin-bottom: 25px;
        }

        .btn-danger {
            background-color: var(--danger);
            color: var(--white);
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .btn-light {
            background-color: #f8f9fa;
            color: #343a40;
        }

        .btn-light:hover {
            background-color: #e2e6ea;
        }

        /* Loading Spinner */
        .spinner-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1200;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
        }

        .spinner-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 3px solid rgba(65, 105, 225, 0.3);
            border-radius: 50%;
            border-top-color: var(--primary);
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .toggle-sidebar {
                display: block;
            }
            
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .search-box {
                display: none;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .page-content {
                padding: 20px;
            }
            
            .table-filters {
                flex-direction: column;
                gap: 10px;
            }
            
            .table-search {
                margin-left: 0;
            }
            
            .table-search input {
                min-width: 100%;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 5px;
            }
            
            .action-btn {
                width: 28px;
                height: 28px;
            }
        }

        @media (max-width: 576px) {
            .header {
                padding: 0 15px;
            }
            
            .profile-name {
                display: none;
            }
            
            .table-container {
                padding: 15px;
            }
            
            .page-title {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .table-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .add-truck-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="layout-container">
        <!-- Sidebar -->
        <?php include './sidebar.php'; ?>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <header class="header">
                <button class="toggle-sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="search-box">
                    <input type="text" placeholder="Search...">
                    <i class="fas fa-search"></i>
                </div>
                <div class="user-profile">
                    <button class="notification-bell">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">3</span>
                    </button>
                    <div class="profile-image">
                        JD
                    </div>
                    <div class="profile-dropdown">
                        <span class="profile-name">John Doe</span>
                        <i class="fas fa-chevron-down"></i>
                        <div class="dropdown-menu">
                            <a href="#" class="dropdown-item">
                                <i class="fas fa-user"></i>
                                <span>My Profile</span>
                            </a>
                            <a href="#" class="dropdown-item">
                                <i class="fas fa-cog"></i>
                                <span>Settings</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="login.html" class="dropdown-item">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="page-content">
                <div class="page-title">
                    <h1>Truck Management</h1>
                    <div class="breadcrumb">
                        <a href="dashboard.html">Home</a>
                        <span>/</span>
                        <span>Trucks</span>
                    </div>
                </div>

                <!-- Trucks Table -->
                <div class="table-container">
                    <div class="table-header">
                        <div class="table-title">Trucks List</div>
                        <button class="add-truck-btn" id="addTruckBtn">
                            <i class="fas fa-plus"></i>
                            <span>Add Truck</span>
                        </button>
                    </div>

                    <div class="table-filters">
                        <div class="filter-item">
                            <span class="filter-label">Status:</span>
                            <select class="filter-select" id="statusFilter">
                                <option value="all">All</option>
                                <option value="available">Available</option>
                                <option value="on-duty">On Duty</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="reserved">Reserved</option>
                            </select>
                        </div>
                        <div class="filter-item">
                            <span class="filter-label">Type:</span>
                            <select class="filter-select" id="typeFilter">
                                <option value="all">All</option>
                                <option value="flatbed">Flatbed</option>
                                <option value="refrigerated">Refrigerated</option>
                                <option value="tanker">Tanker</option>
                                <option value="box">Box Truck</option>
                                <option value="dump">Dump Truck</option>
                            </select>
                        </div>
                        <div class="table-search">
                            <input type="text" placeholder="Search trucks..." id="searchInput">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="trucks-table">
                            <thead>
                                <tr>
                                    <th data-sort="id">ID <i class="fas fa-sort"></i></th>
                                    <th data-sort="model">Model <i class="fas fa-sort"></i></th>
                                    <th data-sort="type">Type <i class="fas fa-sort"></i></th>
                                    <th data-sort="capacity">Capacity <i class="fas fa-sort"></i></th>
                                    <th data-sort="year">Year <i class="fas fa-sort"></i></th>
                                    <th data-sort="status">Status <i class="fas fa-sort"></i></th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="trucksTableBody">
                                <!-- Table data will be populated dynamically -->
                            </tbody>
                        </table>
                    </div>

                    <div class="table-pagination">
                        <div class="page-info">Showing <span id="startRecord">1</span> to <span id="endRecord">10</span> of <span id="totalRecords">48</span> trucks</div>
                        <div class="pagination" id="pagination">
                            <!-- Pagination will be generated dynamically -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Truck Modal -->
    <div class="modal-backdrop" id="truckModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Add New Truck</h3>
                <button class="modal-close" id="closeModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="truckForm">
                    <input type="hidden" id="truckId">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="truckModel">Truck Model</label>
                            <input type="text" class="form-control" id="truckModel" placeholder="e.g. Volvo FH16" required>
                        </div>
                        <div class="form-group">
                            <label for="truckType">Truck Type</label>
                            <select class="form-control" id="truckType" required>
                                <option value="">Select type</option>
                                <option value="flatbed">Flatbed</option>
                                <option value="refrigerated">Refrigerated</option>
                                <option value="tanker">Tanker</option>
                                <option value="box">Box Truck</option>
                                <option value="dump">Dump Truck</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="capacity">Capacity (tons)</label>
                            <input type="number" class="form-control" id="capacity" placeholder="e.g. 20" min="1" max="100" required>
                        </div>
                        <div class="form-group">
                            <label for="year">Manufacturing Year</label>
                            <input type="number" class="form-control" id="year" placeholder="e.g. 2020" min="1980" max="2023" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="licensePlate">License Plate</label>
                            <input type="text" class="form-control" id="licensePlate" placeholder="e.g. ABC-1234" required>
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-control" id="status" required>
                                <option value="">Select status</option>
                                <option value="available">Available</option>
                                <option value="on-duty">On Duty</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="reserved">Reserved</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea class="form-control" id="notes" rows="3" placeholder="Any additional information about the truck"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancelBtn">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveTruckBtn">Save Truck</button>
            </div>
        </div>
    </div>

    <!-- Confirm Delete Modal -->
    <div class="modal-backdrop confirm-delete-modal" id="confirmDeleteModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">Confirm Delete</h3>
                <button class="modal-close" id="closeDeleteModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="modal-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h4 class="modal-text">Are you sure you want to delete this truck?</h4>
                <p class="modal-subtext">This action cannot be undone.</p>
                <input type="hidden" id="deleteId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" id="cancelDeleteBtn">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>

    <!-- Loading Spinner -->
    <div class="spinner-overlay" id="loadingSpinner">
        <div class="spinner"></div>
    </div>

    <script>
        // Sample data for trucks
        const trucksData = [
            { id: 'T-001', model: 'Volvo FH16', type: 'Flatbed', capacity: 32, year: 2020, licensePlate: 'ABC-1234', status: 'available', notes: 'Regular maintenance performed on 15/10/2023' },
            { id: 'T-002', model: 'Mercedes Actros', type: 'Refrigerated', capacity: 25, year: 2021, licensePlate: 'DEF-5678', status: 'on-duty', notes: 'Currently assigned to long-haul route' },
            { id: 'T-003', model: 'Scania R-Series', type: 'Tanker', capacity: 40, year: 2019, licensePlate: 'GHI-9012', status: 'maintenance', notes: 'Engine overhaul in progress' },
            { id: 'T-004', model: 'MAN TGX', type: 'Box', capacity: 20, year: 2022, licensePlate: 'JKL-3456', status: 'available', notes: 'New addition to the fleet' },
            { id: 'T-005', model: 'DAF XF', type: 'Dump', capacity: 30, year: 2018, licensePlate: 'MNO-7890', status: 'reserved', notes: 'Reserved for construction project starting next week' },
            { id: 'T-006', model: 'Iveco Stralis', type: 'Flatbed', capacity: 28, year: 2020, licensePlate: 'PQR-1234', status: 'on-duty', notes: 'Currently on delivery route to Chicago' },
            { id: 'T-007', model: 'Kenworth T680', type: 'Refrigerated', capacity: 23, year: 2021, licensePlate: 'STU-5678', status: 'available', notes: 'Specialized for frozen goods transport' },
            { id: 'T-008', model: 'Peterbilt 579', type: 'Box', capacity: 18, year: 2019, licensePlate: 'VWX-9012', status: 'maintenance', notes: 'Scheduled for brake system inspection' },
            { id: 'T-009', model: 'Freightliner Cascadia', type: 'Tanker', capacity: 35, year: 2022, licensePlate: 'YZA-3456', status: 'on-duty', notes: 'Transporting liquid chemicals to Houston' },
            { id: 'T-010', model: 'Mack Anthem', type: 'Dump', capacity: 33, year: 2020, licensePlate: 'BCD-7890', status: 'available', notes: 'Recently serviced, ready for assignment' },
            { id: 'T-011', model: 'Volvo VNL', type: 'Flatbed', capacity: 30, year: 2018, licensePlate: 'EFG-1234', status: 'on-duty', notes: 'Delivering construction materials to Atlanta site' },
            { id: 'T-012', model: 'Mercedes Arocs', type: 'Dump', capacity: 38, year: 2021, licensePlate: 'HIJ-5678', status: 'available', notes: 'Heavy-duty model for mining operations' },
        ];

        // Generate additional truck data for pagination demonstration
        for (let i = 13; i <= 48; i++) {
            const types = ['Flatbed', 'Refrigerated', 'Tanker', 'Box', 'Dump'];
            const statuses = ['available', 'on-duty', 'maintenance', 'reserved'];
            const models = ['Volvo FH16', 'Mercedes Actros', 'Scania R-Series', 'MAN TGX', 'DAF XF', 'Iveco Stralis', 'Kenworth T680', 'Peterbilt 579', 'Freightliner Cascadia', 'Mack Anthem'];
            
            trucksData.push({
                id: `T-${i.toString().padStart(3, '0')}`,
                model: models[Math.floor(Math.random() * models.length)],
                type: types[Math.floor(Math.random() * types.length)],
                capacity: Math.floor(Math.random() * 30) + 15,
                year: Math.floor(Math.random() * 5) + 2018,
                licensePlate: `${String.fromCharCode(65 + Math.floor(Math.random() * 26))}${String.fromCharCode(65 + Math.floor(Math.random() * 26))}${String.fromCharCode(65 + Math.floor(Math.random() * 26))}-${Math.floor(Math.random() * 10000)}`,
                status: statuses[Math.floor(Math.random() * statuses.length)],
                notes: `Auto-generated truck data for demonstration`
            });
        }

        // Table and pagination variables
        let currentPage = 1;
        const recordsPerPage = 10;
        let filteredData = [...trucksData];
        let currentSort = { field: 'id', direction: 'asc' };

        // DOM elements
        const trucksTableBody = document.getElementById('trucksTableBody');
        const statusFilter = document.getElementById('statusFilter');
        const typeFilter = document.getElementById('typeFilter');
        const searchInput = document.getElementById('searchInput');
        const pagination = document.getElementById('pagination');
        const startRecord = document.getElementById('startRecord');
        const endRecord = document.getElementById('endRecord');
        const totalRecords = document.getElementById('totalRecords');

        // Modal elements
        const truckModal = document.getElementById('truckModal');
        const confirmDeleteModal = document.getElementById('confirmDeleteModal');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const modalTitle = document.getElementById('modalTitle');
        const truckForm = document.getElementById('truckForm');
        const truckId = document.getElementById('truckId');
        const truckModel = document.getElementById('truckModel');
        const truckType = document.getElementById('truckType');
        const capacity = document.getElementById('capacity');
        const year = document.getElementById('year');
        const licensePlate = document.getElementById('licensePlate');
        const status = document.getElementById('status');
        const notes = document.getElementById('notes');
        const saveTruckBtn = document.getElementById('saveTruckBtn');
        const deleteId = document.getElementById('deleteId');

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            // Initial data load
            applyFiltersAndSearch();
            
            // Event listeners for filter and search inputs
            statusFilter.addEventListener('change', applyFiltersAndSearch);
            typeFilter.addEventListener('change', applyFiltersAndSearch);
            searchInput.addEventListener('input', applyFiltersAndSearch);
            
            // Sort functionality for table headers
            document.querySelectorAll('.trucks-table th[data-sort]').forEach(th => {
                th.addEventListener('click', () => {
                    const field = th.getAttribute('data-sort');
                    const direction = currentSort.field === field && currentSort.direction === 'asc' ? 'desc' : 'asc';
                    
                    // Update sort state
                    currentSort = { field, direction };
                    
                    // Update UI to show sort direction
                    document.querySelectorAll('.trucks-table th i').forEach(icon => {
                        icon.className = 'fas fa-sort';
                    });
                    
                    const icon = th.querySelector('i');
                    icon.className = direction === 'asc' ? 'fas fa-sort-up' : 'fas fa-sort-down';
                    
                    // Apply sort and refresh table
                    applyFiltersAndSearch();
                });
            });
            
            // Add new truck button
            document.getElementById('addTruckBtn').addEventListener('click', () => {
                // Reset form
                truckForm.reset();
                truckId.value = '';
                modalTitle.textContent = 'Add New Truck';
                openModal(truckModal);
            });
            
            // Modal close buttons
            document.getElementById('closeModal').addEventListener('click', () => closeModal(truckModal));
            document.getElementById('cancelBtn').addEventListener('click', () => closeModal(truckModal));
            document.getElementById('closeDeleteModal').addEventListener('click', () => closeModal(confirmDeleteModal));
            document.getElementById('cancelDeleteBtn').addEventListener('click', () => closeModal(confirmDeleteModal));
            
            // Save truck button
            saveTruckBtn.addEventListener('click', saveTruck);
            
            // Confirm delete button
            document.getElementById('confirmDeleteBtn').addEventListener('click', deleteTruck);

            // Toggle sidebar on mobile
            document.querySelector('.toggle-sidebar').addEventListener('click', function() {
                document.querySelector('.sidebar').classList.toggle('show');
            });

            // Toggle dropdown menu
            document.querySelector('.profile-dropdown').addEventListener('click', function(e) {
                e.stopPropagation();
                document.querySelector('.dropdown-menu').classList.toggle('show');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function() {
                document.querySelector('.dropdown-menu').classList.remove('show');
            });
        });

        // Filter and search function
        function applyFiltersAndSearch() {
            const statusValue = statusFilter.value;
            const typeValue = typeFilter.value;
            const searchValue = searchInput.value.toLowerCase();
            
            // Apply filters
            filteredData = trucksData.filter(truck => {
                const statusMatch = statusValue === 'all' || truck.status === statusValue;
                const typeMatch = typeValue === 'all' || truck.type.toLowerCase().includes(typeValue);
                const searchMatch = 
                    truck.id.toLowerCase().includes(searchValue) ||
                    truck.model.toLowerCase().includes(searchValue) ||
                    truck.licensePlate.toLowerCase().includes(searchValue) ||
                    truck.notes.toLowerCase().includes(searchValue);
                
                return statusMatch && typeMatch && searchMatch;
            });
            
            // Apply sorting
            filteredData.sort((a, b) => {
                let valueA = a[currentSort.field];
                let valueB = b[currentSort.field];
                
                // Handle numeric values
                if (!isNaN(valueA)) {
                    valueA = Number(valueA);
                    valueB = Number(valueB);
                }
                
                if (valueA < valueB) {
                    return currentSort.direction === 'asc' ? -1 : 1;
                }
                if (valueA > valueB) {
                    return currentSort.direction === 'asc' ? 1 : -1;
                }
                return 0;
            });
            
            // Reset to first page when filtering
            currentPage = 1;
            
            // Update the table and pagination
            renderTable();
            renderPagination();
        }

        // Render table function
        function renderTable() {
            // Calculate pagination slice
            const start = (currentPage - 1) * recordsPerPage;
            const end = start + recordsPerPage;
            const paginatedData = filteredData.slice(start, end);
            
            // Clear table
            trucksTableBody.innerHTML = '';
            
            if (paginatedData.length === 0) {
                // Show no data message
                const noDataRow = document.createElement('tr');
                noDataRow.innerHTML = `<td colspan="7" style="text-align: center; padding: 20px;">No trucks found. Try adjusting your filters.</td>`;
                trucksTableBody.appendChild(noDataRow);
            } else {
                // Populate table with data
                paginatedData.forEach(truck => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${truck.id}</td>
                        <td>${truck.model}</td>
                        <td>${truck.type}</td>
                        <td>${truck.capacity} tons</td>
                        <td>${truck.year}</td>
                        <td>
                            <span class="status-badge status-${truck.status}">
                                ${truck.status.charAt(0).toUpperCase() + truck.status.slice(1).replace('-', ' ')}
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="action-btn view-btn" data-id="${truck.id}" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="action-btn edit-btn" data-id="${truck.id}" title="Edit Truck">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="action-btn delete-btn" data-id="${truck.id}" title="Delete Truck">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                    `;
                    trucksTableBody.appendChild(row);
                });
                
                // Add event listeners to action buttons
                document.querySelectorAll('.view-btn').forEach(btn => {
                    btn.addEventListener('click', () => viewTruck(btn.getAttribute('data-id')));
                });
                
                document.querySelectorAll('.edit-btn').forEach(btn => {
                    btn.addEventListener('click', () => editTruck(btn.getAttribute('data-id')));
                });
                
                document.querySelectorAll('.delete-btn').forEach(btn => {
                    btn.addEventListener('click', () => confirmDelete(btn.getAttribute('data-id')));
                });
            }
            
            // Update pagination info
            updatePaginationInfo();
        }

        // Render pagination function
        function renderPagination() {
            const totalPages = Math.ceil(filteredData.length / recordsPerPage);
            
            // Clear pagination
            pagination.innerHTML = '';
            
            // Previous button
            const prevItem = document.createElement('button');
            prevItem.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
            prevItem.innerHTML = '<i class="fas fa-chevron-left"></i>';
            
            if (currentPage > 1) {
                prevItem.addEventListener('click', () => {
                    currentPage--;
                    renderTable();
                    renderPagination();
                });
            }
            
            pagination.appendChild(prevItem);
            
            // Page numbers
            let startPage = Math.max(1, currentPage - 2);
            let endPage = Math.min(totalPages, startPage + 4);
            
            if (endPage - startPage < 4 && startPage > 1) {
                startPage = Math.max(1, endPage - 4);
            }
            
            for (let i = startPage; i <= endPage; i++) {
                const pageItem = document.createElement('button');
                pageItem.className = `page-item ${i === currentPage ? 'active' : ''}`;
                pageItem.textContent = i;
                
                if (i !== currentPage) {
                    pageItem.addEventListener('click', () => {
                        currentPage = i;
                        renderTable();
                        renderPagination();
                    });
                }
                
                pagination.appendChild(pageItem);
            }
            
            // Next button
            const nextItem = document.createElement('button');
            nextItem.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
            nextItem.innerHTML = '<i class="fas fa-chevron-right"></i>';
            
            if (currentPage < totalPages) {
                nextItem.addEventListener('click', () => {
                    currentPage++;
                    renderTable();
                    renderPagination();
                });
            }
            
            pagination.appendChild(nextItem);
        }

        // Update pagination info
        function updatePaginationInfo() {
            const total = filteredData.length;
            const start = total === 0 ? 0 : (currentPage - 1) * recordsPerPage + 1;
            const end = Math.min(start + recordsPerPage - 1, total);
            
            startRecord.textContent = start;
            endRecord.textContent = end;
            totalRecords.textContent = total;
        }

        // View truck details
        function viewTruck(id) {
            const truck = trucksData.find(t => t.id === id);
            if (!truck) return;
            
            // Populate form fields
            truckId.value = truck.id;
            truckModel.value = truck.model;
            truckType.value = truck.type.toLowerCase();
            capacity.value = truck.capacity;
            year.value = truck.year;
            licensePlate.value = truck.licensePlate;
            status.value = truck.status;
            notes.value = truck.notes;
            
            // Set readonly mode
            modalTitle.textContent = `Truck Details: ${truck.id}`;
            truckModel.disabled = true;
            truckType.disabled = true;
            capacity.disabled = true;
            year.disabled = true;
            licensePlate.disabled = true;
            status.disabled = true;
            notes.disabled = true;
            saveTruckBtn.style.display = 'none';
            
            // Open modal
            openModal(truckModal);
        }

        // Edit truck
        function editTruck(id) {
            const truck = trucksData.find(t => t.id === id);
            if (!truck) return;
            
            // Reset form state
            truckModel.disabled = false;
            truckType.disabled = false;
            capacity.disabled = false;
            year.disabled = false;
            licensePlate.disabled = false;
            status.disabled = false;
            notes.disabled = false;
            saveTruckBtn.style.display = 'block';
            
            // Populate form fields
            truckId.value = truck.id;
            truckModel.value = truck.model;
            truckType.value = truck.type.toLowerCase();
            capacity.value = truck.capacity;
            year.value = truck.year;
            licensePlate.value = truck.licensePlate;
            status.value = truck.status;
            notes.value = truck.notes;
            
            // Update modal title
            modalTitle.textContent = `Edit Truck: ${truck.id}`;
            
            // Open modal
            openModal(truckModal);
        }

        // Save truck function
        function saveTruck() {
            // Form validation
            if (!truckForm.checkValidity()) {
                truckForm.reportValidity();
                return;
            }
            
            // Show loading spinner
            loadingSpinner.classList.add('show');
            
            // Get form values
            const truckData = {
                id: truckId.value,
                model: truckModel.value,
                type: truckType.options[truckType.selectedIndex].text,
                capacity: parseInt(capacity.value),
                year: parseInt(year.value),
                licensePlate: licensePlate.value,
                status: status.value,
                notes: notes.value || 'No notes available'
            };
            
            // Simulate API call delay
            setTimeout(() => {
                if (truckData.id) {
                    // Update existing truck
                    const index = trucksData.findIndex(t => t.id === truckData.id);
                    if (index !== -1) {
                        trucksData[index] = truckData;
                    }
                } else {
                    // Create new truck
                    // Generate new ID
                    const maxId = Math.max(...trucksData.map(t => parseInt(t.id.replace('T-', ''))));
                    const newId = `T-${(maxId + 1).toString().padStart(3, '0')}`;
                    truckData.id = newId;
                    
                    // Add to data array
                    trucksData.unshift(truckData);
                }
                
                // Hide loading spinner and modal
                loadingSpinner.classList.remove('show');
                closeModal(truckModal);
                
                // Refresh table
                applyFiltersAndSearch();
                
                // Show success toast (simplified for demo)
                alert(truckData.id !== truckId.value ? 'Truck added successfully!' : 'Truck updated successfully!');
            }, 800);
        }

        // Confirm delete function
        function confirmDelete(id) {
            deleteId.value = id;
            openModal(confirmDeleteModal);
        }

        // Delete truck function
        function deleteTruck() {
            const id = deleteId.value;
            
            // Show loading spinner
            loadingSpinner.classList.add('show');
            
            // Simulate API call delay
            setTimeout(() => {
                // Find and remove truck from data
                const index = trucksData.findIndex(t => t.id === id);
                if (index !== -1) {
                    trucksData.splice(index, 1);
                }
                
                // Hide loading spinner and modal
                loadingSpinner.classList.remove('show');
                closeModal(confirmDeleteModal);
                
                // Refresh table
                applyFiltersAndSearch();
                
                // Show success toast (simplified for demo)
                alert('Truck deleted successfully!');
            }, 800);
        }

        // Helper functions for modals
        function openModal(modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(modal) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    </script>
</body>
</html>