<!DOCTYPE html>
<html>
<head>
    <title>Locations Map</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background: #4e54c8;
            color: white;
        }

        .btn-add {
            background: #ff7f50;
            border: none;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        #locationSelect {
            padding: 6px;
            border-radius: 5px;
            margin-right: 10px;
        }

        #map { height: 600px; width: 100%; }

        /* Floating menu button */
        #menuToggleBtn {
            position: absolute;
            top: 60px;
            right: 10px;
            background: #4e54c8;
            color: white;
            border-radius: 50%;
            width: 38px;
            height: 38px;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0,0,0,0.3);
            font-size: 22px;
            z-index: 5;
        }

        /* Collapsible menu */
        #menuBox {
            position: absolute;
            top: 70px;
            right: 15px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.3);
            padding: 10px;
            width: 150px;
            display: none;
            z-index: 10;
            animation: fadeIn 0.3s ease;
        }

        #menuBox button {
            width: 100%;
            margin-bottom: 6px;
            padding: 6px 10px;
            border: none;
            border-radius: 5px;
            background: #4e54c8;
            color: white;
            cursor: pointer;
        }

        #menuBox button:hover { opacity: 0.9; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <!-- Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}"></script>
</head>

<body>

<div class="top-bar">
    <h2>Locations Map</h2>

    <div>
        <select id="locationSelect" class="location-select">
            <option value="">-- Select Location --</option>
            @foreach($locations as $loc)
                <option value="{{ $loc->id }}">{{ $loc->name }}</option>
            @endforeach
        </select>

        <a href="{{ route('locations.create') }}" class="btn-add">+ Add Location</a>
    </div>
</div>

<!-- MAP -->
<div id="map"></div>

<!-- Floating toggle button -->
<div id="menuToggleBtn">☰</div>

<!-- Collapsible menu -->
<div id="menuBox">
    <button onclick="setMapType('roadmap')">Default</button>
    <button onclick="setMapType('satellite')">Satellite</button>
    <button onclick="setMapType('hybrid')">Hybrid</button>
    <button onclick="setMapType('terrain')">Terrain</button>
    <button onclick="toggleTraffic()">Traffic</button>
    <button onclick="toggleTransit()">Transit</button>
</div>

<script>
    var map = new google.maps.Map(document.getElementById('map'), {
        center: {lat: 23.8103, lng: 90.4125},
        zoom: 12,
        fullscreenControl: true,
        zoomControl: true,
        streetViewControl: true
    });

    var trafficLayer = new google.maps.TrafficLayer();
    var transitLayer = new google.maps.TransitLayer();

    var trafficOn = false;
    var transitOn = false;

    function setMapType(type) {
        map.setMapTypeId(type);
        hideMenu();
    }

    function toggleTraffic() {
        trafficOn = !trafficOn;
        trafficLayer.setMap(trafficOn ? map : null);
        hideMenu();
    }

    function toggleTransit() {
        transitOn = !transitOn;
        transitLayer.setMap(transitOn ? map : null);
        hideMenu();
    }

    // Floating Menu Toggle
    const menuBtn = document.getElementById('menuToggleBtn');
    const menuBox = document.getElementById('menuBox');

    menuBtn.addEventListener('click', function () {
        menuBox.style.display = (menuBox.style.display === "block") ? "none" : "block";
    });

    function hideMenu() {
        menuBox.style.display = "none";
    }

    // Markers from database
    var locations = @json($locations);
    var markers = {};

    locations.forEach(function(location) {
        var marker = new google.maps.Marker({
            position: { lat: parseFloat(location.lat), lng: parseFloat(location.lng) },
            map: map,
            title: location.name
        });

        var infowindow = new google.maps.InfoWindow({
            content: `
                <div>
                    <h4>${location.name}</h4>
                    <p>${location.description || ''}</p>

                    <form method="POST" action="/locations/${location.id}"
                          onsubmit="return confirm('Delete this location?');">
                        @csrf
                        @method('DELETE')
                        <button style="background:red; color:white; padding:7px; border:none; border-radius:5px;">
                            Delete
                        </button>
                    </form>
                </div>
            `
        });

        marker.addListener('click', function() {
            infowindow.open(map, marker);
        });

        markers[location.id] = marker;
    });

    // Jump to marker from dropdown
    document.getElementById('locationSelect').addEventListener('change', function() {
        var id = this.value;
        if (id && markers[id]) {
            var m = markers[id];
            map.setZoom(16);
            map.setCenter(m.getPosition());
            google.maps.event.trigger(m, 'click');
        }
    });
</script>

</body>
</html>
