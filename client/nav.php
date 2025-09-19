<header>
        <div class="topbar">
            <div class="logo">
                <h1>TruckEase-Client</h1>
            </div>
            <div class="nav-links">
                <a href="dashboard.php" class="active">Track Shipment</a>
                <a href="booking.php">Book a Truck</a>
                <a href="shipments.php">My Shipments</a>
                <a href="logout.php">Logout</a>
            </div>
            <div class="profile-menu">
                <button class="profile-btn" id="profileBtn">
                    <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0iIzMzMyI+PHBhdGggZD0iTTEyIDJDNi40NzcgMiAyIDYuNDc3IDIgMTJzNC40NzcgMTAgMTAgMTAgMTAtNC40NzcgMTAtMTBTMTcuNTIzIDIgMTIgMnptMCAzLjVjMS45MyAwIDMuNSAxLjU3IDMuNSAzLjVzLTEuNTcgMy41LTMuNSAzLjUtMy41LTEuNTctMy41LTMuNSAxLjU3LTMuNSAzLjUtMy41em03IDEwLjVhOC4xMiA4LjEyIDAgMDEtMyAzLjYgOC4xMiA4LjEyIDAgMDEtOCAwIDguMTIgOC4xMiAwIDAxLTMtMy42YzEuMTMtMy4yIDQuMi01LjUgNy41LTUuNXM2LjM3IDIuMyA3LjUgNS41eiIvPjwvc3ZnPg==" alt="Profile">
                    <span><?php echo $row['firstname'] . " " . $row['lastname']; ?></span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu" id="dropdownMenu">
                    <ul>
                        <li><a href="#"><i class="fas fa-user"></i> My Profile</a></li>
                        <li><a href="shipments.php"><i class="fas fa-truck"></i> My Shipments</a></li>
                        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </header>