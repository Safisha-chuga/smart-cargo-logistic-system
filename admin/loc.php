<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Real-Time Truck Tracker</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif;
      background-color:rgb(255, 255, 255);
      color: black;
    }

    header {
      background-color:rgb(255, 255, 255);
      padding: 1rem;
      text-align: center;
      font-size: 1.5rem;
      font-weight: bold;
      border-bottom: 2px solid #444;
      position: relative;
    }

    .top-left-btn {
      position: absolute;
      top: 12px;
      left: 12px;
      background-color: #5D5CDE;
      color: white;
      border: none;
      border-radius: 5px;
      padding: 8px 12px;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
      box-shadow: 0 2px 5px rgba(0,0,0,0.4);
      transition: background 0.3s;
    }

    .top-left-btn:hover {
      background-color: #4a49c4;
    }

    #map {
      height: 75vh;
      max-width: 97%;
      margin: 20px;
      border-radius: 10px;
      border: 1px dotted rgba(0, 0, 0, 1);
      box-shadow: 1px 1px 10px 5px rgba(0, 0, 0, 0.3);
    }

    .info-panel {
      background: #5D5CDE;
      padding: 1rem;
      display: flex;
      justify-content: space-around;
      align-items: center;
      margin: 10px;
      margin-left: 20px;
      width: 80%;
      border-radius: 10px;
      box-shadow: 1px 1px 3px 1px rgba(0, 0, 0, 0.3);
    }

    .info-panel div {
      margin: 0 10px;
      text-align: center;
    }

    .info-panel div span {
      display: block;
      font-size: 1.2rem;
      font-weight: bold;
      margin-top: 5px;
      color:rgb(255, 255, 255);
    }

    @media (max-width: 600px) {
      .info-panel {
        flex-direction: column;
        gap: 10px;
      }
    }

    .status {
      font-weight: bold;
      padding: 4px 8px;
      border-radius: 5px;
    }

    .status.moving {
      background: #2ecc71;
      color: #000;
    }

    .status.stopped {
      background: #e74c3c;
      color: #000;
    }
  </style>
</head>
<body>
  <header>
    <a class="top-left-btn" href="drivers.php">← Drivers</a>
    Truck Location Tracker
  </header>

  <div id="map"></div>

  <div class="info-panel">
    <div>
      Driver Name
      <span id="truck-id">--</span>
    </div>
    <div>
      Status
      <span id="truck-status" class="status">--</span>
    </div>
    <div>
      Email
      <span id="truck-speed">--</span>
    </div>
    <div>
      Mobile
      <span id="truck-mobile">--</span>
    </div>
    <div>
      Last Update
      <span id="last-update">--</span>
    </div>
  </div>

  <!-- Leaflet JS -->
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script>
    const urlParams = new URLSearchParams(window.location.search);
    const truckId = urlParams.get('id') || 'TRUCK001';
    document.getElementById('truck-id').textContent = truckId;

    const map = L.map('map').setView([-6.8, 39.28], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = null;

    const truckIcon = L.divIcon({
      html: `
        <div style="
          background-color: #5D5CDE;
          width: 30px;
          height: 30px;
          border-radius: 50%;
          border: 3px solid white;
          display: flex;
          align-items: center;
          justify-content: center;
          box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        ">
          <svg width="16" height="16" fill="white" viewBox="0 0 24 24">
            <path d="M20,8h-3V4H3C1.89,4 1,4.89 1,6v9c0,1.11 0.89,2 2,2h1c0,1.66 1.34,3 3,3s3-1.34 3-3h6c0,1.66 1.34,3 3,3s3-1.34 3-3h1c1.11,0 2-0.89 2-2v-5C23,8.89 22.11,8 21,8zM7,18.5c-0.83,0 -1.5-0.67 -1.5-1.5s0.67-1.5 1.5-1.5s1.5,0.67 1.5,1.5S7.83,18.5 7,18.5zM19,18.5c-0.83,0 -1.5-0.67 -1.5-1.5s0.67-1.5 1.5-1.5s1.5,0.67 1.5,1.5S19.83,18.5 19,18.5zM17,8V6h3l1,2H17z"/>
          </svg>
        </div>
      `,
      className: '',
      iconSize: [30, 30],
      iconAnchor: [15, 15]
    });

    async function fetchTruckLocation(id) {
      try {
        const res = await fetch(`map.php?id=${id}`);
        const data = await res.json();

        if (data.error) {
          console.error(data.error);
          return;
        }

        const { lat, lng, name, email, mobile, status, timestamp } = data;
        const latlng = [lat, lng];

        if (!marker) {
          marker = L.marker(latlng, { icon: truckIcon }).addTo(map);
          map.setView(latlng, 16);
        } else {
          marker.setLatLng(latlng);
        }

        // Update info
        document.getElementById('truck-id').textContent = name;
        document.getElementById('truck-speed').textContent = email;
        document.getElementById('truck-status').textContent = status;
        document.getElementById('truck-mobile').textContent = mobile;
        document.getElementById('truck-status').className = `status ${status.toLowerCase()}`;
        document.getElementById('last-update').textContent = new Date(timestamp).toLocaleTimeString();
      } catch (err) {
        console.error("Fetch error:", err);
      }
    }

    fetchTruckLocation(truckId);
    setInterval(() => fetchTruckLocation(truckId), 3000);
  </script>
</body>
</html>
