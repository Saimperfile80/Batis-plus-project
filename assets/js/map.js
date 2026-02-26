var map = L.map('map').setView([-4.325, 15.3222], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(map);


L.marker([-4.325, 15.3222]).addTo(map)
    .bindPopup('BÂTI PLUS CONSTRUCTION<br>56 Av du 30juin, Kolwewi')
    .openPopup();