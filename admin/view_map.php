<?php
include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'] ?? '';
if(!isset($admin_id)){
   header('location:admin_login.php');
   exit();
}

$user_id = $_GET['user_id'];

$select = $conn->prepare("SELECT latitude, longitude, name FROM users WHERE id=?");
$select->execute([$user_id]);
$user = $select->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Delivery Map | Admin</title>

   <script src="https://cdn.tailwindcss.com"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

   <!-- Leaflet CSS -->
   <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

   <style>
      * { font-family: 'Inter', sans-serif; }
      #map { border-radius: 0.75rem; overflow: hidden; z-index: 1; }
      .stat-card { transition: all 0.3s ease; }
      .stat-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); }
      .step-item:hover { background: #f9fafb; }
      .leaflet-popup-content-wrapper { border-radius: 12px; }
   </style>
</head>
<body class="bg-gray-50">

<?php include '../components/admin_header.php' ?>

<!-- Page Header -->
<div class="bg-gradient-to-r from-indigo-600 to-purple-600 py-8 px-4">
   <div class="max-w-5xl mx-auto flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
         <h1 class="text-3xl font-bold text-white mb-1">Delivery Map</h1>
         <p class="text-indigo-100">
            <i class="fas fa-user mr-2"></i>
            <?php if(!empty($user['name'])): ?>
               Customer: <span class="font-semibold"><?= htmlspecialchars($user['name']); ?></span>
            <?php else: ?>
               User ID: #<?= htmlspecialchars($user_id); ?>
            <?php endif; ?>
         </p>
      </div>
      <a href="placed_orders.php" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white/20 hover:bg-white/30 text-white font-medium rounded-xl transition-all text-sm">
         <i class="fas fa-arrow-left text-xs"></i>
         Back to Orders
      </a>
   </div>
</div>

<!-- Stats -->
<div class="max-w-5xl mx-auto px-4 -mt-6 mb-6">
   <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div class="stat-card bg-white rounded-xl shadow-lg p-6 flex items-center gap-4">
         <div class="p-3 bg-indigo-100 rounded-xl">
            <i class="fas fa-route text-2xl text-indigo-600"></i>
         </div>
         <div>
            <p class="text-sm text-gray-500">Distance</p>
            <h3 class="text-2xl font-bold text-gray-900" id="distanceVal">—</h3>
            <p class="text-xs text-gray-400">kilometers</p>
         </div>
      </div>
      <div class="stat-card bg-white rounded-xl shadow-lg p-6 flex items-center gap-4">
         <div class="p-3 bg-purple-100 rounded-xl">
            <i class="fas fa-clock text-2xl text-purple-600"></i>
         </div>
         <div>
            <p class="text-sm text-gray-500">Est. Delivery</p>
            <h3 class="text-2xl font-bold text-gray-900" id="timeVal">—</h3>
            <p class="text-xs text-gray-400">minutes</p>
         </div>
      </div>
      <div class="stat-card bg-white rounded-xl shadow-lg p-6 flex items-center gap-4">
         <div class="p-3 bg-green-100 rounded-xl">
            <i class="fas fa-map-marker-alt text-2xl text-green-600"></i>
         </div>
         <div>
            <p class="text-sm text-gray-500">Coordinates</p>
            <h3 class="text-sm font-bold text-gray-900" id="coordsDisplay">—</h3>
            <p class="text-xs text-gray-400">lat, lng</p>
         </div>
      </div>
   </div>
</div>

<!-- Map + Directions -->
<div class="max-w-5xl mx-auto px-4 pb-10">

   <!-- Map Card -->
   <div class="bg-white rounded-2xl shadow-lg p-4 mb-4">
      <div class="flex items-center justify-between mb-4 px-2">
         <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
            <i class="fas fa-map text-indigo-500"></i> Route Overview
         </h2>
         <div class="flex items-center gap-4 text-sm text-gray-500">
            <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-indigo-500 inline-block"></span> Shop</span>
            <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-purple-500 inline-block"></span> Customer</span>
         </div>
      </div>
      <div id="map" style="height: 450px;"></div>
      <p class="text-center text-sm text-gray-500 mt-3" id="summaryLabel">Calculating route...</p>
   </div>

   <!-- Turn-by-turn directions -->
   <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
      <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
         <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
            <i class="fas fa-list-ul text-indigo-500"></i> Turn-by-Turn Directions
         </h2>
         <span class="text-sm text-gray-400" id="stepsCount"></span>
      </div>
      <div id="directionsPanel" class="divide-y divide-gray-100 max-h-80 overflow-y-auto">
         <div class="px-6 py-5 text-sm text-gray-400 text-center">
            <i class="fas fa-spinner fa-spin mr-2"></i> Loading directions...
         </div>
      </div>
   </div>

</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
const USER_LAT = parseFloat("<?= $user['latitude'] ?? 0; ?>");
const USER_LNG = parseFloat("<?= $user['longitude'] ?? 0; ?>");
const SHOP_LAT = 27.639571311607284;
const SHOP_LNG = 85.51692536134826;

document.getElementById('coordsDisplay').textContent = USER_LAT.toFixed(4) + ', ' + USER_LNG.toFixed(4);

// Init Leaflet map
const map = L.map('map').setView(
   [(USER_LAT + SHOP_LAT) / 2, (USER_LNG + SHOP_LNG) / 2], 13
);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
   attribution: '© OpenStreetMap contributors'
}).addTo(map);

// Custom shop marker (indigo)
const shopIcon = L.divIcon({
   html: `<div style="
      width:36px;height:36px;border-radius:50%;
      background:#6366f1;border:3px solid #fff;
      box-shadow:0 2px 8px rgba(0,0,0,0.3);
      display:flex;align-items:center;justify-content:center;
      color:white;font-weight:bold;font-size:13px;font-family:Inter,sans-serif;">
      S
   </div>`,
   className: '',
   iconSize: [36, 36],
   iconAnchor: [18, 18],
   popupAnchor: [0, -20],
});

// Custom customer marker (purple)
const userIcon = L.divIcon({
   html: `<div style="
      width:36px;height:36px;border-radius:50%;
      background:#a78bfa;border:3px solid #fff;
      box-shadow:0 2px 8px rgba(0,0,0,0.3);
      display:flex;align-items:center;justify-content:center;
      color:white;font-weight:bold;font-size:13px;font-family:Inter,sans-serif;">
      C
   </div>`,
   className: '',
   iconSize: [36, 36],
   iconAnchor: [18, 18],
   popupAnchor: [0, -20],
});

L.marker([SHOP_LAT, SHOP_LNG], { icon: shopIcon })
   .addTo(map)
   .bindPopup('<b>🏪 Our Shop</b>');

L.marker([USER_LAT, USER_LNG], { icon: userIcon })
   .addTo(map)
   .bindPopup('<b>📍 Customer Location</b>');

// Haversine fallback
function haversine(lat1, lon1, lat2, lon2) {
   const R = 6371;
   const dLat = (lat2 - lat1) * Math.PI / 180;
   const dLon = (lon2 - lon1) * Math.PI / 180;
   const a = Math.sin(dLat/2)**2 + Math.cos(lat1*Math.PI/180) * Math.cos(lat2*Math.PI/180) * Math.sin(dLon/2)**2;
   return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
}

function showFallback() {
   const dist = haversine(SHOP_LAT, SHOP_LNG, USER_LAT, USER_LNG);
   const mins = (dist / 30) * 60;
   L.polyline([[SHOP_LAT, SHOP_LNG], [USER_LAT, USER_LNG]], {
      color: '#6366f1', weight: 4, opacity: 0.7, dashArray: '8, 8'
   }).addTo(map);
   document.getElementById('distanceVal').textContent = dist.toFixed(2);
   document.getElementById('timeVal').textContent = Math.round(mins);
   document.getElementById('summaryLabel').textContent =
      '📍 ' + dist.toFixed(2) + ' km (straight line) · ~' + Math.round(mins) + ' mins';
   document.getElementById('directionsPanel').innerHTML =
      '<div class="px-6 py-5 text-sm text-orange-500 text-center"><i class="fas fa-exclamation-triangle mr-2"></i>Road directions unavailable. Showing straight-line route.</div>';
}

// OSRM — free, no API key needed
const osrmUrl = `https://router.project-osrm.org/route/v1/driving/${SHOP_LNG},${SHOP_LAT};${USER_LNG},${USER_LAT}?overview=full&geometries=geojson&steps=true&annotations=false`;

fetch(osrmUrl)
.then(res => res.json())
.then(data => {
   if (!data.routes || !data.routes[0]) { showFallback(); return; }

   const route   = data.routes[0];
   const leg     = route.legs[0];
   const coords  = route.geometry.coordinates.map(c => [c[1], c[0]]); // [lng,lat] -> [lat,lng]

   // Draw route line
   const routeLine = L.polyline(coords, {
      color: '#6366f1', weight: 5, opacity: 0.85
   }).addTo(map);
   map.fitBounds(routeLine.getBounds(), { padding: [40, 40] });

   // Update stats
   const distKm = (route.distance / 1000).toFixed(2);
   const mins   = Math.round(route.duration / 60);
   document.getElementById('distanceVal').textContent = distKm;
   document.getElementById('timeVal').textContent     = mins;
   document.getElementById('summaryLabel').textContent =
      '📍 ' + distKm + ' km via road · Estimated delivery: ~' + mins + ' mins';

   // Turn-by-turn steps
   const steps = leg.steps;
   document.getElementById('stepsCount').textContent = steps.length + ' steps';

   const maneuverIcons = {
      'straight':        'fa-arrow-up',
      'turn':            'fa-turn-right',
      'slight turn':     'fa-turn-right',
      'sharp turn':      'fa-turn-right',
      'roundabout':      'fa-rotate-right',
      'rotary':          'fa-rotate-right',
      'depart':          'fa-play',
      'arrive':          'fa-flag-checkered',
      'merge':           'fa-code-merge',
      'fork':            'fa-code-branch',
      'end of road':     'fa-turn-right',
      'use lane':        'fa-arrow-up',
      'new name':        'fa-arrow-up',
      'notification':    'fa-circle-info',
   };

   const panel = document.getElementById('directionsPanel');
   panel.innerHTML = steps.map((step, i) => {
      const type     = step.maneuver.type || 'straight';
      const modifier = step.maneuver.modifier || '';
      const isLeft   = modifier.includes('left');
      let icon       = maneuverIcons[type] || 'fa-circle-dot';
      // Fix left turns
      if ((type === 'turn' || type === 'slight turn' || type === 'sharp turn') && isLeft) {
         icon = 'fa-turn-left';
      }
      const isFirst  = i === 0;
      const isLast   = i === steps.length - 1;
      const bgColor  = isFirst ? 'background:#eef2ff;color:#6366f1;'
                     : isLast  ? 'background:#f5f3ff;color:#8b5cf6;'
                     :           'background:#f3f4f6;color:#6b7280;';
      const distText = step.distance >= 1000
         ? (step.distance / 1000).toFixed(1) + ' km'
         : Math.round(step.distance) + ' m';
      const durText  = step.duration < 60
         ? Math.round(step.duration) + ' sec'
         : Math.round(step.duration / 60) + ' min';
      const instruc  = step.name ? (type.charAt(0).toUpperCase() + type.slice(1)) + (modifier ? ' ' + modifier : '') + ' onto <b>' + step.name + '</b>' : (type.charAt(0).toUpperCase() + type.slice(1));
      const stepLat  = step.maneuver.location[1];
      const stepLng  = step.maneuver.location[0];

      return `<div class="step-item flex items-start gap-4 px-6 py-4 transition-colors cursor-pointer" onclick="map.setView([${stepLat},${stepLng}], 17)">
         <div style="flex-shrink:0;width:32px;height:32px;border-radius:50%;${bgColor}display:flex;align-items:center;justify-content:center;margin-top:2px;">
            <i class="fas ${icon}" style="font-size:11px;"></i>
         </div>
         <div style="flex:1;min-width:0;">
            <p class="text-sm text-gray-800 font-medium">${instruc}</p>
            <p class="text-xs text-gray-400 mt-0.5">${distText} · ${durText}</p>
         </div>
         <span class="text-xs text-gray-300 font-mono" style="flex-shrink:0;">${i + 1}</span>
      </div>`;
   }).join('');
})
.catch(() => showFallback());
</script>

</body>
</html>