// ハードコードされた配列は削除し、空配列からスタート
let smokingAreas = [];

let map;
let routingControl = null;
let userMarker = null;
let markers = [];
let selectedMarker = null;

// WordPress REST APIから喫煙所データを取得
async function fetchSmokingAreas() {
    try {
        const res = await fetch('/wp-json/wp/v2/smoking_area?per_page=100');
        if (!res.ok) {
            throw new Error('APIの取得に失敗しました: ' + res.status);
        }
        const data = await res.json();
        smokingAreas = data.map(item => ({
            name: item.title.rendered,
            address: item.acf.address,
            time: item.acf.time,
            lat: parseFloat(item.acf.lat),
            lng: parseFloat(item.acf.lng)
        }));

    } catch (error) {
        console.error('喫煙所データの取得エラー:', error);
        smokingAreas = [];
    }
}

async function initMap() {

    // ここでAPIからデータを取得してから地図を作る
    await fetchSmokingAreas();
    const center = [34.702485, 135.495951];

    map = L.map('map', {
        zoomControl: false
    }).setView(center, 15);

    L.tileLayer(
        'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png',
        {
            attribution:
                '&copy; OpenStreetMap contributors',
            subdomains: 'abcd',
            maxZoom: 20
        }
    ).addTo(map);

    /* ピン */
    const smokingIcon = L.icon({
        iconUrl:
            'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',

        shadowUrl:
            'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',

        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34]
    });

    smokingAreas.forEach(area => {

        if (!area.lat || !area.lng) return;

        const marker = L.marker(
            [area.lat, area.lng],
            { icon: smokingIcon }
        )
        .addTo(map)
        .bindPopup(`
            <b>${area.name}</b><br>
            ${area.address}
        `);

        markers.push({
            area,
            marker
        });
    });

    renderLocationsList(smokingAreas);

    const searchInput =
        document.getElementById(
            'searchInput'
        );
    if (searchInput) {
        searchInput.addEventListener(
            'input',
            e => {
                const query =
                    e.target.value
                        .toLowerCase();
                const filtered =
                    smokingAreas.filter(
                        area =>
                            area.name
                                .toLowerCase()
                                .includes(query)
                            ||
                            area.address
                                .toLowerCase()
                                .includes(query)
                    );
                renderLocationsList(
                    filtered
                );
                /* ピン選択 */
                if (
                    filtered.length > 0
                ) {
                    const target =
                        filtered[0];
                    const selected =
                        markers.find(
                            item =>
                                item.area.name ===
                                target.name
                        );
                    if (
                        selected
                    ) {
                        if (
                            selectedMarker
                        ) {
                            selectedMarker.closePopup();
                        }
                        selected.marker.openPopup();
                        map.flyTo(
                            [
                                target.lat,
                                target.lng
                            ],
                            17,
                            {
                                duration: 1
                            }
                        );
                        selectedMarker =
                            selected.marker;
                    }
                }
            }
        );
    }
    setTimeout(() => {
        map.invalidateSize();
    }, 300);
}

function renderLocationsList(
    areas
) {
    const list =
        document.getElementById(
            'locationsList'
        );
    if (!list) return;
    list.innerHTML = '';
    areas.forEach(area => {
        const card =
            document.createElement(
                'div'
            );
        card.className =
            'location-card';
        const rating =
            (
                Math.random()
                * 1.5
                + 3.5
            ).toFixed(1);
        const reviews =
            Math.floor(
                Math.random()
                * 200
            ) + 10;

        card.innerHTML = `
            <div class="card-title">
                ${area.name}
            </div>
            <div class="card-details">
                <p>
                    営業時間：${area.time}
                </p>
                <p>
                    ${area.address} 
                </p>
            </div>
            <div class=""

            <div class="card-actions">
                <button
                    class="action-btn"
                    onclick="focusLocation('${area.name}')"
                >
                    地図表示
                </button>
            </div>
        `;
        list.appendChild(card);
    });
}

/* 地図フォーカス */
function focusLocation(
    name
) {
    const target =
        markers.find(
            item =>
                item.area.name
                === name
        );
    if (!target) return;
    map.flyTo(
        [
            target.area.lat,
            target.area.lng
        ],
        17
    );

    target.marker
        .openPopup();

    selectedMarker =
        target.marker;
}

function calculateRoute(
    destLat,
    destLng
) {

    if (
        !navigator.geolocation
    ) {
        alert(
            '位置情報が使えません'
        );
        return;
    }

    navigator.geolocation
        .getCurrentPosition(
            position => {
                const start = [
                    position.coords.latitude,
                    position.coords.longitude
                ];
                drawRoute(
                    start,
                    [
                        destLat,
                        destLng
                    ]
                );
            }
        );
}

function drawRoute(
    start,
    end
) {

    if (
        routingControl
    ) {
        map.removeControl(
            routingControl
        );
    }

    routingControl =
        L.Routing.control({
            waypoints: [
                L.latLng(start),
                L.latLng(end)
            ],
            router:
                L.Routing.osrmv1({
                    profile:
                        'foot',
                    language:
                        'ja'
                }),
            createMarker:
                () => null,
            addWaypoints:
                false,
            show:
                false,
            fitSelectedRoutes:
                true
        }).addTo(map);
}

window.addEventListener(
    'load',
    initMap
);

window.addEventListener(
    'resize',
    () => {
        if (map) {
            map.invalidateSize();
        }
    }
);