let maps = {}; 

function initDispatchMap(id) {
    setTimeout(() => {
        if (maps[id]) {
            maps[id].invalidateSize();
            return;
        }

        // 1. Initialize Map (Default view: Philippines)
        const map = L.map(`map${id}`).setView([14.5995, 120.9842], 13);
        maps[id] = map;

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        let endMarker;
        // Kunin ang fixed start address para sa labels
        const companyAddress = document.getElementById(`start${id}`).value;

        // 2. Add Search Control (Geocoder)
        const geocoder = L.Control.geocoder({
            defaultMarkGeocode: false,
            placeholder: "Search Destination...",
            collapsed: false
        })
        .on('markgeocode', function(e) {
            const latlng = e.geocode.center;
            const name = e.geocode.name;

            // Alisin ang dating marker kung meron na
            if(endMarker) map.removeLayer(endMarker); 

            // Mag-add ng bagong marker para sa END point lang
            endMarker = L.marker(latlng, {draggable: false}).addTo(map)
                .bindPopup("<b>Destination:</b><br>" + name).openPopup();
            
            // I-set ang value sa End Location input field
            document.getElementById(`end${id}`).value = name;
            
            map.setView(latlng, 15);
        })
        .addTo(map);

        // 3. Context Menu (Right click para i-clear ang destination)
        map.on('contextmenu', function() {
            if(endMarker) {
                map.removeLayer(endMarker);
                endMarker = null;
                document.getElementById(`end${id}`).value = "";
            }
        });

    }, 400);
}