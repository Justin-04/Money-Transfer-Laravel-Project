<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Nearby Agents - MoneyMe</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f5f7fa; color: #2d3748; }
        .navbar { background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 1rem 0; margin-bottom: 2rem; }
        .navbar-brand { font-weight: 700; color: #3b82f6; font-size: 1.3rem; }
        .container-main { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem 2rem; }
        .page-title { font-size: 1.8rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem; }
        .page-subtitle { color: #64748b; margin-bottom: 2rem; }
        .map-card { background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        #map { height: 500px; width: 100%; border-radius: 8px; }
        .info-box { margin-top: 1.5rem; padding: 1rem; background: #eff6ff; border-radius: 8px; color: #1e40af; border-left: 4px solid #3b82f6; }
        .btn-back { background: #3b82f6; color: white; padding: 0.6rem 1.2rem; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.2s; display: inline-block; }
        .btn-back:hover { background: #2563eb; }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="container-main">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <span class="navbar-brand">💰 MoneyMe</span>
            <a href="{{ route('user.user_dashboard') }}" class="btn-back">← Back to Dashboard</a>
        </div>
    </div>
</nav>

<div class="container-main">
    <h1 class="page-title">📍 Find Nearby Agents</h1>
    <p class="page-subtitle">Click on any marker to see agent details</p>
    
    <div class="map-card">
        <div id="map"></div>
        <div class="info-box">
            <strong>💡 Tip:</strong> Click on any marker to see the agent's name, email, and exact location coordinates.
        </div>
    </div>
</div>

<script>
function initMap() {
    
    const map = new google.maps.Map(document.getElementById('map'), {
        zoom: 12,
        center: { lat: 33.8938, lng: 35.5018 },
        mapTypeControl: true,
        streetViewControl: true,
        fullscreenControl: true,
        zoomControl: true
    });

    const locations = [
        @foreach($data as $agent)
            {
                lat: {{ $agent->latitude }},
                lng: {{ $agent->longitude }},
                name: "{{ $agent->first_name }} {{ $agent->last_name ?? '' }}",
                email: "{{ $agent->email ?? '' }}"
            },
        @endforeach
    ];

    console.log('Locations loaded:', locations);
    console.log('Total agents:', locations.length);

    if (locations.length === 0) {
        alert('No agent locations found. Agents need to set their location first.');
    }

    let openInfoWindow = null;

    locations.forEach(location => {
        const marker = new google.maps.Marker({
            position: { lat: location.lat, lng: location.lng },
            map: map,
            title: location.name,
            animation: google.maps.Animation.DROP
        });

        const infoWindow = new google.maps.InfoWindow({
            content: `
                <div style="padding: 10px; font-family: 'Inter', sans-serif;">
                    <h4 style="margin: 0 0 8px 0; color: #3b82f6; font-size: 16px;">🏦 ${location.name}</h4>
                    <p style="margin: 4px 0; color: #333; font-size: 13px;">📧 ${location.email}</p>
                    <p style="margin: 4px 0; color: #666; font-size: 12px;">📍 Lat: ${location.lat.toFixed(4)}, Lng: ${location.lng.toFixed(4)}</p>
                </div>
            `
        });

        marker.addListener('click', () => {
            if (openInfoWindow) openInfoWindow.close();
            infoWindow.open(map, marker);
            openInfoWindow = infoWindow;
        });
    });
}
</script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDZQ5zsDMCBmRxLRMY8CJkJiNqh_AD75rI&callback=initMap"></script>
</body>
</html>