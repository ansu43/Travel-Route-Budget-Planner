const map = L.map('map').setView([28.3, 84], 7);

// Base map layer
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

let startMarker = null;
let endMarker = null;
let routingControl = null;
const distanceDisplay = document.getElementById('distance');

let startCity = '';
let endCity = '';

// Listen for manual location typing
document.getElementById('startLocationInput').addEventListener('change', function() {
  const query = this.value.trim();
  if (query) searchLocation(query, 'start');
});

document.getElementById('endLocationInput').addEventListener('change', function() {
  const query = this.value.trim();
  if (query) searchLocation(query, 'end');
});


map.on('click', function(e) {
  if (!startMarker) {
    startMarker = L.marker(e.latlng, { draggable: true }).addTo(map);
    getCityName(e.latlng, 'start', startMarker);

  } else if (!endMarker) {
    endMarker = L.marker(e.latlng, { draggable: true }).addTo(map);
    getCityName(e.latlng, 'end', endMarker);

    drawRoute(startMarker.getLatLng(), endMarker.getLatLng());

    // Allow dragging to update route and city name
    startMarker.on('dragend', function(ev) {
      getCityName(ev.target.getLatLng(), 'start', startMarker);
      updateRoute();
    });

    endMarker.on('dragend', function(ev) {
      getCityName(ev.target.getLatLng(), 'end', endMarker);
      updateRoute();
    });
  }
});

function drawRoute(start, end) {
  if (routingControl) {
    map.removeControl(routingControl);
  }

  routingControl = L.Routing.control({
    waypoints: [start, end],
    routeWhileDragging: false,
    show: false,
    addWaypoints: false,
    createMarker: function() { return null; }
  }).addTo(map);

  routingControl.on('routesfound', function(e) {
    const route = e.routes[0];
    const distanceInKm = (route.summary.totalDistance / 1000).toFixed(2);
    
    // Update display and form field
    distanceDisplay.textContent = `${distanceInKm} km`;
    document.getElementById('distanceInput').value = distanceInKm;

    console.log(`Start City: ${startCity}, End City: ${endCity}, Distance: ${distanceInKm} km`);
  });
}


function updateRoute() {
  if (startMarker && endMarker) {
    drawRoute(startMarker.getLatLng(), endMarker.getLatLng());
  }
}

function resetRoute() {
  if (startMarker) map.removeLayer(startMarker);
  if (endMarker) map.removeLayer(endMarker);
  if (routingControl) map.removeControl(routingControl);

  startMarker = null;
  endMarker = null;
  routingControl = null;
  startCity = '';
  endCity = '';
  distanceDisplay.textContent = '0 km';
}

// Reverse geocoding function
function getCityName(latlng, type, marker) {
  const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${latlng.lat}&lon=${latlng.lng}`;

  fetch(url)
    .then(response => response.json())
    .then(data => {
      let city = data.address.city || data.address.town || data.address.village || data.address.county || 'Unknown Location';

      if (type === 'start') {
        startCity = city;
      } else {
        endCity = city;
      }

      // Update popup with city name
      marker.bindPopup(`${type === 'start' ? 'Start' : 'End'}: ${city}`).openPopup();
    })
    .catch(err => {
      console.error('Error fetching city name:', err);
    });
}

function getCityName(latlng, type, marker) {
  const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${latlng.lat}&lon=${latlng.lng}`;

  fetch(url)
    .then(response => response.json())
    .then(data => {
      let city = data.address.city || data.address.town || data.address.village || data.address.county || 'Unknown Location';

      if (type === 'start') {
        startCity = city;
        document.getElementById('startLocationInput').value = city; // Fill form
      } else {
        endCity = city;
        document.getElementById('endLocationInput').value = city; // Fill form
      }

      // Update popup with city name
      marker.bindPopup(`${type === 'start' ? 'Start' : 'End'}: ${city}`).openPopup();
    })
    .catch(err => {
      console.error('Error fetching city name:', err);
    });
}

// Forward geocoding: from name → coordinates
function searchLocation(query, type) {
  const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`;

  fetch(url)
    .then(res => res.json())
    .then(data => {
      if (data.length > 0) {
        const lat = parseFloat(data[0].lat);
        const lon = parseFloat(data[0].lon);
        const latlng = { lat, lng: lon };

        if (type === 'start') {
          if (startMarker) map.removeLayer(startMarker);
          startMarker = L.marker(latlng, { draggable: true }).addTo(map);
          startCity = query;
          startMarker.bindPopup(`Start: ${query}`).openPopup();
          startMarker.on('dragend', function(ev) {
            getCityName(ev.target.getLatLng(), 'start', startMarker);
            updateRoute();
          });
        } else {
          if (endMarker) map.removeLayer(endMarker);
          endMarker = L.marker(latlng, { draggable: true }).addTo(map);
          endCity = query;
          endMarker.bindPopup(`End: ${query}`).openPopup();
          endMarker.on('dragend', function(ev) {
            getCityName(ev.target.getLatLng(), 'end', endMarker);
            updateRoute();
          });
        }

        // If both points exist, draw route
        if (startMarker && endMarker) {
          drawRoute(startMarker.getLatLng(), endMarker.getLatLng());
        }

        map.setView(latlng, 10);
      } else {
        alert("Location not found!");
      }
    })
    .catch(err => console.error(err));
}
