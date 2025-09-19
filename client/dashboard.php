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
    <title>TruckEase - Track Shipment</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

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

        /* Tracking Page Styles */
        .page-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .page-header h2 {
            font-size: 32px;
            color: #005cb9;
            margin-bottom: 10px;
        }

        .page-header p {
            color: #666;
            max-width: 700px;
            margin: 0 auto;
        }

        .tracking-form {
            display: flex;
            gap: 15px;
            margin: 0 auto 40px;
            max-width: 700px;
        }

        .tracking-input {
            flex: 1;
            padding: 15px 20px;
            border: 2px solid #ddd;
            border-radius: 50px;
            font-size: 16px;
            outline: none;
            transition: all 0.3s;
        }

        .tracking-input:focus {
            border-color: #005cb9;
        }

        .tracking-btn {
            background-color: #005cb9;
            color: white;
            border: none;
            border-radius: 50px;
            padding: 0 30px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .tracking-btn:hover {
            background-color: #004a96;
            transform: translateY(-2px);
        }

        .tracking-container {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 40px;
            overflow: hidden;
            display: none;
        }

        .tracking-container.active {
            display: block;
        }

        .tracking-header {
            background-color: #f1f7ff;
            padding: 20px;
            border-bottom: 1px solid #e0e0e0;
        }

        .tracking-id {
            font-weight: 700;
            font-size: 18px;
            color: #005cb9;
            margin-bottom: 5px;
        }

        .tracking-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 10px;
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

        .tracking-info {
            display: flex;
            gap: 15px;
        }

        .tracking-info-item {
            flex: 1;
        }

        .info-label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }

        .info-value {
            font-weight: 600;
        }

        .tracking-map-container {
            padding: 20px;
            height: 400px;
            border-bottom: 1px solid #e0e0e0;
        }

        .tracking-map {
            width: 100%;
            height: 100%;
            background-color: #f8f9fa;
            border-radius: 10px;
            overflow: hidden;
        }

        .tracking-details {
            display: flex;
            border-bottom: 1px solid #e0e0e0;
        }

        .tracking-timeline {
            flex: 2;
            padding: 20px;
            border-right: 1px solid #e0e0e0;
        }

        .tracking-sidebar {
            flex: 1;
            padding: 20px;
        }

        .timeline-title, .sidebar-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #005cb9;
            padding-bottom: 10px;
            border-bottom: 1px solid #e0e0e0;
        }

        .timeline-events1 {
            position: relative;
            padding-left: 30px;
            visibility: hidden;
        }

        .timeline-events1::before {
            content: '';
            position: absolute;
            top: 0;
            left: 10px;
            height: 100%;
            width: 2px;
            background-color: #e0e0e0;
        }

        .timeline-events2 {
            position: relative;
            padding-left: 30px;
            visibility: hidden;
        }

        .timeline-events2::before {
            content: '';
            position: absolute;
            top: 0;
            left: 10px;
            height: 100%;
            width: 2px;
            background-color: #e0e0e0;
        }

        .timeline-events3 {
            position: relative;
            padding-left: 30px;
            visibility: hidden;
        }

        .timeline-events3::before {
            content: '';
            position: absolute;
            top: 0;
            left: 10px;
            height: 100%;
            width: 2px;
            background-color: #e0e0e0;
        }

        .timeline-event {
            position: relative;
            margin-bottom: 25px;
        }

        .timeline-event:last-child {
            margin-bottom: 0;
        }

        .event-dot {
            position: absolute;
            top: 0;
            left: -30px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background-color: #fff;
            border: 2px solid #e0e0e0;
            z-index: 2;
        }

        .timeline-events1.active{
            visibility: visible;
        }
        .timeline-events2.active{
            visibility: visible;
        }
        .timeline-events3.active{
            visibility: visible;
        }

        .timeline-event.active .event-dot {
            background-color: #005cb9;
            border-color: #005cb9;
        }

        .event-time {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }

        .event-title {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .event-description {
            font-size: 14px;
            color: #666;
        }

        .shipment-info {
            margin-bottom: 25px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #e0e0e0;
            font-size: 14px;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .row-label {
            color: #666;
        }

        .row-value {
            font-weight: 500;
        }

        .tracking-actions {
            padding: 20px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .action-btn {
            flex: 1;
            min-width: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px 15px;
            border-radius: 8px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: #005cb9;
            color: white;
        }

        .btn-secondary {
            background-color: #f1f7ff;
            color: #005cb9;
        }

        .btn-primary:hover {
            background-color: #004a96;
        }

        .btn-secondary:hover {
            background-color: #e0ebf9;
        }

        .action-btn i {
            font-size: 16px;
        }

        .not-found-container {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 40px;
            text-align: center;
            margin-bottom: 40px;
            display: none;
        }

        .not-found-container.active {
            display: block;
        }

        .not-found-icon {
            width: 80px;
            height: 80px;
            background-color: #feeeed;
            color: #dc3545;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px;
            font-size: 40px;
        }

        .not-found-title {
            font-size: 24px;
            margin-bottom: 15px;
            color: #333;
        }

        .not-found-text {
            color: #666;
            max-width: 600px;
            margin: 0 auto 20px;
        }

        .chatbox {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-top: 20px;
            overflow: hidden;
        }

        .chatbox-header {
            background-color: #005cb9;
            color: white;
            padding: 15px 20px;
            font-weight: 600;
        }

        .chat-messages {
            height: 200px;
            padding: 15px;
            overflow-y: auto;
        }

        .message {
            max-width: 80%;
            margin-bottom: 15px;
            padding: 10px 15px;
            border-radius: 10px;
            position: relative;
        }

        .message-received {
            background-color: #f1f1f1;
            margin-right: auto;
            border-bottom-left-radius: 0;
        }

        .message-sent {
            background-color: #e1f5fe;
            margin-left: auto;
            border-bottom-right-radius: 0;
        }

        .message-time {
            display: block;
            font-size: 11px;
            color: #888;
            margin-top: 5px;
            text-align: right;
        }

        .chat-input {
            display: flex;
            padding: 10px;
            border-top: 1px solid #eee;
        }

        .chat-input input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 20px;
            margin-right: 10px;
            outline: none;
        }

        .chat-input button {
            background-color: #005cb9;
            color: white;
            border: none;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .chat-input button:hover {
            background-color: #004a96;
        }

        /* Loader */
        .loader-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 300px;
        }

        .loader {
            width: 48px;
            height: 48px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #005cb9;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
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
            
            .tracking-info {
                flex-direction: column;
                gap: 10px;
            }
            
            .tracking-details {
                flex-direction: column;
            }
            
            .tracking-timeline {
                border-right: none;
                border-bottom: 1px solid #e0e0e0;
            }
        }
    </style>
</head>
<body>
    <?php include './nav.php'; ?>

    <main class="container">
        <div class="page-header">
            <h2>Track Your Shipment</h2>
            <p>Enter your tracking number to see the current status and location of your shipment.</p>
        </div>

        <form class="tracking-form" id="trackingForm">
            <input type="text" class="tracking-input" id="trackingId" placeholder="Enter your tracking number (e.g., TRK-ABC123-XYZ)" required>
            <button type="submit" class="tracking-btn">Track</button>
        </form>

        <div class="loader-container" id="loaderContainer" style="display: none;">
            <div class="loader"></div>
        </div>

        <!-- Tracking Results Container - Active Shipment -->
        <div class="tracking-container" id="trackingResultsActive">
            <div class="tracking-header">
                <div class="tracking-id" id="resultTrackingId">TRK-ABC123-XYZ</div>
                <span class="tracking-status status-transit" id="resultStatus">In Transit</span>
                <div class="tracking-info">
                    <div class="tracking-info-item">
                        <div class="info-label">Pickup Location</div>
                        <div class="info-value" id="pickupCity"></div>
                    </div>
                    <div class="tracking-info-item">
                        <div class="info-label">Delivery Location</div>
                        <div class="info-value" id="deliveryCity"></div>
                    </div>
                    <div class="tracking-info-item">
                        <div class="info-label">Estimated Delivery</div>
                        <div class="info-value" id="pickupDate"></div>
                    </div>
                </div>
            </div>

            <div class="tracking-map-container">
                <div class="tracking-map" id="map"></div>
            </div>

            <div class="tracking-details">
                <div class="tracking-timeline">
                    <h3 class="timeline-title">Shipment Updates</h3>
                    <div class="timeline-events1" id="shipmentUpdates">
                        <div class="timeline-event">
                            <div class="event-dot"></div>
                            <!-- <div class="event-time">June 10, 2023 - 09:15 AM</div> -->
                            <div class="event-title">Order Confirmed</div>
                            <div class="event-description">Your booking has been confirmed and is being processed.</div>
                        </div>
                    </div>
                    <div class="timeline-events2" id="shipmentUpdates">
                        <div class="timeline-event">
                            <div class="event-dot"></div>
                            <!-- <div class="event-time">June 10, 2023 - 09:15 AM</div> -->
                            <div class="event-title">Order Confirmed</div>
                            <div class="event-description">Your booking has been confirmed and is being processed.</div>
                        </div>
                        <div class="timeline-event">
                            <div class="event-dot"></div>
                            <!-- <div class="event-time">June 10, 2023 - 09:15 AM</div> -->
                            <div class="event-title">In Transit</div>
                            <div class="event-description">Your shipment is in transit.</div>
                        </div>
                    </div>
                    <div class="timeline-events3" id="shipmentUpdates">
                        <div class="timeline-event">
                            <div class="event-dot"></div>
                            <!-- <div class="event-time">June 10, 2023 - 09:15 AM</div> -->
                            <div class="event-title">Order Confirmed</div>
                            <div class="event-description">Your booking has been confirmed and is being processed.</div>
                        </div>
                        <div class="timeline-event">
                            <div class="event-dot"></div>
                            <!-- <div class="event-time">June 10, 2023 - 09:15 AM</div> -->
                            <div class="event-title">In Transit</div>
                            <div class="event-description">Your shipment is in transit.</div>
                        </div>
                        <div class="timeline-event active">
                            <div class="event-dot"></div>
                            <!-- <div class="event-time">June 10, 2023 - 09:15 AM</div> -->
                            <div class="event-title">Delivered</div>
                            <div class="event-description">Your shipment has been delivered successfully..</div>
                        </div>
                    </div>
                </div>
                <div class="tracking-sidebar">
                    <h3 class="sidebar-title">Shipment Details</h3>
                    <div class="shipment-info">
                        <div class="info-row">
                            <div class="row-label">Truck Type:</div>
                            <div class="row-value" id="truckType"></div>
                        </div>
                        <div class="info-row">
                            <div class="row-label">Cargo Type:</div>
                            <div class="row-value" id="cargoType"></div>
                        </div>
                        <div class="info-row">
                            <div class="row-label">Cargo Weight:</div>
                            <div class="row-value"><p id="cargoWeight"></p><span>kg(s)</span></div>
                        </div>
                        <div class="info-row">
                            <div class="row-label">Booking Date:</div>
                            <div class="row-value" id="ca"></div>
                        </div>
                    </div>
                    
                    <div class="chatbox">
                        <div class="chatbox-header">
                            Contact Driver
                        </div>
                        <div class="chat-messages" id="chatMessages">
                            <div class="message message-received">
                                Hello! I'm your driver for this shipment. I'll be delivering your cargo today.
                                <span class="message-time">10:30 AM</span>
                            </div>
                            <div class="message message-sent">
                                Thanks for letting me know! What's the current status?
                                <span class="message-time">10:32 AM</span>
                            </div>
                            <div class="message message-received">
                                I'm about 2 hours away from the delivery location. Should arrive on time.
                                <span class="message-time">10:33 AM</span>
                            </div>
                        </div>
                        <div class="chat-input">
                            <input type="text" placeholder="Type your message..." id="chatInput">
                            <button id="sendMessageBtn"><i class="fas fa-paper-plane"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tracking-actions">
                <button class="action-btn btn-primary">
                    <i class="fas fa-download"></i> Download Details
                </button>
                <button class="action-btn btn-secondary">
                    <i class="fas fa-envelope"></i> Email Updates
                </button>
                <button class="action-btn btn-secondary">
                    <i class="fas fa-phone-alt"></i> Contact Support
                </button>
            </div>
        </div>

        <!-- Tracking Results Container - Pending Shipment -->
        <div class="tracking-container" id="trackingResultsPending">
            <div class="tracking-header">
                <div class="tracking-id" id="resultTrackingIdPending">TRK-XYZ789-ABC</div>
                <span class="tracking-status status-pending">Order In Progress</span>
                <div class="tracking-info">
                    <div class="tracking-info-item">
                        <div class="info-label">Pickup Location</div>
                        <div class="info-value" id="pickupCityp"></div>
                    </div>
                    <div class="tracking-info-item">
                        <div class="info-label">Delivery Location</div>
                        <div class="info-value" id="deliveryCityp"></div>
                    </div>
                    <div class="tracking-info-item">
                        <div class="info-label">Booking Date</div>
                        <div class="info-value" id="pickupDatep"></div>
                    </div>
                </div>
            </div>

            <div style="padding: 40px 20px; text-align: center;">
                <div style="font-size: 60px; color: #ffc107; margin-bottom: 20px;">
                    <i class="fas fa-clock"></i>
                </div>
                <h3 style="font-size: 24px; margin-bottom: 15px; color: #333;">Order Still In Progress</h3>
                <p style="color: #666; max-width: 700px; margin: 0 auto 20px;">
                    Your shipment is currently being processed and prepared for pickup. Once the truck is on the road, 
                    you'll be able to track its location in real-time. We'll notify you via email when your shipment is 
                    in transit.
                </p>
                <div style="margin-top: 30px;">
                    <button class="action-btn btn-primary" style="margin: 0 auto; min-width: 200px;">
                        <i class="fas fa-bell"></i> Notify Me When In Transit
                    </button>
                </div>
            </div>

            <div class="tracking-actions">
                <button class="action-btn btn-secondary">
                    <i class="fas fa-download"></i> Download Order Details
                </button>
                <button class="action-btn btn-secondary">
                    <i class="fas fa-envelope"></i> Email Updates
                </button>
                <button class="action-btn btn-secondary">
                    <i class="fas fa-phone-alt"></i> Contact Support
                </button>
            </div>
        </div>

        <!-- Not Found Container -->
        <div class="not-found-container" id="notFoundContainer">
            <div class="not-found-icon">
                <i class="fas fa-search"></i>
            </div>
            <h3 class="not-found-title">Tracking ID Not Found</h3>
            <p class="not-found-text">
                We couldn't find a shipment with the tracking number you provided. Please double-check the tracking number 
                and try again. If you continue to experience issues, please contact our customer support.
            </p>
            <button class="action-btn btn-primary" style="margin: 0 auto; min-width: 200px;">
                <i class="fas fa-phone-alt"></i> Contact Support
            </button>
        </div>
    </main>

    <!-- Google Maps API -->
    <script>
        // setTimeout(() => {
        //     var map = L.map('map').setView([-3.3869, 36.68299], 13); // Dar es Salaam

        //     L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        //         attribution: '&copy; OpenStreetMap contributors'
        //     }).addTo(map);

        //     L.marker([-3.3869, 36.68299]).addTo(map)
        //         //.bindPopup('Hello from Dar!')
        //         .openPopup();

        //     setTimeout(() => {
        //         map.invalidateSize();
        //     }, 1000);
        // }, 3000);

        // Initial map setup

        
    </script>
<script>
let trackedBid = null;
  // Function to get URL parameter by name
  function getParam(param) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
  }

//   // Fetch and store bid
const bidyp = getParam('bid');
if(bidyp){
    trackedBid = bidyp.trim();
}

document.getElementById('trackingForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const bidy = document.getElementById('trackingId').value.trim();
    trackedBid = bidy;
});

const map = L.map('map').setView([-6.8, 39.2], 13); // Tanzania center

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

let marker = null;

// Function to fetch location from PHP every 3 seconds
function fetchLocation() {
    setTimeout(() => {
        map.invalidateSize();
    }, 1000); 

  fetch('map.php?bid=' + trackedBid)
    .then(res => res.json())
    .then(data => {
      if (data.lat && data.lng) {
        const latlng = [data.lat, data.lng];

        if (marker) {
          marker.setLatLng(latlng); // update existing marker
          console.log('Placing marker at:', data.lat, data.lng);
        } else {
          marker = L.marker(latlng).addTo(map).openPopup();
          console.log('Placing marker at:', data.lat, data.lng);
        //   marker = L.marker(latlng).addTo(map).bindPopup('Live Location').openPopup();
        }

        map.setView(latlng, 13); // center map on new location
      } else {
        console.warn('No location data yet...');
      }
    })
    .catch(err => console.error('Fetch error:', err));
}

// Start fetching every 3 seconds
fetchLocation(); // fetch immediately
setInterval(fetchLocation, 3000);
</script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Profile Dropdown Toggle
            document.getElementById('profileBtn').addEventListener('click', function() {
                document.getElementById('dropdownMenu').classList.toggle('active');
            });

            // Close dropdown when clicking outside
            window.addEventListener('click', function(e) {
                if (!document.getElementById('profileBtn').contains(e.target)) {
                    document.getElementById('dropdownMenu').classList.remove('active');
                }
            });

            // Parse URL params for tracking ID
            const urlParams = new URLSearchParams(window.location.search);
            const trackingId = urlParams.get('bid');
            
            if (trackingId) {
                document.getElementById('trackingId').value = trackingId;
                trackShipment(trackingId);
            }

            // Tracking Form Submit
            document.getElementById('trackingForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const trackingId = document.getElementById('trackingId').value.trim();
                
                if (trackingId) {
                    trackShipment(trackingId);
                }
            });

            // Chat Message Send
            document.getElementById('sendMessageBtn').addEventListener('click', sendChatMessage);
            document.getElementById('chatInput').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendChatMessage();
                }
            });

            function sendChatMessage() {
                const chatInput = document.getElementById('chatInput');
                const message = chatInput.value.trim();
                
                if (message) {
                    const messageElement = document.createElement('div');
                    messageElement.className = 'message message-sent';
                    
                    const now = new Date();
                    const timeString = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    
                    messageElement.innerHTML = `
                        ${message}
                        <span class="message-time">${timeString}</span>
                    `;
                    
                    document.getElementById('chatMessages').appendChild(messageElement);
                    chatInput.value = '';
                    
                    // Auto-scroll to bottom
                    const chatMessages = document.getElementById('chatMessages');
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                    
                    // Simulate response after 1-2 seconds
                    setTimeout(function() {
                        const responseElement = document.createElement('div');
                        responseElement.className = 'message message-received';
                        
                        const responses = [
                            "I'll check on that for you right away.",
                            "Thanks for your message. I'll update you shortly.",
                            "Got it. I'll make sure everything goes smoothly.",
                            "I've received your message. Will keep you posted on any updates.",
                            "Thanks for reaching out. I'll address your concerns as soon as possible."
                        ];
                        
                        const randomResponse = responses[Math.floor(Math.random() * responses.length)];
                        
                        const responseTime = new Date();
                        const responseTimeString = responseTime.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                        
                        responseElement.innerHTML = `
                            ${randomResponse}
                            <span class="message-time">${responseTimeString}</span>
                        `;
                        
                        document.getElementById('chatMessages').appendChild(responseElement);
                        
                        // Auto-scroll to bottom
                        chatMessages.scrollTop = chatMessages.scrollHeight;
                    }, 1000 + Math.random() * 1000);
                }
            }

            function trackShipment(trackingId) {
                // Show loader
                document.getElementById('loaderContainer').style.display = 'flex';

                const userEmail = "<?php echo htmlspecialchars($uemail, ENT_QUOTES); ?>";
                
                // Hide all result containers
                document.getElementById('trackingResultsActive').style.display = 'none';
                document.getElementById('trackingResultsPending').style.display = 'none';
                document.getElementById('notFoundContainer').style.display = 'none';
                
                // Simulate API call
                setTimeout(function() {
                    // Create an object to send via POST
                    const data = {
                        trackingId: trackingId,
                        email: userEmail
                    };
                    
                    // Perform AJAX request using Fetch API
                    fetch('trackShipment.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(data)
                    })
                    .then(response => response.json()) // Parse JSON response
                    .then(data => {
                        // Check the response from PHP
                        if(data.av === 1){
                            // if (data.status === 'onroad') {
                            //     const timelineEvents = document.querySelectorAll('.timeline-event2');
                            //     timelineEvents.classList.add('active');
                            // }
                            if (data.status === 'pending') {
                                document.getElementById('trackingResultsPending').style.display = 'block';

                                document.getElementById('resultTrackingIdPending').textContent = trackingId;

                                // Send AJAX request to PHP file
                                var xhr = new XMLHttpRequest();
                                xhr.open("POST", "getBooking.php", true);
                                xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

                                xhr.onreadystatechange = function () {
                                    if (xhr.readyState === 4 && xhr.status === 200) {
                                        var booking = JSON.parse(xhr.responseText);

                                        if (booking.error) {
                                            alert(booking.error);
                                            return;
                                        }

                                        // Assign to your existing HTML elements
                                        document.getElementById('pickupCityp').innerHTML = booking.pickupCity;
                                        document.getElementById('deliveryCityp').innerHTML = booking.deliveryCity;
                                        document.getElementById('pickupDatep').innerHTML = booking.pickupDate;
                                    }
                                };

                                xhr.send("trackingId=" + encodeURIComponent(trackingId));
                            } else if (data.status === 'onroad') {
                                document.querySelector('.timeline-events2').classList.add('active');
                                document.getElementById('trackingResultsActive').style.display = 'block';

                                document.getElementById('resultTrackingId').textContent = trackingId;

                                // Send AJAX request to PHP file
                                var xhr = new XMLHttpRequest();
                                xhr.open("POST", "getBooking.php", true);
                                xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

                                xhr.onreadystatechange = function () {
                                    if (xhr.readyState === 4 && xhr.status === 200) {
                                        var booking = JSON.parse(xhr.responseText);

                                        if (booking.error) {
                                            alert(booking.error);
                                            return;
                                        }

                                        // Assign to your existing HTML elements
                                        document.getElementById('pickupCity').innerHTML = booking.pickupCity;
                                        document.getElementById('deliveryCity').innerHTML = booking.deliveryCity;
                                        document.getElementById('pickupDate').innerHTML = booking.pickupDate;
                                        document.getElementById('cargoType').innerHTML = booking.cargoType;
                                        document.getElementById('cargoWeight').innerHTML = booking.cargoWeight;
                                        document.getElementById('truckType').innerHTML = booking.truckType;
                                        document.getElementById('price').innerHTML = booking.price;
                                        document.getElementById('ca').innerHTML = booking.createdAt;
                                    }
                                };

                                xhr.send("trackingId=" + encodeURIComponent(trackingId));
                            } else if (data.status === 'arrived') {
                                document.querySelector('.timeline-events3').classList.add('active');
                                document.getElementById('trackingResultsActive').style.display = 'block';

                                document.getElementById('resultTrackingId').textContent = trackingId;

                                // Send AJAX request to PHP file
                                var xhr = new XMLHttpRequest();
                                xhr.open("POST", "getBooking.php", true);
                                xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

                                xhr.onreadystatechange = function () {
                                    if (xhr.readyState === 4 && xhr.status === 200) {
                                        var booking = JSON.parse(xhr.responseText);

                                        if (booking.error) {
                                            alert(booking.error);
                                            return;
                                        }

                                        // Assign to your existing HTML elements
                                        document.getElementById('pickupCity').innerHTML = booking.pickupCity;
                                        document.getElementById('deliveryCity').innerHTML = booking.deliveryCity;
                                        document.getElementById('pickupDate').innerHTML = booking.pickupDate;
                                        document.getElementById('cargoType').innerHTML = booking.cargoType;
                                        document.getElementById('cargoWeight').innerHTML = booking.cargoWeight;
                                        document.getElementById('truckType').innerHTML = booking.truckType;
                                        document.getElementById('price').innerHTML = booking.price;
                                        document.getElementById('ca').innerHTML = booking.createdAt;
                                    }
                                };

                                xhr.send("trackingId=" + encodeURIComponent(trackingId));
                            }
                        } else {
                            document.getElementById('notFoundContainer').style.display = 'block';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        document.getElementById('notFoundContainer').style.display = 'block';
                    });

                    // Hide loader
                    document.getElementById('loaderContainer').style.display = 'none';
                }, 1500);
            }

            function populateTimeline() {
                const timelineContainer = document.getElementById('shipmentUpdates');
                timelineContainer.innerHTML = '';
                
                const events = [
                    {
                        time: 'June 10, 2023 - 09:15 AM',
                        title: 'Order Confirmed',
                        description: 'Your booking has been confirmed and is being processed.',
                        isActive: true
                    },
                    {
                        time: 'June 10, 2023 - 02:30 PM',
                        title: 'Truck Assigned',
                        description: 'A truck has been assigned to your shipment.',
                        isActive: true
                    },
                    {
                        time: 'June 11, 2023 - 08:45 AM',
                        title: 'Picked Up',
                        description: 'Your cargo has been picked up from New York, NY.',
                        isActive: true
                    },
                    {
                        time: 'June 12, 2023 - 10:20 AM',
                        title: 'In Transit',
                        description: 'Your shipment is in transit. Currently at Columbus, OH.',
                        isActive: true
                    },
                    {
                        time: 'June 13, 2023 - 09:30 AM',
                        title: 'In Transit',
                        description: 'Your shipment is in transit. Currently at St. Louis, MO.',
                        isActive: true
                    },
                    {
                        time: 'June 14, 2023 - 11:45 AM',
                        title: 'In Transit',
                        description: 'Your shipment is in transit. Currently at Albuquerque, NM.',
                        isActive: true
                    },
                    {
                        time: 'June 15, 2023 - 02:00 PM',
                        title: 'Out for Delivery',
                        description: 'Your shipment is out for delivery to Los Angeles, CA.',
                        isActive: false
                    },
                    {
                        time: 'June 15, 2023 - 05:30 PM',
                        title: 'Delivered',
                        description: 'Your shipment has been delivered successfully.',
                        isActive: false
                    }
                ];
                
                events.forEach(function(event) {
                    const eventElement = document.createElement('div');
                    eventElement.className = `timeline-event ${event.isActive ? 'active' : ''}`;
                    
                    eventElement.innerHTML = `
                        <div class="event-dot"></div>
                        <div class="event-time">${event.time}</div>
                        <div class="event-title">${event.title}</div>
                        <div class="event-description">${event.description}</div>
                    `;
                    
                    timelineContainer.appendChild(eventElement);
                });
            }

            // Initialize Google Map
            window.initMap = function() {
                // Truck's current location
                const truckLocation = { lat: 35.0844, lng: -106.6504 }; // Albuquerque, NM
                
                // Create map centered on truck's location
                const map = new google.maps.Map(document.getElementById('map'), {
                    center: truckLocation,
                    zoom: 5,
                    styles: [
                        {
                            featureType: 'poi',
                            elementType: 'labels',
                            stylers: [{ visibility: 'off' }]
                        }
                    ]
                });
                
                // Add truck marker
                const truckMarker = new google.maps.Marker({
                    position: truckLocation,
                    map: map,
                    icon: {
                        url: 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0iIzAwNWNiOSIgd2lkdGg9IjI0IiBoZWlnaHQ9IjI0Ij48cGF0aCBkPSJNMjAgOGgtM1Y0SDNjLTEuMSAwLTIgLjktMiAydjExaDJjMCAxLjY2IDEuMzQgMyAzIDNzMyAtMS4zNCAzLTNoNmMwIDEuNjYgMS4zNCAzIDMgM3MzIC0xLjM0IDMtM2gydi01bC0zIC0zek0xOSA5LjVsMS41IDEuNWgtN1Y5LjVoNS41ek01LjUgMTdjLS44MyAwLTEuNSAtLjY3LTEuNSAtMS41UzQuNjcgMTQgNS41IDE0IDE3IDE0LjY3IDE3IDE1LjUgMTYuMzMgMTcgMTUuNSAxN3pNMTcuNSAxN2MtLjgzIDAtMS41IC0uNjctMS41IC0xLjVzLjY3IC0xLjUgMS41IC0xLjUgMS41IC42NyAxLjUgMS41IC0uNjcgMS41IC0xLjUgMS41eiIgLz48L3N2Zz4=',
                        scaledSize: new google.maps.Size(32, 32)
                    },
                    title: 'Truck Location'
                });
                
                // Origin and destination
                const origin = { lat: 40.7128, lng: -74.0060 }; // New York
                const destination = { lat: 34.0522, lng: -118.2437 }; // Los Angeles
                
                // Add origin marker
                const originMarker = new google.maps.Marker({
                    position: origin,
                    map: map,
                    icon: {
                        url: 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0iIzRjYWY1MCIgd2lkdGg9IjI0IiBoZWlnaHQ9IjI0Ij48cGF0aCBkPSJNMTIgMkM4LjEzIDIgNSA1LjEzIDUgOWMwIDUuMjUgNyAxMyA3IDEzczctNy43NSA3LTEzYzAtMy44Ny0zLjEzLTctNy03em0wIDkuNWMtMS4zOCAwLTIuNS0xLjEyLTIuNS0yLjVzMS4xMi0yLjUgMi41LTIuNSAyLjUgMS4xMiAyLjUgMi41LTEuMTIgMi41LTIuNSAyLjV6Ii8+PC9zdmc+',
                        scaledSize: new google.maps.Size(24, 24)
                    },
                    title: 'Pickup Location (New York, NY)'
                });
                
                // Add destination marker
                const destinationMarker = new google.maps.Marker({
                    position: destination,
                    map: map,
                    icon: {
                        url: 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0iI2Y0NDMzNiIgd2lkdGg9IjI0IiBoZWlnaHQ9IjI0Ij48cGF0aCBkPSJNMTIgMkM4LjEzIDIgNSA1LjEzIDUgOWMwIDUuMjUgNyAxMyA3IDEzczctNy43NSA3LTEzYzAtMy44Ny0zLjEzLTctNy03em0wIDkuNWMtMS4zOCAwLTIuNS0xLjEyLTIuNS0yLjVzMS4xMi0yLjUgMi41LTIuNSAyLjUgMS4xMiAyLjUgMi41LTEuMTIgMi41LTIuNSAyLjV6Ii8+PC9zdmc+',
                        scaledSize: new google.maps.Size(24, 24)
                    },
                    title: 'Delivery Location (Los Angeles, CA)'
                });
                
                // Draw path
                const directionsService = new google.maps.DirectionsService();
                const directionsRenderer = new google.maps.DirectionsRenderer({
                    map: map,
                    suppressMarkers: true,
                    polylineOptions: {
                        strokeColor: '#005cb9',
                        strokeWeight: 4
                    }
                });
                
                directionsService.route({
                    origin: origin,
                    destination: destination,
                    travelMode: google.maps.TravelMode.DRIVING
                }, function(response, status) {
                    if (status === google.maps.DirectionsStatus.OK) {
                        directionsRenderer.setDirections(response);
                    }
                });
                
                // Add info windows
                const truckInfoWindow = new google.maps.InfoWindow({
                    content: `
                        <div style="padding: 10px; max-width: 200px;">
                            <strong>Current Location</strong><br>
                            Albuquerque, NM<br>
                            <span style="color: #666; font-size: 12px;">Updated: 11:45 AM, June 14</span>
                        </div>
                    `
                });
                
                const originInfoWindow = new google.maps.InfoWindow({
                    content: `
                        <div style="padding: 10px; max-width: 200px;">
                            <strong>Pickup Location</strong><br>
                            New York, NY<br>
                            <span style="color: #666; font-size: 12px;">Picked up: 08:45 AM, June 11</span>
                        </div>
                    `
                });
                
                const destinationInfoWindow = new google.maps.InfoWindow({
                    content: `
                        <div style="padding: 10px; max-width: 200px;">
                            <strong>Delivery Location</strong><br>
                            Los Angeles, CA<br>
                            <span style="color: #666; font-size: 12px;">ETA: 02:00 PM, June 15</span>
                        </div>
                    `
                });
                
                truckMarker.addListener('click', function() {
                    truckInfoWindow.open(map, truckMarker);
                });
                
                originMarker.addListener('click', function() {
                    originInfoWindow.open(map, originMarker);
                });
                
                destinationMarker.addListener('click', function() {
                    destinationInfoWindow.open(map, destinationMarker);
                });
            };
        });
    </script>
</body>
</html>