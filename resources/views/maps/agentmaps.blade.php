<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Your Location - MoneyMe</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f5f7fa; color: #2d3748; }
        .navbar { background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 1rem 0; margin-bottom: 2rem; }
        .navbar-brand { font-weight: 700; color: #10b981; font-size: 1.3rem; }
        .container-main { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem 2rem; }
        .page-title { font-size: 1.8rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem; }
        .page-subtitle { color: #64748b; margin-bottom: 2rem; }
        .map-card { background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        #map { height: 500px; width: 100%; border-radius: 8px; margin-bottom: 1.5rem; }
        .btn { padding: 0.875rem 1.5rem; border-radius: 8px; font-weight: 600; border: none; cursor: pointer; transition: all 0.2s; width: 100%; font-size: 1rem; }
        .btn-primary { background: #10b981; color: white; }
        .btn-primary:hover { background: #059669; transform: translateY(-1px); }
        .btn-back { background: #e2e8f0; color: #475569; padding: 0.6rem 1.2rem; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.2s; display: inline-block; }
        .btn-back:hover { background: #cbd5e1; }
        #result { padding: 1rem; background: #d1fae5; border-radius: 8px; color: #065f46; margin-top: 1rem; }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="container-main">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <span class="navbar-brand">💰 MoneyMe Agent</span>
            <a href="{{ route('agent.agent_dashboard') }}" class="btn-back">← Back to Dashboard</a>
        </div>
    </div>
</nav>

<div class="container-main">
    <h1 class="page-title">📍 Set Your Location</h1>
    <p class="page-subtitle">Click on the map to select your agent location</p>
    
    <div class="map-card">
        <div id="map"></div>
        <button onclick="submitLocation()" class="btn btn-primary">Save Location</button>
        <div id="result"></div>
    </div>
</div>

<form id="locationForm" method="POST" action="{{ route('save.agent.location') }}">
    @csrf
    <input type="hidden" name="latitude" id="latInput">
    <input type="hidden" name="longitude" id="lngInput">
</form>

<script>
    let chosenLat = null;
    let chosenLng = null;
    let map;
    let marker = null;

    function initMap() {
        @if($data)
            const initialPos = { lat: {{ $data->latitude }}, lng: {{ $data->longitude }} };
        @else
            const initialPos = { lat: 33.8938, lng: 35.5018 };
        @endif

        map = new google.maps.Map(document.getElementById("map"), {
            zoom: 12,
            center: initialPos,
        });

        @if($data)
            marker = new google.maps.Marker({ position: initialPos, map: map });
            chosenLat = initialPos.lat;
            chosenLng = initialPos.lng;
            document.getElementById("result").innerHTML = "<b>✓ Saved Location:</b><br>Latitude: {{ $data->latitude }}<br>Longitude: {{ $data->longitude }}";
        @endif

        map.addListener("click", (event) => {
            chosenLat = event.latLng.lat();
            chosenLng = event.latLng.lng();

            if (!marker) {
                marker = new google.maps.Marker({ position: { lat: chosenLat, lng: chosenLng }, map: map });
            } else {
                marker.setPosition({ lat: chosenLat, lng: chosenLng });
            }
            document.getElementById("result").innerHTML = "<b>Selected:</b><br>Latitude: " + chosenLat.toFixed(6) + "<br>Longitude: " + chosenLng.toFixed(6);
        });
    }

    function submitLocation() {
        if (chosenLat === null || chosenLng === null) {
            document.getElementById("result").innerHTML = "<span style='color:#dc2626;'>⚠️ Please choose a location first.</span>";
            return;
        }
        document.getElementById("latInput").value = chosenLat;
        document.getElementById("lngInput").value = chosenLng;
        document.getElementById("locationForm").submit();
    }
</script>
<script async src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDZQ5zsDMCBmRxLRMY8CJkJiNqh_AD75rI&callback=initMap"></script>
</body>
</html>


