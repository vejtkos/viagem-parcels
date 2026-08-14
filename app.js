const map = L.map('map').setView(
    [50.437, 15.351],
    14
);

L.tileLayer(
    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
    {
        attribution: '&copy; OpenStreetMap contributors'
    }
).addTo(map);


// ------------------------------------
// KATASTRÁLNÍ ÚZEMÍ
// ------------------------------------

const areas = {

    jicin: {
        name: 'Jičín',
        center: [50.437, 15.351],
        zoom: 14
    },

    horice: {
        name: 'Hořice v Podkrkonoší',
        center: [50.367, 15.632],
        zoom: 14
    },

    sobotka: {
        name: 'Sobotka',
        center: [50.467, 15.176],
        zoom: 14
    },

    zeleznice: {
        name: 'Železnice',
        center: [50.472, 15.385],
        zoom: 14
    }

};


// ------------------------------------
// VRSTVA PARCEL
// ------------------------------------

let parcelLayer = L.geoJSON().addTo(map);


// ------------------------------------
// STATUS
// ------------------------------------

const status = document.getElementById('status');


// ------------------------------------
// ABORT PŘEDCHOZÍHO POŽADAVKU
// ------------------------------------

let controller = null;


// ------------------------------------
// NAČTENÍ PARCEL
// ------------------------------------

function loadParcels() {

    // Při velkém oddálení parcely nenačítáme.
    if (map.getZoom() < 14) {

        parcelLayer.clearLayers();

        status.textContent =
            'Přibližte mapu pro zobrazení parcel.';

        return;
    }


    // Zrušíme předchozí požadavek
    if (controller) {
        controller.abort();
    }

    controller = new AbortController();


    const bounds = map.getBounds();

    const minLon = bounds.getWest();
    const minLat = bounds.getSouth();

    const maxLon = bounds.getEast();
    const maxLat = bounds.getNorth();


    const bbox =
        `${minLon},${minLat},${maxLon},${maxLat}`;


    status.textContent = 'Načítám parcely...';


    fetch(
        `/api/parcels.php?bbox=${encodeURIComponent(bbox)}`,
        {
            signal: controller.signal
        }
    )
        .then(response => {

            if (!response.ok) {
                throw new Error(
                    'Server vrátil chybu.'
                );
            }

            return response.json();
        })

        .then(data => {

            parcelLayer.clearLayers();


            parcelLayer = L.geoJSON(
                data,
                {

                    style: {
                        color: '#3388ff',
                        weight: 2,
                        fillOpacity: 0.2
                    },


                    onEachFeature:
                        function(feature, layer) {

                            layer.bindPopup(`
                                <strong>Parcela:</strong>
                                ${feature.properties.parcel}
                                <br>
                                <strong>Výměra:</strong>
                                ${feature.properties.area} m²
                                <br>
                                <strong>Identifikátor:</strong>
                                ${feature.properties.nationalReference}
                            `);

                        }

                }
            ).addTo(map);


            status.textContent =
                `Načteno parcel: ${data.features.length}`;
        })


        .catch(error => {

            // Abort není skutečná chyba
            if (error.name === 'AbortError') {
                return;
            }

            console.error(
                'Chyba při načítání parcel:',
                error
            );

            status.textContent =
                'Chyba při načítání parcel.';
        });
}


// ------------------------------------
// ZMĚNA KATASTRÁLNÍHO ÚZEMÍ
// ------------------------------------

const areaSelect =
    document.getElementById('areaSelect');


areaSelect.addEventListener(
    'change',
    function() {

        const selected =
            areas[this.value];

        map.setView(
            selected.center,
            selected.zoom
        );

    }
);


// ------------------------------------
// POSUN / ZOOM
// ------------------------------------

map.on(
    'moveend',
    loadParcels
);


// ------------------------------------
// PRVNÍ NAČTENÍ
// ------------------------------------

loadParcels();