// File: public/js/peta-layer-control.js
// FIXED: Auto zoom now works properly and added toggle for wilayah boundaries

let map;
let layerControl;
let baseLayers = {};
let overlayLayers = {};

// Layer groups
let crimeMarkersLayer;
let wilayahLayer;
let heatmapLayer;
let tutupanLahanLayer;
let clusteringLayer;

// Grid layer groups
let gridLayers = {};

// Current filters
let currentCrimeType = 'all';
let currentWilayah = 'all';

// Temporary marker for click location
let tempMarker = null;

// Global flag untuk track modal state
window.isAddCrimeModalOpen = false;
window.isManualPickerActive = false;

// Flag untuk track wilayah layer visibility
let isWilayahLayerVisible = true;

// Inisialisasi peta
function initMap() {
    // Inisialisasi map dengan center Kabupaten Bandung
    map = L.map('mapid').setView([-6.9175, 107.6191], 11);
    loadKontur2();
    // ===== BASE LAYERS =====
    const googleSatellite = L.tileLayer('http://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        attribution: 'Google Satellite'
    });
    
    const openStreetMap = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    });
    
    const esriWorldImagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Esri World Imagery',
        maxZoom: 19
    });
    
    const cartoDBLight = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '© OpenStreetMap, © CartoDB',
        maxZoom: 19
    });
    
    // Set default base layer
    openStreetMap.addTo(map);
    
    // Store base layers
    baseLayers = {
        "Open Street Map": openStreetMap,
        "Google Satellite Hybrid": googleSatellite,
        "Esri World Imagery": esriWorldImagery,
        "CartoDB Light": cartoDBLight
    };
    
    // ===== OVERLAY LAYERS =====
    
    // Crime Markers Layer Group
    crimeMarkersLayer = L.layerGroup().addTo(map);
    
    // Wilayah Polygon Layer Group
    wilayahLayer = L.layerGroup().addTo(map);
    
    // Tutupan Lahan Layer Group
    tutupanLahanLayer = L.layerGroup();
    
    // Clustering Results Layer Group
    clusteringLayer = L.layerGroup();
    
    // Initialize Grid Layers
    for (let i = 1; i <= 7; i++) {
        gridLayers[`Grid ${i}`] = L.layerGroup();
    }
    
    // Store overlay layers dengan grouping
    overlayLayers = {
        "<b style='color: #4e73df;'>📍 Data Kriminalitas</b>": {
            "Crime Markers": crimeMarkersLayer
        },
        "<b style='color: #1cc88a;'>🗺️ Batas Wilayah</b>": {
            "Batas Kecamatan": wilayahLayer
        },
        "<b style='color: #17a2b8;'>🔲 Peta Udara Sungai Citarum</b>": {
            "Grid 1": gridLayers["Grid 1"],
            "Grid 2": gridLayers["Grid 2"],
            "Grid 3": gridLayers["Grid 3"],
            "Grid 4": gridLayers["Grid 4"],
            "Grid 5": gridLayers["Grid 5"],
            "Grid 6": gridLayers["Grid 6"],
            "Grid 7": gridLayers["Grid 7"]
        }
    };
    
    // Create custom layer control
    createCustomLayerControl();
    
    // Load initial data
    loadWilayahData('all');
    loadCrimeData('all', 'all');
    
    // Setup event listeners
    setupFilters();
    
    // Setup map click for adding new crime location
    setupMapClickForAddData();
    
    // Load initial statistics
    setTimeout(() => {
        updateStatistics();
    }, 500);
}

// Create custom layer control dengan grouping
function createCustomLayerControl() {
    const LayerControlWithGroups = L.Control.extend({
        options: {
            position: 'topright',
            collapsed: true
        },
        
        onAdd: function(map) {
            const container = L.DomUtil.create('div', 'leaflet-control-layers leaflet-control');
            
            // Toggle button
            const toggleButton = L.DomUtil.create('a', 'leaflet-control-layers-toggle', container);
            toggleButton.href = '#';
            toggleButton.title = 'Layers';
            
            // Layers list container
            const form = L.DomUtil.create('form', 'leaflet-control-layers-list', container);
            form.style.display = 'none';
            form.style.maxHeight = '500px';
            form.style.overflowY = 'auto';
            
            // Base layers section
            const baseSection = L.DomUtil.create('div', 'leaflet-control-layers-base', form);
            const baseLabel = L.DomUtil.create('div', 'leaflet-control-layers-group-name', baseSection);
            baseLabel.innerHTML = '<b>🗺️ Base Maps</b>';
            baseLabel.style.marginBottom = '8px';
            baseLabel.style.fontSize = '14px';
            
            for (let name in baseLayers) {
                const label = L.DomUtil.create('label', '', baseSection);
                label.style.display = 'block';
                label.style.marginLeft = '10px';
                label.style.marginBottom = '5px';
                
                const input = L.DomUtil.create('input', '', label);
                input.type = 'radio';
                input.name = 'base';
                input.checked = (name === "Open Street Map");
                input.layer = baseLayers[name];
                
                L.DomEvent.on(input, 'click', function() {
                    for (let l in baseLayers) {
                        map.removeLayer(baseLayers[l]);
                    }
                    map.addLayer(this.layer);
                });
                
                const span = L.DomUtil.create('span', '', label);
                span.innerHTML = ' ' + name;
            }
            
            // Separator
            const separator = L.DomUtil.create('div', 'leaflet-control-layers-separator', form);
            separator.style.margin = '10px 0';
            
            // Overlay layers section with groups
            const overlaySection = L.DomUtil.create('div', 'leaflet-control-layers-overlays', form);
            
            for (let groupName in overlayLayers) {
                const groupDiv = L.DomUtil.create('div', 'leaflet-control-layers-group', overlaySection);
                groupDiv.style.marginBottom = '15px';
                
                const groupLabel = L.DomUtil.create('div', 'leaflet-control-layers-group-name', groupDiv);
                groupLabel.innerHTML = groupName;
                groupLabel.style.marginBottom = '8px';
                groupLabel.style.fontSize = '14px';
                groupLabel.style.cursor = 'pointer';
                
                const layersContainer = L.DomUtil.create('div', 'layers-container', groupDiv);
                layersContainer.style.marginLeft = '10px';
                
                const layers = overlayLayers[groupName];
                for (let layerName in layers) {
                    const label = L.DomUtil.create('label', '', layersContainer);
                    label.style.display = 'block';
                    label.style.marginBottom = '5px';
                    
                    const input = L.DomUtil.create('input', '', label);
                    input.type = 'checkbox';
                    input.layer = layers[layerName];
                    
                    // Check if layer should be checked by default
                    input.checked = map.hasLayer(layers[layerName]);
                    
                    L.DomEvent.on(input, 'click', function() {
                        if (this.checked) {
                            map.addLayer(this.layer);
                            // Load data if needed
                            if (layerName.includes("Grid")) {
                                loadGridData(layerName);
                            }
                        } else {
                            map.removeLayer(this.layer);
                        }
                    });
                    
                    const span = L.DomUtil.create('span', '', label);
                    span.innerHTML = ' ' + layerName;
                }
                
                // Add toggle functionality to group label
                L.DomEvent.on(groupLabel, 'click', function() {
                    if (layersContainer.style.display === 'none') {
                        layersContainer.style.display = 'block';
                    } else {
                        layersContainer.style.display = 'none';
                    }
                });
            }
            
            // Add toggle untuk batas wilayah
            const wilayahToggleDiv = L.DomUtil.create('div', 'wilayah-toggle', form);
            wilayahToggleDiv.style.marginTop = '10px';
            wilayahToggleDiv.style.padding = '8px';
            wilayahToggleDiv.style.background = '#f8f9fa';
            wilayahToggleDiv.style.borderRadius = '4px';
            wilayahToggleDiv.style.border = '1px solid #dee2e6';
            
            const wilayahToggleLabel = L.DomUtil.create('label', '', wilayahToggleDiv);
            wilayahToggleLabel.style.display = 'flex';
            wilayahToggleLabel.style.alignItems = 'center';
            wilayahToggleLabel.style.cursor = 'pointer';
            wilayahToggleLabel.style.fontSize = '13px';
            wilayahToggleLabel.style.fontWeight = 'bold';
            wilayahToggleLabel.style.color = '#1cc88a';
            
            const wilayahToggleInput = L.DomUtil.create('input', '', wilayahToggleLabel);
            wilayahToggleInput.type = 'checkbox';
            wilayahToggleInput.checked = isWilayahLayerVisible;
            wilayahToggleInput.style.marginRight = '8px';
            
            const wilayahToggleText = L.DomUtil.create('span', '', wilayahToggleLabel);
            wilayahToggleText.innerHTML = '👁️ Tampilkan Batas Wilayah';
            
            // Toggle event untuk batas wilayah
            L.DomEvent.on(wilayahToggleInput, 'change', function() {
                isWilayahLayerVisible = this.checked;
                if (this.checked) {
                    map.addLayer(wilayahLayer);
                    showSuccessNotification('Batas wilayah ditampilkan');
                } else {
                    map.removeLayer(wilayahLayer);
                    showSuccessNotification('Batas wilayah disembunyikan');
                }
            });
            
            // Toggle functionality
            L.DomEvent.on(toggleButton, 'click', function(e) {
                L.DomEvent.preventDefault(e);
                if (container.classList.contains('leaflet-control-layers-expanded')) {
                    container.classList.remove('leaflet-control-layers-expanded');
                    form.style.display = 'none';
                } else {
                    container.classList.add('leaflet-control-layers-expanded');
                    form.style.display = 'block';
                }
            });
            
            // Prevent map interactions when using control
            L.DomEvent.disableClickPropagation(container);
            L.DomEvent.disableScrollPropagation(container);
            
            return container;
        }
    });
    
    new LayerControlWithGroups().addTo(map);
}

// Setup map click untuk menambah data
function setupMapClickForAddData() {
    console.log('Setup map click listener initialized');
    
    // Function to handle map click
    function handleMapClick(e) {
        // SKIP if manual picker is active
        if (window.isManualPickerActive) {
            console.log('⏭️ Manual picker active, skipping global handler');
            return;
        }
        
        console.log('Map clicked! isAddCrimeModalOpen:', window.isAddCrimeModalOpen);
        
        // Hanya aktif jika modal tambah data terbuka
        if (window.isAddCrimeModalOpen) {
            const lat = e.latlng.lat.toFixed(6);
            const lng = e.latlng.lng.toFixed(6);
            
            console.log('✓ Selected coordinates:', lat, lng);
            
            // Update form inputs
            const latInput = document.getElementById('crime_lat');
            const lngInput = document.getElementById('crime_lng');
            
            if (latInput && lngInput) {
                latInput.value = lat;
                lngInput.value = lng;
                
                // Highlight inputs briefly
                latInput.style.backgroundColor = '#90EE90';
                lngInput.style.backgroundColor = '#90EE90';
                latInput.style.transition = 'background-color 0.3s';
                lngInput.style.transition = 'background-color 0.3s';
                
                setTimeout(() => {
                    latInput.style.backgroundColor = '';
                    lngInput.style.backgroundColor = '';
                }, 1500);
                
                console.log('✓ Inputs updated:', lat, lng);
            } else {
                console.error('❌ Lat/Lng inputs not found!');
            }
            
            // Remove previous temp marker
            if (tempMarker) {
                map.removeLayer(tempMarker);
            }
            
            // Add temporary marker with animation
            tempMarker = L.marker([lat, lng], {
                icon: L.divIcon({
                    className: 'temp-marker-icon',
                    html: '<div class="temp-marker"></div>',
                    iconSize: [20, 20],
                    iconAnchor: [10, 10]
                }),
                zIndexOffset: 1000
            }).addTo(map);
            
            console.log('✓ Temp marker added');
            
            // Add popup to temp marker
            tempMarker.bindPopup(`
                <div style="text-align: center; padding: 8px;">
                    <strong style="color: #28a745; font-size: 14px;">✓ Lokasi Terpilih</strong><br>
                    <small style="color: #666;">Lat: ${lat}<br>Lng: ${lng}</small>
                </div>
            `).openPopup();
            
            // Pan to marker
            map.panTo([lat, lng]);
            
            // Show success notification
            showSuccessNotification('✅ Lokasi berhasil dipilih: ' + lat + ', ' + lng);
        } else {
            console.log('❌ Modal not open, ignoring click');
        }
    }
    
    // Register map click event
    map.on('click', handleMapClick);
    console.log('✓ Map click event registered');
    
    // Setup modal event listeners
    setupModalEventListeners();
}

// Setup modal event listeners
function setupModalEventListeners() {
    const modalElement = document.getElementById('addCrimeModal');
    
    if (!modalElement) {
        console.error('❌ Modal element #addCrimeModal not found!');
        return;
    }
    
    // Using jQuery if available
    if (typeof $ !== 'undefined') {
        $('#addCrimeModal').on('shown.bs.modal', function() {
            window.isAddCrimeModalOpen = true;
            console.log('✓ Modal opened (jQuery), flag set to TRUE');
            
            if (map && map.getContainer()) {
                map.getContainer().style.cursor = 'crosshair';
            }
        });
        
        $('#addCrimeModal').on('hidden.bs.modal', function() {
            window.isAddCrimeModalOpen = false;
            console.log('✓ Modal closed (jQuery), flag set to FALSE');
            
            if (map && map.getContainer()) {
                map.getContainer().style.cursor = '';
            }
            
            // Remove temp marker when modal closed
            if (tempMarker) {
                map.removeLayer(tempMarker);
                tempMarker = null;
            }
        });
        
        console.log('✓ jQuery modal event listeners attached');
    }
    
    // Vanilla JS
    modalElement.addEventListener('shown.bs.modal', function() {
        window.isAddCrimeModalOpen = true;
        console.log('✓ Modal opened (Vanilla), flag set to TRUE');
    });
    
    modalElement.addEventListener('hidden.bs.modal', function() {
        window.isAddCrimeModalOpen = false;
        console.log('✓ Modal closed (Vanilla), flag set to FALSE');
    });
    
    console.log('✓ Modal event listeners setup complete');
}

// Setup filter event listeners
function setupFilters() {
    // Filter jenis crime
    document.getElementById('crime-type-filter').addEventListener('change', function() {
        currentCrimeType = this.value;
        loadCrimeData(currentCrimeType, currentWilayah);
        updateStatistics();
    });
    
    // Filter wilayah
    document.getElementById('wilayah-filter').addEventListener('change', function() {
        currentWilayah = this.value;
        loadWilayahData(currentWilayah);
        loadCrimeData(currentCrimeType, currentWilayah);
        updateStatistics();
    });
    
    // Toggle heatmap
    document.getElementById('toggle-heatmap').addEventListener('change', function() {
        if (this.checked) {
            loadHeatmapData(currentCrimeType, currentWilayah);
        } else {
            if (heatmapLayer) {
                map.removeLayer(heatmapLayer);
            }
        }
    });
    
    // Form submit handler
    document.getElementById('addCrimeForm').addEventListener('submit', function(e) {
        e.preventDefault();
        saveCrimeData();
    });
    
    // Modal close handler - remove temp marker
    $('#addCrimeModal').on('hidden.bs.modal', function() {
        if (tempMarker) {
            map.removeLayer(tempMarker);
            tempMarker = null;
        }
    });
}

// Save crime data
function saveCrimeData() {
    const formData = new FormData(document.getElementById('addCrimeForm'));
    
    showLoading();
    
    fetch('/peta/saveCrimeData', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        hideLoading();
        
        if (result.success) {
            // Close modal
            $('#addCrimeModal').modal('hide');
            
            // Reset form
            document.getElementById('addCrimeForm').reset();
            
            // Remove temp marker
            if (tempMarker) {
                map.removeLayer(tempMarker);
                tempMarker = null;
            }
            
            // Reload data
            loadCrimeData(currentCrimeType, currentWilayah);
            updateStatistics();
            
            // Show success message
            showSuccessNotification('Data berhasil disimpan!');
        } else {
            showError(result.message || 'Gagal menyimpan data');
        }
    })
    .catch(error => {
        hideLoading();
        showError('Gagal menyimpan data: ' + error.message);
    });
}

// Load grid data
function loadGridData(gridName) {
    console.log('Loading grid:', gridName);
    
    const gridNumber = parseInt(gridName.replace('Grid ', ''));
    const layer = gridLayers[gridName];
    
    // Clear existing layers
    layer.clearLayers();
    
    // Generate grid bounds based on grid number
    const baseLatOffset = -6.9175;
    const baseLngOffset = 107.6191;
    const gridSize = 0.05; // Size of each grid
    
    const row = Math.floor((gridNumber - 1) / 3);
    const col = (gridNumber - 1) % 3;
    
    const minLat = baseLatOffset + (row * gridSize);
    const maxLat = baseLatOffset + ((row + 1) * gridSize);
    const minLng = baseLngOffset + (col * gridSize);
    const maxLng = baseLngOffset + ((col + 1) * gridSize);
    
    // Create grid rectangle
    const bounds = [[minLat, minLng], [maxLat, maxLng]];
    
    const rectangle = L.rectangle(bounds, {
        color: '#17a2b8',
        weight: 3,
        fillColor: '#17a2b8',
        fillOpacity: 0.2,
        dashArray: '10, 5'
    });
    
    rectangle.bindPopup(`
        <div style="text-align: center;">
            <h4 style="margin: 0 0 10px 0; color: #17a2b8;">📍 ${gridName}</h4>
            <p style="margin: 5px 0;"><strong>Area Peta Udara</strong></p>
            <p style="margin: 5px 0; font-size: 0.9em;">Sungai Citarum</p>
            <hr style="margin: 10px 0;">
            <p style="font-size: 0.85em; color: #666;">Koordinat: ${minLat.toFixed(4)}, ${minLng.toFixed(4)}</p>
        </div>
    `);
    
    rectangle.addTo(layer);
    
    // Add grid label
    const centerLat = (minLat + maxLat) / 2;
    const centerLng = (minLng + maxLng) / 2;
    
    const labelMarker = L.marker([centerLat, centerLng], {
        icon: L.divIcon({
            className: 'grid-label',
            html: `<div style="background: rgba(23, 162, 184, 0.8); color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold; white-space: nowrap;">${gridName}</div>`,
            iconSize: [60, 30],
            iconAnchor: [30, 15]
        })
    });
    
    labelMarker.addTo(layer);
}

// Load crime data - FIXED AUTO ZOOM
function loadCrimeData(crimeType, wilayah) {
    crimeMarkersLayer.clearLayers();
    showLoading();
    
    fetch(`/peta/getMapData?type=${crimeType}&wilayah=${wilayah}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(result => {
            hideLoading();
            
            if (!result || !result.success) {
                console.error('Invalid response:', result);
                return;
            }
            
            const geoData = result.data;
            const bounds = result.bounds;
            
            // Definisi warna berdasarkan jenis crime
            const crimeColors = {
                'Kategori A': '#a41f1f',
                'Kategori B': '#0d683f',
                'Kategori C': '#04eeff',
                'Kategori D': '#91ff00'
            };
            
            // Fungsi untuk membuat custom marker dengan warna
            const createColoredIcon = (color) => {
                return L.divIcon({
                    className: 'custom-marker',
                    html: `<div style="background-color: ${color}; width: 25px; height: 25px; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 5px rgba(0,0,0,0.5);"></div>`,
                    iconSize: [25, 25],
                    iconAnchor: [12, 12],
                    popupAnchor: [0, -12]
                });
            };
            
            // Tambahkan markers
            geoData.features.forEach(feature => {
                const props = feature.properties;
                const coords = feature.geometry.coordinates;
                
                const color = crimeColors[props.type] || crimeColors['default'];
                const icon = createColoredIcon(color);
                
                const marker = L.marker([coords[1], coords[0]], { icon: icon });
                
                const popupContent = `
                    <div class="crime-popup">
                        <h4>${props.name}</h4>
                        <table class="popup-table">
                            <tr>
                                <td><strong>Jenis:</strong></td>
                                <td><span class="badge badge-${props.severity}">${props.type}</span></td>
                            </tr>
                            <tr>
                                <td><strong>Lokasi:</strong></td>
                                <td>${props.location}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal:</strong></td>
                                <td>${formatDate(props.date)}</td>
                            </tr>
                            <tr>
                                <td><strong>Jumlah Kasus:</strong></td>
                                <td>${props.count}</td>
                            </tr>
                        </table>
                        ${props.description ? `<p class="description">${props.description}</p>` : ''}
                    </div>
                `;
                
                marker.bindPopup(popupContent);
                marker.addTo(crimeMarkersLayer);
            });
            
            // FIXED AUTO ZOOM - Handle bounds properly
            if (bounds && geoData.features.length > 0) {
                try {
                    // Pastikan bounds valid
                    if (bounds.minLat && bounds.maxLat && bounds.minLng && bounds.maxLng) {
                        const leafletBounds = L.latLngBounds(
                            [bounds.minLat, bounds.minLng],
                            [bounds.maxLat, bounds.maxLng]
                        );
                        
                        // Validasi bounds
                        if (leafletBounds.isValid()) {
                            map.fitBounds(leafletBounds, { 
                                padding: [50, 50],
                                maxZoom: 15 // Batasi zoom maksimum untuk mencegah zoom terlalu dekat
                            });
                            console.log('✓ Auto zoom applied to bounds:', bounds);
                        } else {
                            console.warn('❌ Invalid bounds, using default view');
                            map.setView([-6.9175, 107.6191], 11);
                        }
                    } else {
                        console.warn('❌ Incomplete bounds data, using default view');
                        map.setView([-6.9175, 107.6191], 11);
                    }
                } catch (error) {
                    console.error('❌ Error during auto zoom:', error);
                    map.setView([-6.9175, 107.6191], 11);
                }
            } else {
                console.log('ℹ️ No data or bounds, using default view');
                map.setView([-6.9175, 107.6191], 11);
            }
            
            updateInfoPanel(result.total, crimeType, wilayah);
            
        })
        .catch(error => {
            hideLoading();
            console.error('❌ Error loading crime data:', error);
            // Fallback to default view on error
            map.setView([-6.9175, 107.6191], 11);
        });
}

// Load wilayah data - FIXED VERSION dengan toggle support
function loadWilayahData(wilayah) {
    // Clear existing layers only if wilayah layer is visible
    if (isWilayahLayerVisible) {
        wilayahLayer.clearLayers();
    }
    
    fetch(`/peta/getWilayahData?wilayah=${wilayah}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(result => {
            if (!result || !result.success) {
                console.error('Invalid response:', result);
                return;
            }
            
            const geoData = result.data;
            const bounds = result.bounds;
            
            // Only add to map if wilayah layer is visible
            if (isWilayahLayerVisible) {
                L.geoJSON(geoData, {
                    style: function(feature) {
                        return {
                            fillColor: feature.properties.color || '#3388ff',
                            weight: 2,
                            opacity: 1,
                            color: '#0066cc',
                            fillOpacity: 0.2
                        };
                    },
                    onEachFeature: function(feature, layer) {
                        const props = feature.properties;
                        
                        const popupContent = `
                            <div class="wilayah-popup">
                                <h4>${props.name}</h4>
                                <table class="popup-table">
                                    <tr>
                                        <td><strong>Kecamatan:</strong></td>
                                        <td>${props.kecamatan}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Luas Area Kerja:</strong></td>
                                        <td>${props.luas} km²</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Populasi:</strong></td>
                                        <td>${formatNumber(props.populasi)}</td>
                                    </tr>
                                </table>
                            </div>
                        `;
                        
                        layer.bindPopup(popupContent);
                        
                        // **FIX: Make polygon interactive FALSE to allow map clicks through it**
                        layer.options.interactive = false;
                        
                        // Optional: Add hover effect (doesn't block clicks)
                        layer.on('mouseover', function() {
                            this.setStyle({ fillOpacity: 0.4, weight: 3 });
                        });
                        
                        layer.on('mouseout', function() {
                            this.setStyle({ fillOpacity: 0.2, weight: 2 });
                        });
                    }
                }).addTo(wilayahLayer);
            }
            
            // Auto zoom untuk wilayah tertentu
            if (wilayah !== 'all' && geoData.features.length > 0 && isWilayahLayerVisible) {
                try {
                    if (bounds && bounds.minLat && bounds.maxLat && bounds.minLng && bounds.maxLng) {
                        const leafletBounds = L.latLngBounds(
                            [bounds.minLat, bounds.minLng],
                            [bounds.maxLat, bounds.maxLng]
                        );
                        
                        if (leafletBounds.isValid()) {
                            map.fitBounds(leafletBounds, { 
                                padding: [50, 50],
                                maxZoom: 13
                            });
                            console.log('✓ Wilayah auto zoom applied');
                        }
                    }
                } catch (error) {
                    console.error('❌ Error during wilayah auto zoom:', error);
                }
            }
        })
        .catch(error => {
            console.error('❌ Gagal memuat data wilayah:', error);
        });
}

// Load heatmap data 
function loadHeatmapData(crimeType, wilayah) {
    fetch(`/peta/getHeatmapData?type=${crimeType}&wilayah=${wilayah}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(result => {
            if (!result || !result.success) {
                console.error('Invalid heatmap response:', result);
                return;
            }
            
            if (heatmapLayer) {
                map.removeLayer(heatmapLayer);
            }
            
            const heatData = result.data.map(point => {
                return [point.lat, point.lng, point.intensity];
            });
            
            heatmapLayer = L.heatLayer(heatData, {
                radius: 25,
                blur: 15,
                maxZoom: 17,
                max: 1.0,
                gradient: {
                    0.0: 'blue',
                    0.5: 'yellow',
                    1.0: 'red'
                }
            }).addTo(map);
        })
        .catch(error => {
            console.error('Gagal memuat heatmap:', error);
        });
}

// Update statistics
function updateStatistics() {
    fetch(`/peta/getStatistics?type=${currentCrimeType}&wilayah=${currentWilayah}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(result => {
            if (!result || !result.success) {
                console.error('Invalid statistics response:', result);
                return;
            }
            
            const stats = result.data;
            
            document.getElementById('total-incidents').textContent = formatNumber(stats.total_incidents);
            
            updateTypeChart(stats.by_type);
            updateLocationChart(stats.by_location);
            
            document.getElementById('high-severity').textContent = formatNumber(stats.by_severity.high);
            document.getElementById('medium-severity').textContent = formatNumber(stats.by_severity.medium);
            document.getElementById('low-severity').textContent = formatNumber(stats.by_severity.low);
        })
        .catch(error => {
            console.error('Gagal memuat statistik:', error);
            document.getElementById('total-incidents').textContent = '0';
            document.getElementById('high-severity').textContent = '0';
            document.getElementById('medium-severity').textContent = '0';
            document.getElementById('low-severity').textContent = '0';
        });
}

// Helper functions
function updateTypeChart(typeData) {
    const typeContainer = document.getElementById('type-stats');
    if (typeContainer) {
        let html = '<h6 class="text-uppercase mb-2"><i class="fas fa-chart-bar"></i> By Crime Type:</h6>';
        
        if (Object.keys(typeData).length === 0) {
            html += '<p class="text-muted small">Tidak ada data</p>';
        } else {
            html += '<ul class="list-unstyled small">';
            for (const [type, count] of Object.entries(typeData)) {
                html += `<li>${type}: <strong>${count}</strong></li>`;
            }
            html += '</ul>';
        }
        
        typeContainer.innerHTML = html;
    }
}

function updateLocationChart(locationData) {
    const locationContainer = document.getElementById('location-stats');
    if (locationContainer) {
        let html = '<h6 class="text-uppercase mb-2"><i class="fas fa-map"></i> By Location:</h6>';
        
        if (Object.keys(locationData).length === 0) {
            html += '<p class="text-muted small">Tidak ada data</p>';
        } else {
            html += '<ul class="list-unstyled small">';
            for (const [location, count] of Object.entries(locationData)) {
                html += `<li>${location}: <strong>${count}</strong></li>`;
            }
            html += '</ul>';
        }
        
        locationContainer.innerHTML = html;
    }
}

function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return date.toLocaleDateString('id-ID', options);
}

function formatNumber(num) {
    return new Intl.NumberFormat('id-ID').format(num);
}

function updateInfoPanel(total, crimeType, wilayah) {
    const crimeText = crimeType === 'all' ? 'Semua Jenis' : crimeType;
    const wilayahText = wilayah === 'all' ? 'Semua Wilayah' : wilayah;
}

function showLoading() {
    document.getElementById('loading-overlay').style.display = 'flex';
}

function hideLoading() {
    document.getElementById('loading-overlay').style.display = 'none';
}

function showError(message) {
    alert('Error: ' + message);
}

function showNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'alert alert-info';
    notification.style.position = 'fixed';
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.zIndex = '10000';
    notification.innerHTML = `<i class="fas fa-info-circle"></i> ${message}`;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

function showSuccessNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'alert alert-success';
    notification.style.position = 'fixed';
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.zIndex = '10000';
    notification.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Manual enable location picker
function enableLocationPicker() {
    console.log('🎯 enableLocationPicker() called');
    
    // Set manual picker flag to TRUE
    window.isManualPickerActive = true;
    console.log('✓ Manual picker flag set to TRUE');
    
    // Hide the modal temporarily
    $('#addCrimeModal').modal('hide');
    console.log('✓ Modal hidden');
    
    // Show notification
    showNotification('🎯 Mode pilih lokasi AKTIF! Klik pada peta sekarang...');
    
    // Change cursor to crosshair
    if (map && map.getContainer()) {
        map.getContainer().style.cursor = 'crosshair';
        map.getContainer().style.border = '3px solid #28a745';
    }
    
    // Wait for modal to fully hide before setting up click handler
    setTimeout(() => {
        console.log('✓ Setting up one-time click handler...');
        
        // Force add one-time click handler
        map.once('click', function(e) {
            const lat = e.latlng.lat.toFixed(6);
            const lng = e.latlng.lng.toFixed(6);
            
            console.log('📍 Location picked manually:', lat, lng);
            
            // Update inputs
            const latInput = document.getElementById('crime_lat');
            const lngInput = document.getElementById('crime_lng');
            
            if (latInput && lngInput) {
                latInput.value = lat;
                lngInput.value = lng;
                
                // Highlight with green
                latInput.style.backgroundColor = '#90EE90';
                lngInput.style.backgroundColor = '#90EE90';
                latInput.style.fontWeight = 'bold';
                lngInput.style.fontWeight = 'bold';
                
                setTimeout(() => {
                    latInput.style.backgroundColor = '';
                    lngInput.style.backgroundColor = '';
                    latInput.style.fontWeight = '';
                    lngInput.style.fontWeight = '';
                }, 2000);
                
                console.log('✓ Inputs updated:', lat, lng);
            }
            
            // Remove previous marker
            if (tempMarker) {
                map.removeLayer(tempMarker);
            }
            
            // Add marker
            tempMarker = L.marker([lat, lng], {
                icon: L.divIcon({
                    className: 'temp-marker-icon',
                    html: '<div class="temp-marker"></div>',
                    iconSize: [20, 20],
                    iconAnchor: [10, 10]
                }),
                zIndexOffset: 1000
            }).addTo(map);
            
            tempMarker.bindPopup(`
                <div style="text-align: center; padding: 5px;">
                    <strong style="color: #28a745;">✓ Lokasi Terpilih</strong><br>
                    <small>Lat: ${lat}<br>Lng: ${lng}</small>
                </div>
            `).openPopup();
            
            console.log('✓ Marker added to map');
            
            // Pan to location
            map.panTo([lat, lng]);
            
            // Show success notification
            showSuccessNotification('✅ Lokasi berhasil dipilih: ' + lat + ', ' + lng);
            
            // Reset cursor and border
            if (map && map.getContainer()) {
                map.getContainer().style.cursor = '';
                map.getContainer().style.border = '';
            }
            
            // Reset manual picker flag
            window.isManualPickerActive = false;
            console.log('✓ Manual picker flag set to FALSE');
            
            // Re-open the modal after location is picked
            setTimeout(() => {
                console.log('✓ Re-opening modal...');
                $('#addCrimeModal').modal('show');
                
                // Ensure flag is set correctly after re-opening
                setTimeout(() => {
                    window.isAddCrimeModalOpen = true;
                    console.log('✓ Modal re-opened, flag restored to TRUE');
                }, 500);
            }, 500);
        });
        
        console.log('✓ Click handler registered, waiting for map click...');
    }, 500);
}

// Initialize ketika DOM ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded');
    
    // Check if jQuery is loaded
    if (typeof $ === 'undefined') {
        console.error('❌ CRITICAL: jQuery is not loaded!');
        alert('Error: jQuery tidak terdeteksi. Beberapa fitur mungkin tidak berfungsi.');
        return;
    }
    
    // Check if Bootstrap modal is loaded
    if (typeof $.fn.modal === 'undefined') {
        console.error('❌ CRITICAL: Bootstrap modal is not loaded!');
        alert('Error: Bootstrap modal tidak terdeteksi. Beberapa fitur mungkin tidak berfungsi.');
        return;
    }
    
    console.log('✓ jQuery loaded:', $.fn.jquery);
    console.log('✓ Bootstrap loaded');
    
    // Small delay to ensure Bootstrap is fully loaded
    setTimeout(() => {
        console.log('Initializing map...');
        initMap();
        loadKontur2();
        // Extra delay for modal listeners
        setTimeout(() => {
            console.log('Setting up modal listeners...');
            console.log('✓ All systems ready');
        }, 500);
    }, 100);
});