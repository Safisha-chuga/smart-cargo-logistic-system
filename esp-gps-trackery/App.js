import React, { useState, useEffect, useRef } from 'react';
import { View, Text, TextInput, Button, StyleSheet, Image, Alert, ActivityIndicator, SafeAreaView, TouchableOpacity } from 'react-native';
import * as Location from 'expo-location';
import MapView, { Marker, Polyline } from 'react-native-maps';
import truckIcon from './assets/truck.png';

export default function App() {
  const [espID, setEspID] = useState('');
  const [tc, settc] = useState('');
  const [espPass, setEspPass] = useState('');
  const [isLoggedIn, setIsLoggedIn] = useState(false);
  const [location, setLocation] = useState(null);
  const [coordsLine, setCoordsLine] = useState([]);
  const [espIP, setEspIP] = useState('192.168.9.192');
  const [serverIP, setServerIP] = useState('192.168.9.107');
  const [pickupCity, setPickupCity] = useState('');
  const [deliveryCity, setDeliveryCity] = useState('');
  const [region, setRegion] = useState(null);
  const [zoomLevel, setZoomLevel] = useState(0.05);
  const mapRef = useRef(null);
  const mapLightStyle = [
  {
    elementType: 'geometry',
    stylers: [{ color: '#f5f5f5' }],
  },
  {
    elementType: 'labels.text.fill',
    stylers: [{ color: '#616161' }],
  },
  {
    elementType: 'labels.text.stroke',
    stylers: [{ color: '#f5f5f5' }],
  },
  {
    featureType: 'road',
    elementType: 'geometry',
    stylers: [{ color: '#ffffff' }],
  },
  {
    featureType: 'road.arterial',
    elementType: 'labels.text.fill',
    stylers: [{ color: '#757575' }],
  },
  {
    featureType: 'poi',
    elementType: 'geometry',
    stylers: [{ color: '#eeeeee' }],
  },
  {
    featureType: 'water',
    elementType: 'geometry',
    stylers: [{ color: '#c9c9c9' }],
  },
];
const darkMapStyle = [
  { elementType: 'geometry', stylers: [{ color: '#212121' }] },
  { elementType: 'labels.icon', stylers: [{ visibility: 'off' }] },
  { elementType: 'labels.text.fill', stylers: [{ color: '#757575' }] },
  { elementType: 'labels.text.stroke', stylers: [{ color: '#212121' }] },
  {
    featureType: 'administrative',
    elementType: 'geometry',
    stylers: [{ color: '#757575' }],
  },
  {
    featureType: 'poi',
    elementType: 'labels.text.fill',
    stylers: [{ color: '#616161' }],
  },
  {
    featureType: 'poi.park',
    elementType: 'geometry',
    stylers: [{ color: '#181818' }],
  },
  {
    featureType: 'road',
    elementType: 'geometry.fill',
    stylers: [{ color: '#2c2c2c' }],
  },
  {
    featureType: 'road',
    elementType: 'labels.text.fill',
    stylers: [{ color: '#8a8a8a' }],
  },
  {
    featureType: 'transit',
    elementType: 'geometry',
    stylers: [{ color: '#2f3948' }],
  },
  {
    featureType: 'water',
    elementType: 'geometry',
    stylers: [{ color: '#000000' }],
  },
];
const indrivemap = [
  {
    "elementType": "geometry",
    "stylers": [
      {
        "color": "#f5f5f5"
      }
    ]
  },
  {
    "elementType": "labels.icon",
    "stylers": [
      {
        "visibility": "off"
      }
    ]
  },
  {
    "elementType": "labels.text.fill",
    "stylers": [
      {
        "color": "#616161"
      }
    ]
  },
  {
    "elementType": "labels.text.stroke",
    "stylers": [
      {
        "color": "#ffffff"
      }
    ]
  },
  {
    "featureType": "administrative",
    "elementType": "geometry",
    "stylers": [
      {
        "color": "#bdbdbd"
      }
    ]
  },
  {
    "featureType": "road",
    "elementType": "geometry",
    "stylers": [
      {
        "color": "#e0e0e0"
      }
    ]
  },
  {
    "featureType": "road.arterial",
    "elementType": "geometry",
    "stylers": [
      {
        "color": "#cccccc"
      }
    ]
  },
  {
    "featureType": "road.local",
    "elementType": "geometry",
    "stylers": [
      {
        "color": "#ffffff"
      }
    ]
  },
  {
    "featureType": "poi",
    "elementType": "geometry",
    "stylers": [
      {
        "color": "#c8e6c9"
      }
    ]
  },
  {
    "featureType": "water",
    "elementType": "geometry",
    "stylers": [
      {
        "color": "#b3e5fc"
      }
    ]
  }
];
const [isDarkMode, setIsDarkMode] = useState(false);
  const [isLoading, setIsLoading] = useState(false);


  useEffect(() => {
    if (isLoggedIn) {
      requestLocation();
      fetchCities();
    }
  }, [isLoggedIn]);

  useEffect(() => {
    let interval;
    if (isLoggedIn && location) {
      interval = setInterval(() => {
        console.log('hi');
        updateLocation();
      }, 5000);
    }
    return () => clearInterval(interval);
  }, [isLoggedIn, location, updateLocation]);

  const handleLogin = async () => {
    setIsLoading(true);
    try {
      const res = await fetch(`http://${espIP}/login`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `esp_id=${espID}&esp_pass=${espPass}`,
      });
      const text = await res.text();
      if (text.includes('auth_ok')) {
        setIsLoggedIn(true);
      } else {
        Alert.alert('Login failed');
      }
    } catch (err) {
      Alert.alert('ESP not reachable');
    }
    setIsLoading(false);
  };

  const requestLocation = async () => {
    const { status } = await Location.requestForegroundPermissionsAsync();
    if (status !== 'granted') {
      Alert.alert('Permission to access location was denied');
      return;
    }
    const loc = await Location.getCurrentPositionAsync({});
    setLocation(loc.coords);
    setRegion({
      latitude: loc.coords.latitude,
      longitude: loc.coords.longitude,
      latitudeDelta: zoomLevel,
      longitudeDelta: zoomLevel,
    });
  };

  const updateLocation = async () => {
    const loc = await Location.getCurrentPositionAsync({});
    setLocation(loc.coords);
    setRegion(prev => ({
      ...prev,
      latitude: loc.coords.latitude,
      longitude: loc.coords.longitude
    }));

    // Upload to server
    const rs = await fetch(`http://${serverIP}:9090/gps/gps_update.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `esp_id=${encodeURIComponent(espID)}&lat=${encodeURIComponent(loc.coords.latitude)}&lng=${encodeURIComponent(loc.coords.longitude)}`,
    });

    const text = await rs.text();   // Get raw response as text first
    console.log('Server response:', text);

    try {
      const info = JSON.parse(text);
      if (info.success) {
        await getRoute(location, tc);
        console.log('Location update successful');
      } else {
        console.warn('Location update failed:', info.error || 'Unknown error');
      }
    } catch (err) {
      console.error('JSON parse error:', err);
    }

  };

  const fetchCities = async () => {
    try {
      const res = await fetch(`http://${serverIP}:9090/gps/get_booking.php?esp_id=${espID}`);
      const data = await res.json();
      if (data.pickupCity && data.deliveryCity) {
        setPickupCity(data.pickupCity);
        setDeliveryCity(data.deliveryCity);
        settc(data.deliveryCity);
        // Alert.alert('Fetched', `From: ${data.pickupCity} To: ${data.deliveryCity}`);
        await getRoute(location, data.deliveryCity);
      } else {
        Alert.alert('No pickup/delivery found');
      }
    } catch (e) {
      Alert.alert('Error fetching cities');
    }
  };

  const getRoute = async (fromLocation, toCity) => {
    const apiKey = '5b3ce3597851110001cf6248e6048134191a4bb5a0d4c7bb8ecaa04f';
    const getCoords = async (city) => {
      const res = await fetch(`https://api.openrouteservice.org/geocode/search?api_key=${apiKey}&text=${city}`);
      const data = await res.json();
      return data.features[0].geometry.coordinates;
    };

    try {
      const from = [fromLocation.longitude, fromLocation.latitude];
      const to = await getCoords(toCity);
      const res = await fetch('https://api.openrouteservice.org/v2/directions/driving-car/geojson', {
        method: 'POST',
        headers: {
          'Authorization': apiKey,
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({ coordinates: [from, to] }),
      });
      const data = await res.json();
      const routeCoords = data.features[0].geometry.coordinates.map(([lon, lat]) => ({
        latitude: lat,
        longitude: lon,
      }));
      setCoordsLine(routeCoords);
      console.log('route ok');
    } catch (err) {
      // Alert.alert('Error drawing route');
      console.log('Error drawing route');
    }
  };

  const handleZoom = (delta) => {
    const newZoom = Math.max(0.01, Math.min(1, zoomLevel + delta));
    setZoomLevel(newZoom);
    setRegion((prev) => ({
      ...prev,
      latitudeDelta: newZoom,
      longitudeDelta: newZoom
    }));
    mapRef.current?.animateToRegion({
      ...region,
      latitudeDelta: newZoom,
      longitudeDelta: newZoom
    }, 300);
  };

  const logout = () => {
    setIsLoggedIn(false);
    setEspID('');
    setEspPass('');
    setCoordsLine([]);
    setPickupCity('');
    setDeliveryCity('');
    setLocation(null);
  };

  if (!isLoggedIn) {
    return (
      <SafeAreaView style={styles.loginContainer}>
        <Text style={styles.loginHeader}>TRUCKEASE TRACKER</Text>
        <Text style={styles.loginSubHeader}>Sign in to continue</Text>
        
        <TextInput
          placeholder="GPS ID"
          value={espID}
          onChangeText={setEspID}
          style={styles.loginInput}
          placeholderTextColor="#888"
        />
        
        <TextInput
          placeholder="Your Password"
          value={espPass}
          onChangeText={setEspPass}
          style={styles.loginInput}
          secureTextEntry
          placeholderTextColor="#888"
        />
        
        <TouchableOpacity style={styles.loginButton} onPress={handleLogin} disabled={isLoading}>
          {isLoading ? (
            <ActivityIndicator color="#fff" />
          ) : (
            <Text style={styles.loginButtonText}>Login</Text>
          )}
        </TouchableOpacity>
      </SafeAreaView>
    );
  }

  if (!location || !region) {
    return (
      <SafeAreaView style={styles.container}>
        <Text>Getting location...</Text>
        <ActivityIndicator size="large" />
      </SafeAreaView>
    );
  }

  return (
    <View style={{ flex: 1 }}>
      <MapView
        ref={mapRef}
        style={{ flex: 1 }}
        region={region}
        zoomControlEnabled={false}
        showsUserLocation={false}
        showsMyLocationButton={false}
        customMapStyle={isDarkMode ? darkMapStyle : mapLightStyle}
      >
      <Marker coordinate={location} title="You" />

      {coordsLine.length > 0 && (
        <Polyline coordinates={coordsLine} strokeWidth={6} strokeColor="#006D77" />
      )}
    </MapView>

      {/* Zoom Buttons */}
      <View style={styles.zoomContainer}>
        <TouchableOpacity style={styles.zoomBtn} onPress={() => handleZoom(-0.01)}>
          <Text style={styles.zoomText}>＋</Text>
        </TouchableOpacity>
        <TouchableOpacity style={styles.zoomBtn} onPress={() => handleZoom(0.01)}>
          <Text style={styles.zoomText}>－</Text>
        </TouchableOpacity>
      </View>

      {/* Overlay Info Box */}
      <View style={styles.overlay}>
        <Text style={styles.overlayTextt}>Driver's Data</Text>
        <Text style={styles.overlayText}>GPS ID: {espID}</Text>
        <Text style={styles.overlayText}>Pickup City: {pickupCity}</Text>
        <Text style={styles.overlayText}>Delivery City: {deliveryCity}</Text>
        {/* <TouchableOpacity
          style={styles.modeToggleButton}
          onPress={() => setIsDarkMode(!isDarkMode)}
        >
          <Text style={styles.modeToggleText}>
            {isDarkMode ? 'Light Mode' : 'Dark Mode'}
          </Text>
        </TouchableOpacity> */}
        <TouchableOpacity style={styles.logoutButton} onPress={logout}>
          <Text style={styles.logoutButtonText}>Logout</Text>
        </TouchableOpacity>
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    padding: 20,
    paddingTop: 60,
    backgroundColor: '#fff',
  },
  header: {
    fontSize: 26,
    marginBottom: 20,
    textAlign: 'center',
  },
  input: {
    borderColor: '#888',
    borderWidth: 1,
    marginVertical: 10,
    padding: 12,
    borderRadius: 8,
  },
  overlay: {
    position: 'absolute',
    bottom: 20,
    left: 20,
    right: 20,
    backgroundColor: '#fff',
    padding: 18,
    borderRadius: 16,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.15,
    shadowRadius: 8,
    elevation: 6,
  },

  overlayText: {
    fontSize: 16,
    color: '#333',
    marginBottom: 8,
    fontWeight: '500',
  },

   overlayTextt: {
    fontSize: 20,
    color: 'black',
    marginBottom: 8,
    fontWeight: '900',
  },

  zoomContainer: {
    position: 'absolute',
    right: 10,
    top: 60,
    flexDirection: 'column',
    gap: 10,
  },
  zoomBtn: {
    backgroundColor: '#fff',
    padding: 10,
    marginBottom: 5,
    borderRadius: 6,
    elevation: 4,
    alignItems: 'center',
  },
  zoomText: {
    fontSize: 22,
    fontWeight: 'bold',
  },
loginContainer: {
  flex: 1,
  justifyContent: 'center',
  alignItems: 'center',
  backgroundColor: '#f9f9f9',
  padding: 24,
},

loginHeader: {
  fontSize: 32,
  color: '#000',
  fontWeight: '600',
  marginBottom: 10,
},

loginSubHeader: {
  fontSize: 16,
  color: '#555',
  marginBottom: 30,
},

loginInput: {
  width: '100%',
  height: 50,
  backgroundColor: '#fff',
  borderRadius: 10,
  paddingHorizontal: 16,
  fontSize: 16,
  color: '#000',
  marginBottom: 20,
  borderWidth: 1,
  borderColor: '#ddd',
  shadowColor: '#000',
  shadowOffset: { width: 0, height: 2 },
  shadowOpacity: 0.05,
  shadowRadius: 4,
  elevation: 2,
},

loginButton: {
  width: '100%',
  height: 50,
  backgroundColor: '#000',
  borderRadius: 10,
  justifyContent: 'center',
  alignItems: 'center',
  marginTop: 10,
},

loginButtonText: {
  color: '#fff',
  fontSize: 18,
  fontWeight: '600',
},
logoutButton: {
  marginTop: 12,
  backgroundColor: '#2A4F4F', // Uber-red shade
  paddingVertical: 12,
  borderRadius: 10,
  alignItems: 'center',
},

logoutButtonText: {
  color: '#fff',
  fontSize: 16,
  fontWeight: '600',
},
modeToggleButton: {
  marginTop: 12,
  backgroundColor: '#222',
  paddingVertical: 12,
  borderRadius: 10,
  alignItems: 'center',
},

modeToggleText: {
  color: '#fff',
  fontSize: 16,
  fontWeight: '600',
},
});

// best