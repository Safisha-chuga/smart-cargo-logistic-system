<?php
session_start();
include '../db_config.php';

if(!isset($_SESSION['d_id'])){
    session_abort();
    session_destroy();
    header("location: ../login.html");
}
else{
    $id = $_SESSION['d_id'];
    $a = mysqli_query($conn, "SELECT * FROM drivers WHERE id = '$id'");

    $row = mysqli_fetch_array($a);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Truck Booking System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Base Styles */
        :root {
            --primary: #5D5CDE;
            --secondary: #6C757D;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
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

        /* Dashboard Styles */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background-color: var(--card-bg);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--box-shadow);
            display: flex;
            align-items: center;
            transition: transform var(--transition-speed) ease, box-shadow var(--transition-speed) ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.5rem;
            color: white;
        }

        .stat-icon.bg-primary { background-color: var(--primary); }
        .stat-icon.bg-success { background-color: var(--success); }
        .stat-icon.bg-warning { background-color: var(--warning); }
        .stat-icon.bg-danger { background-color: var(--danger); }

        .stat-info h4 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            color: var(--text-color);
        }

        .stat-info p {
            margin: 0;
            color: var(--text-muted);
        }

        .chart-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .chart-card {
            background-color: var(--card-bg);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--box-shadow);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .chart-title {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .chart-actions select {
            padding: 0.375rem 1.75rem 0.375rem 0.75rem;
            font-size: 1rem;
            font-weight: 400;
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

        .chart-container {
            height: 300px;
        }

        .recent-bookings {
            background-color: var(--card-bg);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--box-shadow);
        }

        .recent-bookings-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .view-all {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .view-all:hover {
            text-decoration: underline;
        }

        .bookings-table {
            width: 100%;
            border-collapse: collapse;
        }

        .bookings-table th,
        .bookings-table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .bookings-table th {
            font-weight: 600;
            color: var(--text-muted);
            border-bottom: 2px solid var(--border-color);
        }

        .bookings-table tr:last-child td {
            border-bottom: none;
        }

        .bookings-table tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 50rem;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-completed {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success);
        }

        .status-intransit {
            background-color: rgba(93, 92, 222, 0.1);
            color: var(--primary);
        }

        .status-pending {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning);
        }

        .status-cancelled {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--danger);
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

            .chart-row {
                grid-template-columns: 1fr;
            }

            .bookings-table-container {
                overflow-x: auto;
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
                    <h1 class="page-title">Dashboard</h1>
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
                <!-- Stats Cards -->
                <section class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon bg-primary">
                            <i class="fas fa-truck"></i>
                        </div>
                        <div class="stat-info">
                            <h4>42</h4>
                            <p>Total Trucks</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon bg-success">
                            <i class="fas fa-truck-loading"></i>
                        </div>
                        <div class="stat-info">
                            <h4>28</h4>
                            <p>Available Trucks</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon bg-warning">
                            <i class="fas fa-road"></i>
                        </div>
                        <div class="stat-info">
                            <h4>14</h4>
                            <p>Trucks on Duty</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon bg-danger">
                            <i class="fas fa-tools"></i>
                        </div>
                        <div class="stat-info">
                            <h4>5</h4>
                            <p>Under Maintenance</p>
                        </div>
                    </div>
                </section>

                <!-- Charts -->
                <section class="chart-row">
                    <div class="chart-card">
                        <div class="chart-header">
                            <h2 class="chart-title">Booking Statistics</h2>
                            <div class="chart-actions">
                                <select id="bookingStatsSelect">
                                    <option value="weekly">Weekly</option>
                                    <option value="monthly" selected>Monthly</option>
                                    <option value="yearly">Yearly</option>
                                </select>
                            </div>
                        </div>
                        <div class="chart-container">
                            <canvas id="bookingStatsChart"></canvas>
                        </div>
                    </div>
                    <div class="chart-card">
                        <div class="chart-header">
                            <h2 class="chart-title">Revenue Analysis</h2>
                            <div class="chart-actions">
                                <select id="revenueChartSelect">
                                    <option value="weekly">Weekly</option>
                                    <option value="monthly" selected>Monthly</option>
                                    <option value="yearly">Yearly</option>
                                </select>
                            </div>
                        </div>
                        <div class="chart-container">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>
                </section>

                <!-- Recent Bookings -->
                <section class="recent-bookings">
                    <div class="recent-bookings-header">
                        <h2 class="chart-title">Recent Bookings</h2>
                        <a href="#" class="view-all">View All</a>
                    </div>
                    <div class="bookings-table-container">
                        <table class="bookings-table">
                            <thead>
                                <tr>
                                    <th>Booking ID</th>
                                    <th>Customer</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <th>Driver</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#BK8765</td>
                                    <td>Global Logistics Co.</td>
                                    <td>New York, NY</td>
                                    <td>Boston, MA</td>
                                    <td>Robert Johnson</td>
                                    <td>Oct 12, 2023</td>
                                    <td><span class="status-badge status-completed">Completed</span></td>
                                </tr>
                                <tr>
                                    <td>#BK8764</td>
                                    <td>Express Shipping Inc.</td>
                                    <td>Los Angeles, CA</td>
                                    <td>San Francisco, CA</td>
                                    <td>Michael Smith</td>
                                    <td>Oct 11, 2023</td>
                                    <td><span class="status-badge status-intransit">In Transit</span></td>
                                </tr>
                                <tr>
                                    <td>#BK8763</td>
                                    <td>Fast Delivery LLC</td>
                                    <td>Chicago, IL</td>
                                    <td>Detroit, MI</td>
                                    <td>John Williams</td>
                                    <td>Oct 11, 2023</td>
                                    <td><span class="status-badge status-intransit">In Transit</span></td>
                                </tr>
                                <tr>
                                    <td>#BK8762</td>
                                    <td>Premium Cargo Ltd.</td>
                                    <td>Miami, FL</td>
                                    <td>Atlanta, GA</td>
                                    <td>David Miller</td>
                                    <td>Oct 10, 2023</td>
                                    <td><span class="status-badge status-completed">Completed</span></td>
                                </tr>
                                <tr>
                                    <td>#BK8761</td>
                                    <td>Speedy Freight Co.</td>
                                    <td>Dallas, TX</td>
                                    <td>Houston, TX</td>
                                    <td>James Brown</td>
                                    <td>Oct 10, 2023</td>
                                    <td><span class="status-badge status-pending">Pending</span></td>
                                </tr>
                                <tr>
                                    <td>#BK8760</td>
                                    <td>Metro Shipping Services</td>
                                    <td>Seattle, WA</td>
                                    <td>Portland, OR</td>
                                    <td>Thomas Wilson</td>
                                    <td>Oct 9, 2023</td>
                                    <td><span class="status-badge status-cancelled">Cancelled</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle sidebar on mobile
            const menuToggle = document.getElementById('menuToggle');
            const sidebar = document.querySelector('.sidebar');
            
            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('open');
            });

            // User dropdown
            const userDropdown = document.getElementById('userDropdown');
            const dropdownMenu = userDropdown.querySelector('.dropdown-menu');
            
            userDropdown.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdownMenu.classList.toggle('show');
            });
            
            document.addEventListener('click', function() {
                dropdownMenu.classList.remove('show');
            });

            // Logout button
            document.getElementById('logoutBtn').addEventListener('click', function(e) {
                // e.preventDefault();
                // if (confirm('Are you sure you want to logout?')) {
                //     alert('Logging out...');
                //     // Redirect to login page in a real app
                // }
                window.location.href = 'logout.php';
            });

            // Create charts
            const bookingCtx = document.getElementById('bookingStatsChart').getContext('2d');
            const bookingChart = new Chart(bookingCtx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                        label: 'Bookings',
                        data: [65, 59, 80, 81, 56, 55, 40, 45, 60, 70, 65, 55],
                        backgroundColor: '#5D5CDE',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                display: true,
                                drawBorder: false
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            }
                        }
                    }
                }
            });

            const revenueCtx = document.getElementById('revenueChart').getContext('2d');
            const revenueChart = new Chart(revenueCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                        label: 'Revenue',
                        data: [12500, 19200, 15700, 16800, 14500, 18200, 21000, 22400, 24000, 19500, 23000, 26000],
                        borderColor: '#28a745',
                        backgroundColor: 'rgba(40, 167, 69, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                display: true,
                                drawBorder: false
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            }
                        }
                    }
                }
            });

            // Handle dropdown changes for charts
            document.getElementById('bookingStatsSelect').addEventListener('change', function() {
                // In a real app, you would fetch new data and update the chart
                alert('Changing booking stats to ' + this.value + ' view');
            });

            document.getElementById('revenueChartSelect').addEventListener('change', function() {
                // In a real app, you would fetch new data and update the chart
                alert('Changing revenue chart to ' + this.value + ' view');
            });
        });
    </script>
</body>
</html>