<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    #mapid {
        height: 600px;
        width: 100%;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .filter-card {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    
    .layer-control-container {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 1000;
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.2);
        min-width: 280px;
        max-height: 80vh;
        overflow-y: auto;
    }
    
    .layer-control-group {
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .layer-control-group:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }
    
    .layer-control-title {
        font-weight: 600;
        margin-bottom: 12px;
        color: #2c3e50;
        font-size: 0.95em;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .layer-control-item {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
        font-size: 0.85em;
        padding: 4px 0;
    }
    
    .layer-control-item label {
        margin-bottom: 0;
        cursor: pointer;
        flex: 1;
    }
    
    .layer-control-item input[type="checkbox"],
    .layer-control-item input[type="radio"] {
        margin-right: 10px;
        cursor: pointer;
    }
    
    .legend-box {
        background: white;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        margin-top: 20px;
    }
    .legend-line {
        display: inline-block;
        width: 28px;
        height: 4px;
        margin-right: 8px;
        vertical-align: middle;
        border-radius: 2px;
}

    .legend-line.kontur {
        background-color: rgb(231, 10, 10);
}

    .legend-item {
        display: inline-block;
        margin-right: 15px;
        margin-bottom: 8px;
    }
    
    .legend-color {
        display: inline-block;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid white;
        box-shadow: 0 0 3px rgba(0,0,0,0.3);
        margin-right: 8px;
        vertical-align: middle;
    }
    
    .legend-color.forest {
        border-radius: 3px;
        background-color: #27ae60 !important;
    }
    
    .legend-color.kecamatan {
        border-radius: 3px;
    }
    
    #loading-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 9999;
        justify-content: center;
        align-items: center;
        flex-direction: column;
    }
    
    .spinner {
        border: 5px solid #f3f3f3;
        border-top: 5px solid #4e73df;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    /* Popup styling */
    .crime-popup, .wilayah-popup, .forest-popup {
        min-width: 250px;
    }
    
    .popup-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .popup-table tr td {
        padding: 4px 8px;
        border-bottom: 1px solid #eee;
    }
    
    .popup-table tr:last-child td {
        border-bottom: none;
    }
    
    .popup-table tr td:first-child {
        font-weight: 500;
        color: #555;
        width: 40%;
    }
    
    .opacity-control {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .opacity-control input[type="range"] {
        flex: 1;
    }
    
    .opacity-value {
        min-width: 30px;
        text-align: center;
        font-size: 0.8em;
        color: #666;
    }
</style>

<!-- Filter Panel -->
<div class="row mb-4">
    <div class="col-12">
        <div class="filter-card">
            <div class="row">
                <div class="col-md-7">
                    <div class="form-group">
                        <label for="crime-type-filter"><i class="fas fa-tree"></i> Kategori Pohon</label>
                        <select id="crime-type-filter" class="form-control">
                            <?php foreach($crime_types as $key => $value): ?>
                                <option value="<?= $key ?>"><?= $value ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
               <div class="col-md-5">
                    <div class="form-group">
                        <label for="kecamatan-filter"><i class="fas fa-map-marker-alt"></i> Kecamatan</label>
                        <select id="kecamatan-filter" class="form-control">
                            <?php foreach($kecamatan_list as $key => $value): ?>
                                <option value="<?= $key ?>"><?= $value ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="row mt-0 align-items-start">
                <div class="col-md-6">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="toggle-heatmap">
                        <label class="custom-control-label" for="toggle-heatmap">
                            <i class="fas fa-fire"></i> Tampilkan Heatmap
                        </label>
                    </div>
                    
                    <div class="custom-control custom-switch mt-2">
                        <input type="checkbox" class="custom-control-input" id="toggle-clustering">
                        <label class="custom-control-label" for="toggle-clustering">
                            <i class="fas fa-object-group"></i> Tampilkan Frekuensi
                        </label>
                    </div>
                    <div class="custom-control custom-switch mt-2">
                        <input type="checkbox" class="custom-control-input" id="toggle-basemap" checked>
                        <label class="custom-control-label" for="toggle-basemap">
                            <i class="fas fa-map"></i> Tampilkan Basemap
                        </label>
                    </div>
                </div>
                <div class="col-md-6 text-right">
                    <button class="btn btn-outline-secondary" onclick="resetFilters()">
                        <i class="fas fa-redo"></i> Reset Filter
                    </button>
                    <button class="btn btn-primary" onclick="applyFilters()">
                        <i class="fas fa-search"></i> Terapkan Filter
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Map -->
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-map-marked-alt"></i> Peta Area Sebaran Pohon
                </h6>
                <div>
            
                </div>
            </div>
            <div class="card-body position-relative">
                <div id="mapid"></div>
                
                <!-- Layer Control - IMPROVED LAYOUT -->
                <div class="layer-control-container">
                    <h6 class="font-weight-bold mb-3 text-center border-bottom pb-2">
                        <i class="fas fa-sliders-h"></i> Kontrol Layer
                    </h6>
                    
                    <!-- Base Maps -->
                    <div class="layer-control-group">
                        <div class="layer-control-title">
                            <i class="fas fa-layer-group"></i> Peta Dasar
                        </div>
                        <div class="layer-control-item">
                            <input type="radio" id="base-street" name="baseMap" value="street" checked>
                            <label for="base-street">Peta Jalan</label>
                        </div>
                        <div class="layer-control-item">
                            <input type="radio" id="base-satellite" name="baseMap" value="satellite">
                            <label for="base-satellite">Citra Satelit</label>
                        </div>
                        <div class="layer-control-item">
                            <input type="radio" id="base-terrain" name="baseMap" value="terrain">
                            <label for="base-terrain">Peta Topografi</label>
                        </div>
                    </div>
                    
                    <!-- Data Pohon -->
                    <div class="layer-control-group">
                        <div class="layer-control-title">
                            <i class="fas fa-tree"></i> Sebaran Pohon
                        </div>
                        <div class="layer-control-item">
                            <input type="checkbox" id="layer-markers">
                            <label for="layer-markers">Titik Pohon</label>
                        </div>
                        <div class="layer-control-item">
                            <input type="checkbox" id="layer-heatmap">
                            <label for="layer-heatmap">Heatmap Sebaran Pohon</label>
                        </div>
                        <div class="layer-control-item">
                            <input type="checkbox" id="layer-clusters">
                            <label for="layer-clusters">Frekuensi Jumlah Pohon</label>
                        </div>
                    </div>
                    <!-- Kontur -->
                    <div class="layer-control-group">
                        <div class="layer-control-title">
                            <i class="fas fa-mountain"></i> Kontur
                        </div>

                        <div class="layer-control-item">
                            <input type="checkbox" id="layer-kontur2">
                            <label for="layer-kontur2">Kontur</label>
                        </div>
                    </div>
                    
                    <!-- Batas Administrasi -->
                    <div class="layer-control-group">
                        <div class="layer-control-title">
                            <i class="fas fa-draw-polygon"></i> Area Kerja
                        </div>
                        <div class="layer-control-item">
                            <input type="checkbox" id="layer-forest">
                            <label for="layer-forest">Area Kerja</label>
                        </div>
                        <div class="layer-control-item">
                        <input type="checkbox" id="layer-raster">
                        <label for="layer-raster">Orthophoto</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Legend -->
<div class="row">
    <div class="col-12">
        <div class="legend-box">
            <h6 class="font-weight-bold mb-3">
                <i class="fas fa-info-circle"></i> Legenda Peta
            </h6>
            <div class="row">
                <div class="col-md-6">
                    <h6 class="font-weight-bold text-primary mb-2">Jenis Kriminalitas</h6>
                    
                    <div class="legend-item">
                        <span class="legend-color" style="background-color: #a41f1f;"></span>
                        <span>Kategori A</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-color" style="background-color: #0d683f;"></span>
                        <span>Kategori B</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-color" style="background-color: #04eeff;"></span>
                        <span>Kategori C</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-color" style="background-color: #91ff00;"></span>
                        <span>Kategori D</span>
                    </div>

                </div>
                
                <div class="col-md-6">
                    <div class="legend-item">
                        <span class="legend-line kontur"></span>
                        <span>Kontur</span>
                    </div>

                    <h6 class="font-weight-bold text-success mb-2">Batas Administrasi</h6>
                    <div class="legend-item">
                        <span class="legend-color kecamatan" style="background-color: #020000ff;"></span>
                        <span>Area Kerja
                    </div>
                    
            </div>
        </div>
    </div>
</div>



<!-- Loading Overlay -->
<div id="loading-overlay">
    <div class="spinner"></div>
    <div class="mt-3 text-white">Memuat data peta...</div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>

<!-- Leaflet.heat JS -->
<script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js"></script>

<!-- Leaflet.markercluster -->
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css" />
<script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>

<script>
// Global variables
let rasterLayer;
let map;
let markers = [];
let markerCluster;
let heatmapLayer;
let currentBaseLayer;
let individualMarkers = L.layerGroup();
let kecamatanLayer = L.layerGroup();
let forestLayer = L.layerGroup();
let kontur2Layer = L.layerGroup();
let currentKecamatan = 'all'; // Ganti dari currentWilayah

// Initialize map
function initializeMap() {
    console.log('Initializing map...');
    
    // Create map dengan default view
    map = L.map('mapid', {
    zoomControl: true,
    minZoom: 10,
    maxZoom: 24
    }).setView([-6.568,106.908], 16);

    // TARUH DI SINI (GANTI mytile)
    rasterLayer = L.tileLayer('<?=base_url()?>assets/Raster/Orthomosaic/{z}/{x}/{y}.png', {
    minZoom: 10,
    maxZoom: 50,
    tms: false,
    attribution: 'Generated by QTiles'
    });
    
    // Base layers
    const streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    });
    
    const satelliteLayer = L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0','mt1','mt2','mt3'],
        attribution: '© Google'
    });
    
    const terrainLayer = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
        maxZoom: 17,
        attribution: '© OpenTopoMap'
    });
    
    // Add default base layer
    streetLayer.addTo(map);
    currentBaseLayer = streetLayer;
    
    // Initialize marker cluster
    markerCluster = L.markerClusterGroup();
    
    // Initialize heatmap
    heatmapLayer = L.heatLayer([], {
        radius: 30,
        blur: 3,
        maxZoom: 17,
        gradient: {0.0: '#00FF00', 
        0.4: '#FFFF00',   
        0.7: '#FFA500',  
        1.0: '#FF0000'}
    });
    
    // Add layer groups to map
    map.addLayer(kecamatanLayer);
    
    // Setup layer controls
    setupLayerControls();
    
    // Load initial data
    loadKecamatanData('all');
    loadForestData('all');
    loadCrimeData('all', 'all');
    loadKontur2();
    
    console.log('Map initialized successfully');
}

// Setup layer controls dengan layout yang lebih baik
function setupLayerControls() {
    console.log('Setting up layer controls...');
    
    // Base map controls
    document.getElementById('base-street').addEventListener('change', function() {
        if (this.checked) {
            map.removeLayer(currentBaseLayer);
            currentBaseLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);
        }
    });
    document.getElementById('base-satellite').addEventListener('change', function() {
        if (this.checked) {
            map.removeLayer(currentBaseLayer);
            currentBaseLayer = L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
                maxZoom: 20,
                subdomains: ['mt0','mt1','mt2','mt3'],
                attribution: '© Google'
            }).addTo(map);
        }
    });
    document.getElementById('base-terrain').addEventListener('change', function() {
        if (this.checked) {
            map.removeLayer(currentBaseLayer);
            currentBaseLayer = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                maxZoom: 17,
                attribution: '© OpenTopoMap'
            }).addTo(map);
        }
    });
    // Overlay controls
    document.getElementById('layer-markers').addEventListener('change', function() {
        if (this.checked) {
            map.addLayer(individualMarkers);
        } else {
            map.removeLayer(individualMarkers);
        }
    });
    
    document.getElementById('toggle-basemap').addEventListener('change', function() {
    if (this.checked) {
        map.addLayer(currentBaseLayer);
    } else {
        map.removeLayer(currentBaseLayer);
    }
    });
    document.getElementById('layer-clusters').addEventListener('change', function() {
        if (this.checked) {
            map.addLayer(markerCluster);
        } else {
            map.removeLayer(markerCluster);
        }
    });
    
    document.getElementById('layer-heatmap').addEventListener('change', function() {
        if (this.checked) {
            map.addLayer(heatmapLayer);
        } else {
            map.removeLayer(heatmapLayer);
        }
    });
    document.getElementById('layer-kontur2').addEventListener('change', function () {

    if (this.checked) {
        map.addLayer(kontur2Layer);
    } else {
        map.removeLayer(kontur2Layer);
    }
    });
    document.getElementById('layer-forest').addEventListener('change', function() {
        if (this.checked) {
            map.addLayer(forestLayer);
        } else {
            map.removeLayer(forestLayer);
        }
    });
    document.getElementById('layer-raster').addEventListener('change', function() {
    if (this.checked) {
        map.addLayer(rasterLayer);
    } else {
        map.removeLayer(rasterLayer);
    }
    });
    
    // Heatmap toggle
    document.getElementById('toggle-heatmap').addEventListener('change', function() {
        if (this.checked) {
            document.getElementById('layer-heatmap').checked = true;
            map.addLayer(heatmapLayer);
        } else {
            document.getElementById('layer-heatmap').checked = false;
            map.removeLayer(heatmapLayer);
        }
    });
    
    // Clustering toggle
    document.getElementById('toggle-clustering').addEventListener('change', function() {
        if (this.checked) {
            document.getElementById('layer-clusters').checked = true;
            map.addLayer(markerCluster);
        } else {
            document.getElementById('layer-clusters').checked = false;
            map.removeLayer(markerCluster);
        }
    });
    
    console.log('Layer controls setup completed');
}

function loadKecamatanData(kecamatan = 'all') {
    showLoading();
    
    let apiUrl = '<?= base_url('peta/getWilayahData') ?>';
    if (kecamatan && kecamatan !== 'all') {
        apiUrl += '?kecamatan=' + encodeURIComponent(kecamatan);
    }
    
    console.log('🚀 Loading kecamatan data from:', apiUrl);
    
    fetch(apiUrl)
        .then(response => response.json())
        .then(data => {
            hideLoading();
            console.log('📥 Kecamatan API response:', data);
            
            if (data.success) {
                console.log(`✅ Kecamatan data received: ${data.data.features.length} features for kecamatan: ${data.filtered_kecamatan}`);
                displayKecamatanData(data.data);
            } else {
                console.error('❌ API returned error:', data.message);
            }
        })
        .catch(error => {
            console.error('❌ Error loading kecamatan data:', error);
            hideLoading();
        });
}

// FUCTION KONTUR
function loadKontur2() {

    fetch("<?= base_url('peta/kontur2') ?>")
    .then(res => res.json())
    .then(result => {

        kontur2Layer.clearLayers();

        L.geoJSON(result.data, {
            style: {
                color: "brown",
                weight: 2,
                fillColor: "brown",
                fillOpacity: 0.5
            }
        }).addTo(kontur2Layer);

    })
    .catch(error => console.error(error));
}

// Load forest data dengan filter KECAMATAN
function loadForestData(kecamatan = 'all') {
    let apiUrl = '<?= base_url('peta/getForestData') ?>';
    if (kecamatan && kecamatan !== 'all') {
        apiUrl += '?kecamatan=' + encodeURIComponent(kecamatan);
    }
    
    fetch(apiUrl)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayForestData(data.data);
                console.log('✓ Forest data loaded for kecamatan:', kecamatan);
            }
        })
        .catch(error => {
            console.error('Error loading forest data:', error);
        });
}

// Load crime data dengan filter KECAMATAN
function loadCrimeData(crimeType, kecamatan) {
    console.log('Loading crime data...', crimeType, kecamatan);
    
    // Clear existing data
    individualMarkers.clearLayers();
    markerCluster.clearLayers();
    heatmapLayer.setLatLngs([]);
    
    // Build API URL dengan filters
    let apiUrl = '<?= base_url('peta/getMapData') ?>';
    const params = new URLSearchParams();
    
    if (crimeType && crimeType !== 'all') {
        params.append('type', crimeType);
    }
    if (kecamatan && kecamatan !== 'all') {
        params.append('kecamatan', kecamatan);
    }
    
    if (params.toString()) {
        apiUrl += '?' + params.toString();
    }
    
    // Fetch data dari API
    showLoading();
    
    fetch(apiUrl)
        .then(response => response.json())
        .then(data => {
            hideLoading();
            
            if (data.success) {
                displayCrimeData(data.data);
                loadStatistics(crimeType, kecamatan);
                console.log('✓ Crime data loaded for kecamatan:', kecamatan);
            } else {
                console.error('Error loading crime data:', data.message);
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            hideLoading();
        });
}

// Load heatmap data dengan filter KECAMATAN
function loadHeatmapData(crimeType, kecamatan) {
    let apiUrl = '<?= base_url('peta/getHeatmapData') ?>';
    const params = new URLSearchParams();
    
    if (crimeType && crimeType !== 'all') {
        params.append('type', crimeType);
    }
    if (kecamatan && kecamatan !== 'all') {
        params.append('kecamatan', kecamatan);
    }
    
    if (params.toString()) {
        apiUrl += '?' + params.toString();
    }
    
    fetch(apiUrl)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateHeatmap(data.data);
            }
        })
        .catch(error => {
            console.error('Error loading heatmap data:', error);
        });
}

// Update heatmap data
function updateHeatmap(heatmapData) {
    // Clear existing heatmap
    heatmapLayer.setLatLngs([]);
    
    if (heatmapData && heatmapData.length > 0) {
        const latLngs = heatmapData.map(point => [point.lat, point.lng, point.intensity || 1]);
        heatmapLayer.setLatLngs(latLngs);
        console.log('✓ Heatmap updated with', latLngs.length, 'points');
    } else {
        console.log('✓ No heatmap data to display');
    }
}

// Load statistics dengan filter KECAMATAN
function loadStatistics(crimeType, kecamatan) {
    let apiUrl = '<?= base_url('peta/getStatistics') ?>';
    const params = new URLSearchParams();
    
    if (crimeType && crimeType !== 'all') {
        params.append('type', crimeType);
    }
    if (kecamatan && kecamatan !== 'all') {
        params.append('kecamatan', kecamatan);
    }
    
    if (params.toString()) {
        apiUrl += '?' + params.toString();
    }
    
    fetch(apiUrl)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateStatistics(data.data);
            }
        })
        .catch(error => {
            console.error('Error loading statistics:', error);
        });
}

// Update statistics dengan null check
function updateStatistics(stats) {
    const totalIncidentsEl = document.getElementById('total-incidents');
    const highSeverityEl = document.getElementById('high-severity');
    const mediumSeverityEl = document.getElementById('medium-severity');
    const lowSeverityEl = document.getElementById('low-severity');
    
    if (totalIncidentsEl) {
        totalIncidentsEl.textContent = stats.total_incidents?.toLocaleString() || '0';
    }
    
    if (highSeverityEl) {
        highSeverityEl.textContent = stats.by_severity?.high?.toLocaleString() || '0';
    }
    
    if (mediumSeverityEl) {
        mediumSeverityEl.textContent = stats.by_severity?.medium?.toLocaleString() || '0';
    }
    
    if (lowSeverityEl) {
        lowSeverityEl.textContent = stats.by_severity?.low?.toLocaleString() || '0';
    }
    
    console.log('✓ Statistics updated:', stats);
}

// Display kecamatan polygons dengan styling yang berbeda berdasarkan tingkat rawan
function displayKecamatanData(geoData) {
    // Clear existing kecamatan layer
    kecamatanLayer.clearLayers();
    
    console.log('Displaying kecamatan data:', geoData.features.length, 'features');
    
    if (geoData.features.length === 0) {
        console.warn('No kecamatan features to display');
        return;
    }
    
    const wilayahColors = {
        'Sangat Rawan': '#ff0000ff',
        'Rawan': '#f69800ff', 
        'Cukup Rawan': '#ffea00ff',
        'Tidak Rawan': '#19f312ff',
    };
    
    // Get current kecamatan filter
    const currentKecamatan = document.getElementById('kecamatan-filter').value;
    
    geoData.features.forEach((feature, index) => {
        const props = feature.properties;
        const geometry = feature.geometry;
        
        const kecamatan = props.kecamatan;
        const wilayah = props.wilayah || getWilayahFromKecamatan(kecamatan);
        const color = wilayahColors[wilayah] || '#95a5a6';
        
        // Ambil opacity dari slider
        const opacity = parseFloat(document.getElementById('kecamatan-opacity').value) || 0.7;
        
        try {
            let polygon;
            if (geometry.type === 'Polygon') {
                const coordinates = geometry.coordinates[0].map(coord => [coord[1], coord[0]]);
                polygon = L.polygon(coordinates, {
                    color: color,
                    fillColor: color,
                    fillOpacity: opacity,
                    weight: 2,
                    opacity: opacity + 0.2
                });
            } else if (geometry.type === 'MultiPolygon') {
                const latLngs = geometry.coordinates.map(polygon => 
                    polygon[0].map(coord => [coord[1], coord[0]])
                );
                polygon = L.polygon(latLngs, {
                    color: color,
                    fillColor: color,
                    fillOpacity: opacity,
                    weight: 2,
                    opacity: opacity + 0.2
                });
            }
            
            if (polygon) {
                // Buat popup content
                const popupContent = `
                    <div class="wilayah-popup">
                        <h4>${props.name || props.kecamatan}</h4>
                        <table class="popup-table">
                            <tr><td>Kecamatan:</td><td>${props.kecamatan}</td></tr>
                            <tr><td>Tingkat Rawan:</td><td>${wilayah}</td></tr>
                            <tr><td>Kabupaten:</td><td>${props.kabupaten || 'Bandung'}</td></tr>
                            ${props.luas ? `<tr><td>Luas:</td><td>${props.luas} km²</td></tr>` : ''}
                        </table>
                    </div>
                `;
                
                polygon.bindPopup(popupContent);
                kecamatanLayer.addLayer(polygon);
                
                console.log(`✓ Added polygon for: ${props.kecamatan} (${wilayah})`);
            }
        } catch (error) {
            console.error(`Error creating polygon for ${props.kecamatan}:`, error);
        }
    });
    
    console.log('✓ Kecamatan layer updated with', geoData.features.length, 'features');
    console.log('✓ Current kecamatan filter:', currentKecamatan);
}

// Display forest data
function displayForestData(geoData) {
    // Clear existing forest layer
    forestLayer.clearLayers();
    
    let forestCount = 0;
    let totalLuas = 0;
    
    geoData.features.forEach(feature => {
        const props = feature.properties;
        const geometry = feature.geometry;
        
        let polygon;
        if (geometry.type === 'Polygon') {
            polygon = L.polygon(geometry.coordinates[0].map(coord => [coord[1], coord[0]]), {
                color: '#000000ff',
                fillColor: '#000000',
                fillOpacity: 0,
                weight: 2,
                opacity: 0.8
            });
        }
        
        if (polygon) {
            polygon.bindPopup(`
                <div class="forest-popup">
                    <h4>${props.name}</h4>
                    <table class="popup-table">
                        <tr><td>Kecamatan:</td><td>${props.kecamatan}</td></tr>
                        <tr><td>Luas:</td><td>${props.luas} km²</td></tr>
                        <tr><td>Kabupaten:</td><td>${props.kabupaten}</td></tr>
        
                    </table>
                    ${props.keterangan ? `<div class="description mt-2"><small><strong>Keterangan:</strong> ${props.keterangan}</small></div>` : ''}
                </div>
            `);
            
            forestLayer.addLayer(polygon);
            forestCount++;
            totalLuas += props.luas|| 0;
        }
    });
    
    updateForestCount(forestCount, totalLuas);
}

// Display crime data on map
function displayCrimeData(geoData) {
    console.log('Displaying crime data:', geoData);
    
    const heatmapData = [];
    let totalCount = 0;
    
    geoData.features.forEach(feature => {
        const props = feature.properties;
        const coords = feature.geometry.coordinates;
        
        // Create marker
        const markerColor = getColorByType(props.type);
        const marker = L.marker([coords[1], coords[0]], {
            icon: L.divIcon({
                className: 'custom-marker',
                html: `<div style="background-color: ${markerColor}; width: 13px; height: 13px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 5px rgba(0,0,0,0.5);"></div>`,
                iconSize: [26, 26]
            })
        }).bindPopup(`
            <div class="crime-popup">
                <h4>${props.name}</h4>
                <table class="popup-table">
                    <tr><td>Jenis:</td><td>${props.type}</td></tr>
                    <tr><td>Point Elevation:</td><td>${props.pointelevation || '-'}</td></tr>

                </table>
            </div>
        `);
        
        individualMarkers.addLayer(marker);
        markerCluster.addLayer(marker);
        
        // Add to heatmap
        const count = props.count || 1;
        for (let i = 0; i < count; i++) {
            heatmapData.push([coords[1], coords[0], 1]);
        }
        
        totalCount += count;
    });
    
    heatmapLayer.setLatLngs(heatmapData);
    updateMarkerCount(totalCount);
}

// Helper function untuk menentukan wilayah berdasarkan kecamatan
function getWilayahFromKecamatan(kecamatan) {
    const kecamatanToWilayah = {
        // SANGAT RAWAN
        'Cicalengka': 'Sangat Rawan',
        'Cileunyi': 'Sangat Rawan',
        'Banjaran': 'Sangat Rawan',
        'Soreang': 'Sangat Rawan',
        'Kutawaringin': 'Sangat Rawan',
        'Cangkuang': 'Sangat Rawan',
        'Rancaekek': 'Sangat Rawan',
        'Cilengkrang': 'Sangat Rawan',
        'Pacet': 'Sangat Rawan',
        'Katapang': 'Sangat Rawan',
        'Majalaya': 'Sangat Rawan',

        // RAWAN
        'Dayeuhkolot': 'Rawan',
        'Ciwidey': 'Rawan',
        'Rancabali': 'Rawan',
        'Margaasih': 'Rawan',

        // CUKUP RAWAN
        'Baleendah': 'Cukup Rawan',
        'Pameungpeuk': 'Cukup Rawan',
        'Cikancung': 'Cukup Rawan',
        'Ciparay': 'Cukup Rawan',
        'Arjasari': 'Cukup Rawan',

        // TIDAK RAWAN/AMAN
        'Solokanjeruk': 'Tidak Rawan',
        'Margahayu': 'Tidak Rawan',
        'Kertasari': 'Tidak Rawan',
        'Paseh': 'Tidak Rawan',
        'Bojongsoang': 'Tidak Rawan',
        'Cimenyan': 'Tidak Rawan',
        'Pasir Jambu': 'Tidak Rawan',
        'Pangalengan': 'Tidak Rawan',
        'Nagreg': 'Tidak Rawan',
        'Ibun': 'Tidak Rawan',
        'Cimaung': 'Tidak Rawan',
    };
    
    return kecamatanToWilayah[kecamatan] || 'Lainnya';
}

// Helper function to get color by crime type
function getColorByType(type) {
    const colors = {
    'Kategori A': '#a41f1f',
    'Kategori B': '#0d683f',
    'Kategori C': '#04eeff',
    'Kategori D': '#91ff00'
    
    };
    return colors[type] || '#999';
}

// Update marker count
function updateMarkerCount(count) {
    const markerCountEl = document.getElementById('marker-count');
    if (markerCountEl) {
        markerCountEl.textContent = count;
    }
}
// Filter functions
function applyFilters() {
    const crimeType = document.getElementById('crime-type-filter').value;
    const kecamatan = document.getElementById('kecamatan-filter').value;
    
    currentKecamatan = kecamatan;
    
    // Reload semua data dengan filter kecamatan
    showLoading();
    
    // Load data berurutan
    Promise.all([
        loadKecamatanData(kecamatan),
        loadForestData(kecamatan),
        loadCrimeData(crimeType, kecamatan),
        loadHeatmapData(crimeType, kecamatan)
    ]).then(() => {
        // Auto zoom setelah semua data dimuat
        zoomToKecamatan(kecamatan);
        hideLoading();
    }).catch(error => {
        console.error('Error applying filters:', error);
        hideLoading();
    });
}

function resetFilters() {
    document.getElementById('crime-type-filter').value = 'all';
    document.getElementById('kecamatan-filter').value = 'all';
    currentKecamatan = 'all';
    
    showLoading();
    
    // Reload semua data tanpa filter
    Promise.all([
        loadKecamatanData('all'),
        loadForestData('all'),
        loadCrimeData('all', 'all'),
        loadHeatmapData('all', 'all')
    ]).then(() => {
        // Zoom ke default view
        map.setView([-7.0841,107.7878], 10);
        hideLoading();
    }).catch(error => {
        console.error('Error resetting filters:', error);
        hideLoading();
    });
}

function zoomToKecamatan(kecamatan) {
    return new Promise((resolve) => {
        if (kecamatan === 'all') {
            // Jika semua kecamatan, zoom ke default bounds
            map.setView([-7.0841,107.7878], 10);
            resolve();
            return;
        }
        
        // Get bounds untuk kecamatan tertentu
        fetch(`<?= base_url('peta/getWilayahBounds') ?>?kecamatan=${kecamatan}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.bounds) {
                    try {
                        const bounds = data.bounds;
                        if (bounds.minLat && bounds.maxLat && bounds.minLng && bounds.maxLng) {
                            const leafletBounds = L.latLngBounds(
                                [bounds.minLat, bounds.minLng],
                                [bounds.maxLat, bounds.maxLng]
                            );
                            
                            if (leafletBounds.isValid()) {
                                map.fitBounds(leafletBounds, { 
                                    padding: [50, 50],
                                    maxZoom: 15
                                });
                                console.log('✓ Auto zoom to kecamatan:', kecamatan, bounds);
                            }
                        }
                    } catch (error) {
                        console.error('❌ Error during kecamatan zoom:', error);
                        // Fallback ke default view
                        map.setView([-7.0841,107.7878], 10);
                    }
                } else {
                    // Fallback ke default view
                    map.setView([-7.0841,107.7878], 10);
                }
                resolve();
            })
            .catch(error => {
                console.error('Error getting kecamatan bounds:', error);
                // Fallback ke default view
                map.setView([-7.0841,107.7878], 10);
                resolve();
            });
    });
}

// Loading functions
function showLoading() {
    document.getElementById('loading-overlay').style.display = 'flex';
}

function hideLoading() {
    document.getElementById('loading-overlay').style.display = 'none';
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing application...');
    initializeMap();
});

// Auto apply filter ketika kecamatan berubah
document.getElementById('kecamatan-filter').addEventListener('change', function() {
    const crimeType = document.getElementById('crime-type-filter').value;
    const kecamatan = this.value;
    
    currentKecamatan = kecamatan;
    
    showLoading();
    
    // Update data berdasarkan kecamatan yang dipilih
    Promise.all([
        loadKecamatanData(kecamatan),
        loadForestData(kecamatan),
        loadCrimeData(crimeType, kecamatan),
        loadHeatmapData(crimeType, kecamatan)
    ]).then(() => {
        zoomToKecamatan(kecamatan);
        hideLoading();
    }).catch(error => {
        console.error('Error on kecamatan change:', error);
        hideLoading();
    });
});

// Auto apply filter ketika jenis crime berubah
document.getElementById('crime-type-filter').addEventListener('change', function() {
    const crimeType = this.value;
    const kecamatan = document.getElementById('kecamatan-filter').value;
    loadCrimeData(crimeType, kecamatan);
    loadHeatmapData(crimeType, kecamatan);
});

// Pastikan layer kecamatan aktif ketika filter berubah
document.getElementById('kecamatan-filter').addEventListener('change', function() {
});
</script>

<?= $this->endSection() ?>