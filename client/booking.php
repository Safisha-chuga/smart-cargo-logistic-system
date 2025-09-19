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
    <title>TruckEase - Book a Truck</title>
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

        /* Booking Form Styles */
        .booking-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .booking-header h2 {
            font-size: 32px;
            color: #005cb9;
            margin-bottom: 10px;
        }

        .booking-header p {
            color: #666;
            max-width: 700px;
            margin: 0 auto;
        }

        .booking-container {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 40px;
            overflow: hidden;
        }

        .booking-progress {
            display: flex;
            background-color: #f1f7ff;
            padding: 20px;
            border-bottom: 1px solid #e0e0e0;
        }

        .progress-step {
            flex: 1;
            text-align: center;
            position: relative;
        }

        .progress-step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 15px;
            right: -50%;
            width: 100%;
            height: 2px;
            background-color: #ddd;
            z-index: 1;
        }

        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #ddd;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 10px;
            position: relative;
            z-index: 2;
            color: #777;
        }

        .progress-step.active .step-number,
        .progress-step.completed .step-number {
            background-color: #005cb9;
            color: white;
        }

        .progress-step.completed:not(:last-child)::after,
        .progress-step.active:not(:last-child)::after {
            background-color: #005cb9;
        }

        .step-label {
            font-size: 14px;
            color: #777;
        }

        .progress-step.active .step-label,
        .progress-step.completed .step-label {
            color: #005cb9;
            font-weight: 600;
        }

        .form-step {
            display: none;
            padding: 30px;
        }

        .form-step.active {
            display: block;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: #005cb9;
            outline: none;
        }

        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-col {
            flex: 1;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }

        .radio-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .truck-options {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .truck-card {
            border: 2px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
        }

        .truck-card:hover {
            border-color: #005cb9;
            transform: translateY(-5px);
        }

        .truck-card.selected {
            border-color: #005cb9;
            background-color: #f1f7ff;
        }

        .truck-card.selected::before {
            content: '\f00c';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            top: 10px;
            right: 10px;
            color: #005cb9;
            background-color: rgba(0, 92, 185, 0.1);
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .truck-icon {
            font-size: 30px;
            color: #005cb9;
            margin-bottom: 15px;
        }

        .truck-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .truck-details {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }

        .truck-price {
            font-weight: 600;
            color: #005cb9;
            font-size: 18px;
        }

        .service-option {
            display: flex;
            align-items: flex-start;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .service-option:hover {
            border-color: #005cb9;
            background-color: #f9f9f9;
        }

        .service-checkbox {
            margin-right: 15px;
            margin-top: 3px;
        }

        .service-details {
            flex: 1;
        }

        .service-title {
            font-weight: 600;
            margin-bottom: 5px;
            display: flex;
            justify-content: space-between;
        }

        .service-price {
            color: #005cb9;
        }

        .service-description {
            font-size: 14px;
            color: #666;
        }

        .special-instructions {
            width: 100%;
            min-height: 100px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            resize: vertical;
        }

        .special-instructions:focus {
            border-color: #005cb9;
            outline: none;
        }

        .summary-section {
            margin-bottom: 25px;
        }

        .summary-section h3 {
            font-size: 20px;
            margin-bottom: 15px;
            color: #005cb9;
            padding-bottom: 8px;
            border-bottom: 1px solid #eee;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #eee;
        }

        .summary-row:last-child {
            border-bottom: none;
        }

        .summary-label {
            font-weight: 500;
        }

        .summary-value {
            color: #555;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-top: 2px solid #eee;
            margin-top: 15px;
            font-size: 18px;
            font-weight: 600;
        }

        .summary-total .total-label {
            color: #333;
        }

        .summary-total .total-value {
            color: #005cb9;
        }

        .payment-methods {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .payment-method {
            flex: 1;
            min-width: 150px;
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .payment-method:hover {
            border-color: #005cb9;
            background-color: #f1f7ff;
        }

        .payment-method.selected {
            border-color: #005cb9;
            background-color: #f1f7ff;
        }

        .payment-icon {
            font-size: 24px;
            margin-bottom: 10px;
            color: #555;
        }

        .payment-method.selected .payment-icon {
            color: #005cb9;
        }

        .payment-label {
            font-size: 14px;
            font-weight: 500;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .btn {
            display: inline-block;
            background-color: #005cb9;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-primary {
            background-color: #005cb9;
        }

        .btn-secondary {
            background-color: #6c757d;
        }

        .btn-success {
            background-color: #28a745;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-primary:hover {
            background-color: #004a96;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        /* Success Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1100;
            justify-content: center;
            align-items: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 500px;
            text-align: center;
            position: relative;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background-color: #eeffee;
            color: #28a745;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px;
            font-size: 40px;
        }

        .modal-title {
            font-size: 24px;
            margin-bottom: 15px;
            color: #333;
        }

        .booking-id {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-family: monospace;
            font-size: 18px;
            letter-spacing: 1px;
        }

        .modal-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        /* Loading Spinner */
        .loading-spinner {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.8);
            z-index: 1050;
            justify-content: center;
            align-items: center;
        }

        .loading-spinner.active {
            display: flex;
        }

        .spinner {
            width: 50px;
            height: 50px;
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
            
            .form-row {
                flex-direction: column;
                gap: 10px;
            }

            .progress-step:not(:last-child)::after {
                top: 30px;
            }

            .step-label {
                font-size: 12px;
            }

            .truck-options {
                grid-template-columns: 1fr;
            }

            .payment-methods {
                flex-direction: column;
            }

            .modal-content {
                padding: 30px 20px;
                width: 90%;
            }
        }
    </style>
</head>
<body>
<style>
.custom-alert {
    position: fixed;
    top: 20px;
    right: 20px;
    max-width: 300px;
    padding: 16px 20px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    font-size: 16px;
    font-family: Arial, sans-serif;
    color: white;
    z-index: 9999;
    opacity: 0;
    transform: translateY(-20px);
    transition: all 0.4s ease;
}

.custom-alert.show {
    display: block;
    opacity: 1;
    transform: translateY(0);
}

.custom-alert.success {
    background-color: #28a745;
}

.custom-alert.error {
    background-color: #dc3545;
}

.custom-alert.warning {
    background-color: #ffc107;
    color: #333;
}

</style>
<div id="alertBox" class="custom-alert" style="display: none;"></div>

<?php include './nav.php'; ?>

    <main class="container">
        <div class="booking-header">
            <h2>Book a Truck</h2>
            <p>Complete the form below to book a truck for your transportation needs.</p>
        </div>

        <div class="booking-container">
            <div class="booking-progress">
                <div class="progress-step active" data-step="1">
                    <div class="step-number">1</div>
                    <div class="step-label">Shipment Details</div>
                </div>
                <div class="progress-step" data-step="2">
                    <div class="step-number">2</div>
                    <div class="step-label">Truck Selection</div>
                </div>
                <div class="progress-step" data-step="3">
                    <div class="step-number">3</div>
                    <div class="step-label">Additional Services</div>
                </div>
                <div class="progress-step" data-step="4">
                    <div class="step-number">4</div>
                    <div class="step-label">Review & Payment</div>
                </div>
            </div>

            <form id="bookingForm">
                <!-- Step 1: Shipment Details -->
                <div class="form-step active" data-step="1">
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="pickupCity">Pickup City</label>
                                <select class="form-control" id="pickupCity" required>
                                    <option value="" selected disabled>Select pickup city</option>
                                    <option value="Arusha">Arusha</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="deliveryCity">Delivery City</label>
                                <select class="form-control" id="deliveryCity" required>
                                    <option value="" selected disabled>Select delivery city</option>
                                    <?php
                                    $drv = mysqli_query($conn, "SELECT * FROM cities");
                                    while($drow = mysqli_fetch_array($drv)){
                                        echo "
                                            <option value='". $drow['name'] ."'>". $drow['name'] ."</option>
                                        ";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="pickupDate">Pickup Date</label>
                                <input type="date" class="form-control" id="pickupDate" required>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="pickupTime">Pickup Time</label>
                                <select class="form-control" id="pickupTime" required>
                                    <option value="" selected disabled>Select time</option>
                                    <option value="8:00 AM">8:00 AM</option>
                                    <option value="9:00 AM">9:00 AM</option>
                                    <option value="10:00 AM">10:00 AM</option>
                                    <option value="11:00 AM">11:00 AM</option>
                                    <option value="12:00 PM">12:00 PM</option>
                                    <option value="1:00 PM">1:00 PM</option>
                                    <option value="2:00 PM">2:00 PM</option>
                                    <option value="3:00 PM">3:00 PM</option>
                                    <option value="4:00 PM">4:00 PM</option>
                                    <option value="5:00 PM">5:00 PM</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="cargoWeight">Cargo Weight (kg)</label>
                        <input type="number" class="form-control" id="cargoWeight" min="1" max="20000" placeholder="Enter cargo weight in kg" required>
                    </div>
                    <div class="form-group">
                        <label for="phonenumber">Phone number</label>
                        <input type="tel" class="form-control" id="phonenumber" placeholder="Enter your phonenumber" required>
                    </div>
                    <div class="form-group">
                        <label>Cargo Type</label>
                        <div class="radio-group">
                            <label class="radio-item">
                                <input type="radio" name="cargoType" value="General" checked>
                                General
                            </label>
                            <label class="radio-item">
                                <input type="radio" name="cargoType" value="Fragile">
                                Fragile
                            </label>
                            <label class="radio-item">
                                <input type="radio" name="cargoType" value="Perishable">
                                Perishable
                            </label>
                            <label class="radio-item">
                                <input type="radio" name="cargoType" value="Hazardous">
                                Hazardous
                            </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="cargoDescription">Cargo Description</label>
                        <textarea class="form-control" id="cargoDescription" rows="3" placeholder="Provide a brief description of your cargo"></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='index.html'">Cancel</button>
                        <button type="button" class="btn btn-primary" id="step1Next">Next Step</button>
                    </div>
                </div>

                <!-- Step 2: Truck Selection -->
                <div class="form-step" data-step="2">
                    <h3>Select a Truck Type</h3>
                    <p>Choose the most suitable truck for your cargo requirements.</p>
                    
                    <div class="truck-options">
                        <div class="truck-card" data-truck-id="1" data-truck-price="15000">
                            <div class="truck-icon"><i class="fas fa-truck"></i></div>
                            <div class="truck-title">Small Van</div>
                            <div class="truck-details">
                                <p>Capacity: Up to 1,000 kg</p>
                                <p>Ideal for small parcels and packages</p>
                                <p>Volume: 10 cubic meters</p>
                            </div>
                            <div class="truck-price">Tsh 15000/km</div>
                        </div>
                        <div class="truck-card" data-truck-id="2" data-truck-price="25000">
                            <div class="truck-icon"><i class="fas fa-truck"></i></div>
                            <div class="truck-title">Medium Truck</div>
                            <div class="truck-details">
                                <p>Capacity: Up to 3,500 kg</p>
                                <p>Suitable for medium-sized shipments</p>
                                <p>Volume: 25 cubic meters</p>
                            </div>
                            <div class="truck-price">Tsh 25000/km</div>
                        </div>
                        <div class="truck-card" data-truck-id="3" data-truck-price="35000">
                            <div class="truck-icon"><i class="fas fa-truck"></i></div>
                            <div class="truck-title">Large Truck</div>
                            <div class="truck-details">
                                <p>Capacity: Up to 7,500 kg</p>
                                <p>Ideal for bulky items and large shipments</p>
                                <p>Volume: 45 cubic meters</p>
                            </div>
                            <div class="truck-price">Tsh 35000/km</div>
                        </div>
                        <div class="truck-card" data-truck-id="4" data-truck-price="45000">
                            <div class="truck-icon"><i class="fas fa-truck-moving"></i></div>
                            <div class="truck-title">Semi-Trailer</div>
                            <div class="truck-details">
                                <p>Capacity: Up to 20,000 kg</p>
                                <p>Perfect for full loads and long-distance transport</p>
                                <p>Volume: 80 cubic meters</p>
                            </div>
                            <div class="truck-price">Tsh 45000/km</div>
                        </div>
                        <div class="truck-card" data-truck-id="5" data-truck-price="40000">
                            <div class="truck-icon"><i class="fas fa-snowflake"></i></div>
                            <div class="truck-title">Refrigerated Truck</div>
                            <div class="truck-details">
                                <p>Capacity: Up to 5,000 kg</p>
                                <p>Temperature-controlled for perishable goods</p>
                                <p>Volume: 30 cubic meters</p>
                            </div>
                            <div class="truck-price">Tsh 40000/km</div>
                        </div>
                        <div class="truck-card" data-truck-id="6" data-truck-price="50000">
                            <div class="truck-icon"><i class="fas fa-shield-alt"></i></div>
                            <div class="truck-title">Secure Transport</div>
                            <div class="truck-details">
                                <p>Capacity: Up to 4,000 kg</p>
                                <p>Enhanced security for valuable items</p>
                                <p>Volume: 25 cubic meters</p>
                            </div>
                            <div class="truck-price">Tsh 50000/km</div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" id="step2Prev">Previous</button>
                        <button type="button" class="btn btn-primary" id="step2Next">Next Step</button>
                    </div>
                </div>

                <!-- Step 3: Additional Services -->
                <div class="form-step" data-step="3">
                    <h3>Additional Services</h3>
                    <p>Enhance your shipping experience with these optional services.</p>
                    
                    <div class="service-option">
                        <input type="checkbox" class="service-checkbox" id="insurance" data-service-price="130,000">
                        <div class="service-details">
                            <div class="service-title">
                                <span>Cargo Insurance</span>
                                <span class="service-price">Tsh 130,000</span>
                            </div>
                            <div class="service-description">
                                Protect your cargo against damage, loss, or theft during transit.
                            </div>
                        </div>
                    </div>
                    
                    <div class="service-option">
                        <input type="checkbox" class="service-checkbox" id="expressDelivery" data-service-price="210,000">
                        <div class="service-details">
                            <div class="service-title">
                                <span>Express Delivery</span>
                                <span class="service-price">Tsh 210,000</span>
                            </div>
                            <div class="service-description">
                                Prioritized shipping for faster delivery to your destination.
                            </div>
                        </div>
                    </div>
                    
                    <div class="service-option">
                        <input type="checkbox" class="service-checkbox" id="loadingAssistance" data-service-price="105,000">
                        <div class="service-details">
                            <div class="service-title">
                                <span>Loading & Unloading Assistance</span>
                                <span class="service-price">Tsh 105,000</span>
                            </div>
                            <div class="service-description">
                                Professional help for loading and unloading your cargo.
                            </div>
                        </div>
                    </div>
                    
                    <div class="service-option">
                        <input type="checkbox" class="service-checkbox" id="packaging" data-service-price="78,000">
                        <div class="service-details">
                            <div class="service-title">
                                <span>Packaging Service</span>
                                <span class="service-price">Tsh 78,000</span>
                            </div>
                            <div class="service-description">
                                Professional packaging to ensure your items are protected during transport.
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="specialInstructions">Special Instructions or Requirements</label>
                        <textarea class="special-instructions" id="specialInstructions" placeholder="Add any special instructions or requirements for your shipment..."></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" id="step3Prev">Previous</button>
                        <button type="button" class="btn btn-primary" id="step3Next">Next Step</button>
                    </div>
                </div>

                <!-- Step 4: Review & Payment -->
                <div class="form-step" data-step="4">
                    <h3>Review Your Booking</h3>
                    <p>Please review the details of your booking before proceeding to payment.</p>
                    
                    <div class="summary-section">
                        <h3>Shipment Details</h3>
                        <div class="summary-row">
                            <div class="summary-label">Pickup Location:</div>
                            <div class="summary-value" id="summaryPickup">-</div>
                        </div>
                        <div class="summary-row">
                            <div class="summary-label">Delivery Location:</div>
                            <div class="summary-value" id="summaryDelivery">-</div>
                        </div>
                        <div class="summary-row">
                            <div class="summary-label">Pickup Date & Time:</div>
                            <div class="summary-value" id="summaryDateTime">-</div>
                        </div>
                        <div class="summary-row">
                            <div class="summary-label">Cargo Type:</div>
                            <div class="summary-value" id="summaryCargoType">-</div>
                        </div>
                        <div class="summary-row">
                            <div class="summary-label">Cargo Weight:</div>
                            <div class="summary-value" id="summaryCargoWeight">-</div>
                        </div>
                    </div>
                    
                    <div class="summary-section">
                        <h3>Selected Truck</h3>
                        <div class="summary-row">
                            <div class="summary-label">Truck Type:</div>
                            <div class="summary-value" id="summaryTruckType">-</div>
                        </div>
                        <div class="summary-row">
                            <div class="summary-label">Base Price:</div>
                            <div class="summary-value" id="summaryTruckPrice">-</div>
                        </div>
                    </div>
                    
                    <div class="summary-section">
                        <h3>Additional Services</h3>
                        <div id="additionalServicesSummary">
                            <div class="summary-row">
                                <div class="summary-label">No additional services selected</div>
                                <div class="summary-value">Tsh 0</div>
                            </div>
                        </div>
                        
                        <div class="summary-total">
                            <div class="total-label">Total Price:</div>
                            <div class="total-value" id="summaryTotalPrice">Tsh 0</div>
                        </div>
                    </div>
                    
                    <div class="summary-section">
                        <h3>Payment Method</h3>
                        <div class="payment-methods">
                            <div class="payment-method" data-payment="creditCard">
                                <div class="payment-icon"><i class="fas fa-credit-card"></i></div>
                                <div class="payment-label">Credit Card</div>
                            </div>
                            <div class="payment-method" data-payment="paypal">
                                <div class="payment-icon"><i class="fab fa-paypal"></i></div>
                                <div class="payment-label">PayPal</div>
                            </div>
                            <div class="payment-method" data-payment="bankTransfer">
                                <div class="payment-icon"><i class="fas fa-university"></i></div>
                                <div class="payment-label">Bank Transfer</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" id="step4Prev">Previous</button>
                        <button type="button" class="btn btn-success" id="submitBooking">Confirm & Pay</button>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <!-- Loading Spinner -->
    <div class="loading-spinner" id="loadingSpinner">
        <div class="spinner"></div>
    </div>

    <!-- Success Modal -->
    <div class="modal" id="successModal">
        <div class="modal-content">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            <h3 class="modal-title">Booking Successful!</h3>
            <p>Your truck has been booked successfully. You will receive a confirmation email shortly.</p>
            <div class="booking-id" id="bookingId">TRK-123456-789</div>
            <div class="modal-buttons">
                <a href="shipments.php" class="btn btn-primary">View Shipments</a>
                <a href="dashboard.php" class="btn btn-secondary" id="trackShipmentBtn">Track Shipment</a>
            </div>
        </div>
    </div>

    <!-- <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-about">
                    <div class="footer-logo">
                        <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSIjZmZmZmZmIiBzdHJva2Utd2lkdGg9IjIiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCI+PHBhdGggZD0iTTEgMy41aDIxVjE3YTIgMiAwIDAgMS0yIDJoLTdhMiAyIDAgMCAxLTItMnYtMmgtMnYyYTIgMiAwIDAgMS0yIDJIMmEyIDIgMCAwIDEtMi0yVjMuNXoiLz48cGF0aCBkPSJNNiAyLjVoMTJ2MTZoLTEyeiIvPjxjaXJjbGUgY3g9IjQiIGN5PSIxNi41IiByPSIyIi8+PGNpcmNsZSBjeD0iMjAiIGN5PSIxNi41IiByPSIyIi8+PC9zdmc+" alt="TruckEase Logo">
                        <h2>TruckEase</h2>
                    </div>
                    <p>Your trusted partner for reliable truck transportation services. We connect businesses with the right trucks for their logistics needs.</p>
                    <div class="footer-contact">
                        <p><i class="fas fa-map-marker-alt"></i> 123 Logistics Avenue, Transport City</p>
                        <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                        <p><i class="fas fa-envelope"></i> info@truckease.com</p>
                    </div>
                </div>
                <div class="footer-links">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li><a href="booking.html">Book a Truck</a></li>
                        <li><a href="tracking.html">Track Shipment</a></li>
                        <li><a href="shipments.html">My Shipments</a></li>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h3>Our Services</h3>
                    <ul>
                        <li><a href="#">Full Truckload</a></li>
                        <li><a href="#">Less Than Truckload</a></li>
                        <li><a href="#">Express Delivery</a></li>
                        <li><a href="#">Specialized Transport</a></li>
                        <li><a href="#">Cargo Insurance</a></li>
                        <li><a href="#">24/7 Support</a></li>
                    </ul>
                </div>
                <div class="footer-newsletter">
                    <h3>Newsletter</h3>
                    <p>Subscribe to our newsletter to receive updates and special offers.</p>
                    <div class="newsletter-form">
                        <input type="email" placeholder="Your Email Address">
                        <button><i class="fas fa-paper-plane"></i></button>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 TruckEase. All Rights Reserved.</p>
            </div>
        </div>
    </footer> -->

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

            // Form Step Navigation
            let currentStep = 1;
            const totalSteps = 4;
            const formData = {
                truck: {
                    id: null,
                    type: '',
                    price: 0
                },
                additionalServices: [],
                paymentMethod: ''
            };

            // Step 1 -> Step 2
            document.getElementById('step1Next').addEventListener('click', function() {
                // Validate Step 1
                const pickupCity = document.getElementById('pickupCity').value;
                const deliveryCity = document.getElementById('deliveryCity').value;
                const pickupDate = document.getElementById('pickupDate').value;
                const pickupTime = document.getElementById('pickupTime').value;
                const phonenumber = document.getElementById('phonenumber').value;
                const cargoWeight = document.getElementById('cargoWeight').value;
                
                if (!pickupCity || !deliveryCity || !pickupDate || !pickupTime || !cargoWeight) {
                    alert('Please fill in all required fields');
                    return;
                }
                
                // Save Step 1 Data
                formData.pickupCity = pickupCity;
                formData.deliveryCity = deliveryCity;
                formData.pickupDate = pickupDate;
                formData.pickupTime = pickupTime;
                formData.phonenumber = phonenumber;
                formData.cargoWeight = cargoWeight;
                formData.cargoType = document.querySelector('input[name="cargoType"]:checked').value;
                formData.cargoDescription = document.getElementById('cargoDescription').value;
                
                goToStep(2);
            });

            // Step 2 -> Step 1
            document.getElementById('step2Prev').addEventListener('click', function() {
                goToStep(1);
            });

            // Step 2 -> Step 3
            document.getElementById('step2Next').addEventListener('click', function() {
                // Validate Step 2
                if (!formData.truck.id) {
                    alert('Please select a truck type');
                    return;
                }
                
                goToStep(3);
            });

            // Step 3 -> Step 2
            document.getElementById('step3Prev').addEventListener('click', function() {
                goToStep(2);
            });

            // Step 3 -> Step 4
            document.getElementById('step3Next').addEventListener('click', function() {
                // Save Step 3 Data
                formData.additionalServices = [];
                
                document.querySelectorAll('.service-checkbox:checked').forEach(function(checkbox) {
                    formData.additionalServices.push({
                        id: checkbox.id,
                        name: checkbox.parentElement.querySelector('.service-title').firstElementChild.textContent.trim(),
                        price: parseFloat(checkbox.dataset.servicePrice)
                    });
                });
                
                formData.specialInstructions = document.getElementById('specialInstructions').value;
                
                // Update Summary
                updateSummary();
                
                goToStep(4);
            });

            // Step 4 -> Step 3
            document.getElementById('step4Prev').addEventListener('click', function() {
                goToStep(3);
            });

            function goToStep(step) {
                // Hide current step
                document.querySelector(`.form-step[data-step="${currentStep}"]`).classList.remove('active');
                
                // Show target step
                document.querySelector(`.form-step[data-step="${step}"]`).classList.add('active');
                
                // Update progress indicator
                document.querySelectorAll('.progress-step').forEach(function(stepEl) {
                    const stepNum = parseInt(stepEl.dataset.step);
                    
                    if (stepNum < step) {
                        stepEl.classList.add('completed');
                        stepEl.classList.remove('active');
                    } else if (stepNum === step) {
                        stepEl.classList.add('active');
                        stepEl.classList.remove('completed');
                    } else {
                        stepEl.classList.remove('active', 'completed');
                    }
                });
                
                currentStep = step;
            }

            // Truck Selection
            document.querySelectorAll('.truck-card').forEach(function(card) {
                card.addEventListener('click', function() {
                    // Deselect all truck cards
                    document.querySelectorAll('.truck-card').forEach(function(c) {
                        c.classList.remove('selected');
                    });
                    
                    // Select clicked card
                    this.classList.add('selected');
                    
                    // Save truck data
                    formData.truck.id = this.dataset.truckId;
                    formData.truck.type = this.querySelector('.truck-title').textContent;
                    formData.truck.price = parseFloat(this.dataset.truckPrice);
                });
            });

            // Payment Method Selection
            document.querySelectorAll('.payment-method').forEach(function(method) {
                method.addEventListener('click', function() {
                    // Deselect all payment methods
                    document.querySelectorAll('.payment-method').forEach(function(m) {
                        m.classList.remove('selected');
                    });
                    
                    // Select clicked method
                    this.classList.add('selected');
                    
                    // Save payment method
                    formData.paymentMethod = this.dataset.payment;
                });
            });

            // Update Summary
            function updateSummary() {
                document.getElementById('step3Next').textContent = 'loading..';
                setTimeout(() => {
                    const cname = formData.deliveryCity;
                    const prc = formData.truck.price;

                    fetch('back_calc.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ cname, prc })
                    })
                    .then(res => res.text())
                    .then(text => {
                        console.log("Raw response:", text);
                        const data = JSON.parse(text);
                        if (data.status === 'success') {
                            const result = data.total;
                            console.log("Total:", result);
                            document.getElementById('summaryPickup').textContent = formData.pickupCity;
                            document.getElementById('summaryDelivery').textContent = formData.deliveryCity;
                            document.getElementById('summaryDateTime').textContent = `${formatDate(formData.pickupDate)} at ${formData.pickupTime}`;
                            document.getElementById('summaryCargoType').textContent = formData.cargoType;
                            document.getElementById('summaryCargoWeight').textContent = `${formData.cargoWeight} kg`;
                            
                            document.getElementById('summaryTruckType').textContent = formData.truck.type;
                            document.getElementById('summaryTruckPrice').textContent = `Tsh ${formData.truck.price}/km`;
                            
                            // Update additional services
                            const servicesContainer = document.getElementById('additionalServicesSummary');
                            servicesContainer.innerHTML = '';
                            
                            if (formData.additionalServices.length === 0) {
                                servicesContainer.innerHTML = `
                                    <div class="summary-row">
                                        <div class="summary-label">No additional services selected</div>
                                        <div class="summary-value">Tsh 0</div>
                                    </div>
                                `;
                            } else {
                                formData.additionalServices.forEach(function(service) {
                                    servicesContainer.innerHTML += `
                                        <div class="summary-row">
                                            <div class="summary-label">${service.name}</div>
                                            <div class="summary-value">Tsh ${service.price}</div>
                                        </div>
                                    `;
                                });
                            }
                            
                            // Calculate and update total price
                            function calculateTotalPrice() {
                                let total = result;
                                
                                formData.additionalServices.forEach(function(service) {
                                    total += service.price;
                                });
                                
                                return total;
                            }
                            const totalPrice = calculateTotalPrice();
                            document.getElementById('summaryTotalPrice').textContent = `Tsh ${totalPrice}`;
                        } else {
                            console.error('error:', data.message);
                        }
                    })
                    .catch(err => {
                        console.error('Fetch error:', err);
                    });

                }, 2000);
            }

            function formatDate(dateString) {
                const date = new Date(dateString);
                return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
            }

            // Submit Booking
            document.getElementById('submitBooking').addEventListener('click', function() {
                // Validate payment method
                if (!formData.paymentMethod) {
                    alert('Please select a payment method');
                    return;
                }
                
                // Show loading spinner
                document.getElementById('loadingSpinner').classList.add('active');
                
                // Simulate processing
                setTimeout(function() {
                    // Hide spinner
                    document.getElementById('loadingSpinner').classList.remove('active');
                    
                    // Generate booking ID
                    const bookingId = generateBookingId();
                    
                    // Set booking ID in success modal
                    document.getElementById('bookingId').textContent = bookingId;

                    // Store booking in localStorage
                    storeBooking(bookingId);
                    
                    // Set track shipment button URL
                    const trackShipmentBtn = document.getElementById('trackShipmentBtn');
                    trackShipmentBtn.setAttribute('href', `dashboard.php?bid=${bookingId}`);
                    
                    // Show success modal
                    document.getElementById('successModal').classList.add('active');
                }, 2000);
            });

            function generateBookingId() {
                const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                let id = 'TRK-';
                
                for (let i = 0; i < 6; i++) {
                    id += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                
                id += '-';
                
                for (let i = 0; i < 3; i++) {
                    id += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                
                return id;
            }

            function storeBooking(bookingId) {
                const userEmail = "<?php echo htmlspecialchars($uemail, ENT_QUOTES); ?>";
                const tp = document.getElementById('summaryTotalPrice').innerText;
                const tp2 = parseFloat(tp.replace(/[^\d.]/g, ''));
                // alert(tp2);
                //Create booking object
                const booking = {
                    id: bookingId,
                    email: userEmail,
                    phonenumber: formData.phonenumber,
                    pickupCity: formData.pickupCity,
                    deliveryCity: formData.deliveryCity,
                    pickupDate: formData.pickupDate,
                    pickupTime: formData.pickupTime,
                    cargoType: formData.cargoType,
                    cargoWeight: formData.cargoWeight,
                    truckType: formData.truck.type,
                    price: tp2,
                    status: 'pending',
                    createdAt: new Date().toISOString()
                };
                // Use inside fetch response:
                fetch('submit-booking.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(booking)
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        showAlert('✅ Booking submitted successfully! Booking ID: ' + data.id, 'success');
                    } else {
                        showAlert('❌ Failed to submit booking: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    showAlert('❌ Network error: ' + error.message, 'warning');
                });
            }

            function showAlert(message, type = 'success') {
                const alertBox = document.getElementById('alertBox');
                alertBox.innerText = message;
                alertBox.className = `custom-alert ${type} show`;

                // Auto-hide after 4 seconds
                setTimeout(() => {
                    alertBox.classList.remove('show');
                }, 4000);
            }
        });
    </script>
</body>
</html>