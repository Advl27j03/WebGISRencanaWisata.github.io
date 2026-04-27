<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Content Row - Statistics Cards -->
<div class="row">

    <!-- Total Districts Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Pohon Kategori A</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">406</div>
                        <div class="text-xs text-muted">Ukuran 10-20 cm</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tree fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Police Stations Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Pohon Kategori B</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">628</div>
                        <div class="text-xs text-muted">Ukuran 21-30 cm</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tree fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Reports Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Pohon Kategori C</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">345</div>
                        <div class="text-xs text-muted">Ukuran 31-40 cm</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tree fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Handled Cases Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Pohon Kategori D</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">279</div>
                        <div class="text-xs text-muted"> Ukuran diatas 40 cm</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tree fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Highlight News Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow mb-1">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-newspaper mr-2"></i>Hasil Pekerjaan
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Box 1 -->
                    <div class="col-lg-4 mb-3 d-flex">
                        <div class="bg-light p-3 rounded w-100 d-flex flex-column h-100"
                             data-toggle="modal" data-target="#modalTopografi" style="cursor: pointer;">
                            
                            <h6 class="text-primary text-center">
                                <i class="fas fa-bullhorn mr-1"></i>Peta Topografi
                            </h6>

                            <img src="assets/img/PetaTopografi.jpg" 
                                 class="img-fluid rounded mb-2"
                                 style="height: 150px; width: 100%; object-fit: contain;">

                            <p class="mb-2 small text-center flex-grow-1">
                                Pengukuran topografi dilakukan untuk 
                                menggambarkan keadaan topografi dan tata letak di area pengukuran.
                            </p>

                            <small class="d-block text-primary text-center mt-auto">
                                Klik untuk detail
                            </small>
                        </div>
                    </div>

                    <!-- Box 2 -->
                    <div class="col-lg-4 mb-3 d-flex">
                        <div class="bg-light p-3 rounded w-100 d-flex flex-column h-100"
                             data-toggle="modal" data-target="#modalSebaranPohon" style="cursor: pointer;">
                            
                            <h6 class="text-primary text-center">
                                <i class="fas fa-bullhorn mr-1"></i>Peta Sebaran Pohon
                            </h6>

                            <img src="assets/img/PetaSebaranPohon.jpg" 
                                 class="img-fluid rounded mb-2"
                                 style="height: 150px; width: 100%; object-fit: contain;">

                            <p class="mb-2 small text-center flex-grow-1">
                                Peta Sebaran Pohon menyajikan informasi mengenai 
                                lokasi geometris, kerapatan, dan distribusi vegetasi di suatu area.
                            </p>

                            <small class="d-block text-primary text-center mt-auto">
                                Klik untuk detail
                            </small>
                        </div>
                    </div>

                    <!-- Box 3 -->
                    <div class="col-lg-4 mb-3 d-flex">
                        <div class="bg-light p-3 rounded w-100 d-flex flex-column h-100"
                             data-toggle="modal" data-target="#modalOrthophoto" style="cursor: pointer;">
                            
                            <h6 class="text-primary text-center">
                                <i class="fas fa-bullhorn mr-1"></i>Peta Orthophoto
                            </h6>

                            <img src="assets/img/PetaOrtofoto.jpg" 
                                 class="img-fluid rounded mb-2"
                                 style="height: 150px; width: 100%; object-fit: contain;">

                            <p class="mb-2 small text-center flex-grow-1">
                                Peta Orthophoto merupakan peta yang dibuat dari kumpulan foto udara 
                                melalui proses koreksi geometris (orthorektifikasi).
                            </p>

                            <small class="d-block text-primary text-center mt-auto">
                                Klik untuk detail
                            </small>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- System Information Section -->
<div class="row mb-5">
    <div class="col-lg-6 d-flex">
        <div class="card shadow mb-3 w-100 h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Sistem</h6>
            </div>
            <div class="card-body">
                <strong>Tujuan WebGIS:</strong> 
                <ul class="small pl-3 mb-2">
                    <li>Mengetahui bentukan terrain di area kawasan Sentul, Kabupaten Bogor.</li>
                    <li>Menjadi acuan dalam perencanaan pengembangan lahan.</li>
                    <li>Mendukung analisis teknis yang berkaitan dengan kondisi fisik wilayah.</li>
                    <li>Memperoleh data topografi yang akurat meliputi elevasi, kontur, dan batas lahan.</li>
                    <li>Menjadi dasar dalam penyusunan perencanaan kawasan (masterplan).</li>
                </ul>
                <small class="text-muted"><strong>Update Terakhir:</strong> <?= date('d F Y') ?></small>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
    <div class="card shadow mb-3">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Fitur Utama</h6>
        </div>
        <div class="card-body">
            <ul class="list-unstyled mb-0">
                <li><i class="fas fa-tree text-success mr-2"></i>Pemetaan Sebaran Pohon</li>
                <li><i class="fas fa-image text-primary mr-2"></i>Otrhophoto Area Kerja</li>
                <li><i class="fas fa-tags text-info mr-2"></i>Kategori Pohon</li>
                <li><i class="fas fa-fire text-danger mr-2"></i>Heatmap Sebaran Pohon</li>
            </ul>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Dashboard Charts
document.addEventListener('DOMContentLoaded', function() {
    // Area Chart
    var ctx = document.getElementById("myAreaChart");
    var myLineChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
            datasets: [{
                label: "Insiden Kriminalitas",
                lineTension: 0.3,
                backgroundColor: "rgba(78, 115, 223, 0.05)",
                borderColor: "rgba(78, 115, 223, 1)",
                pointRadius: 3,
                pointBackgroundColor: "rgba(78, 115, 223, 1)",
                pointBorderColor: "rgba(78, 115, 223, 1)",
                pointHoverRadius: 3,
                pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
                pointHoverBorderColor: "rgba(78, 115, 223, 1)",
                pointHitRadius: 10,
                pointBorderWidth: 2,
                data: [65, 72, 58, 87, 63, 75, 69, 82, 76, 91, 68, 73],
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Jumlah Insiden'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Bulan'
                    }
                }
            }
        }
    });

    // Pie Chart
    var ctx2 = document.getElementById("myPieChart");
    var myPieChart = new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ["Pencurian", "Perampokan", "Penipuan", "Narkoba", "Lainnya"],
            datasets: [{
                data: [35, 20, 15, 18, 12],
                backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'],
                hoverBackgroundColor: ['#2e59d9', '#17a673', '#2c9faf', '#e0b934', '#c0392b'],
                hoverBorderColor: "rgba(234, 236, 244, 1)",
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                tooltip: {
                    backgroundColor: "rgb(255,255,255)",
                    bodyColor: "#858796",
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    xPadding: 15,
                    yPadding: 15,
                    displayColors: false,
                    caretPadding: 10,
                },
                legend: {
                    display: true,
                    position: 'bottom'
                }
            },
            cutout: 60,
        },
    });

    // Initialize Dashboard Map for Bandung area
    var dashboardMap = L.map('dashboard-map').setView([-6.9147, 107.6098], 10);

    // Sample markers for Bandung Regency districts
    var districts = [
        {lat: -6.9147, lng: 107.6098, title: 'Bandung', incidents: 45, type: 'high'},
        {lat: -6.8650, lng: 107.5872, title: 'Lembang', incidents: 32, type: 'medium'},
        {lat: -6.9706, lng: 107.6337, title: 'Banjaran', incidents: 28, type: 'medium'},
        {lat: -6.8447, lng: 107.4944, title: 'Padalarang', incidents: 15, type: 'low'},
        {lat: -7.0167, lng: 107.5469, title: 'Soreang', incidents: 38, type: 'high'},
        {lat: -6.8206, lng: 107.6581, title: 'Cimenyan', incidents: 6, type: 'low'},
        {lat: -7.1025, lng: 107.6561, title: 'Majalaya', incidents: 25, type: 'medium'},
        {lat: -6.7747, lng: 107.6319, title: 'Cikalong Wetan', incidents: 9, type: 'low'},
        {lat: -7.0333, lng: 107.4833, title: 'Katapang', incidents: 18, type: 'medium'},
        {lat: -6.7833, lng: 107.5500, title: 'Cisarua', incidents: 12, type: 'low'},
        {lat: -6.9167, lng: 107.4333, title: 'Cipeundeuy', incidents: 14, type: 'low'},
        {lat: -7.0500, lng: 107.7000, title: 'Rancaekek', incidents: 22, type: 'medium'}
    ];

    districts.forEach(function(district) {
        var color = '#28a745'; // default green (low risk)
        if (district.type === 'high') color = '#dc3545'; // red
        else if (district.type === 'medium') color = '#ffc107'; // yellow
        
        var icon = L.divIcon({
            className: 'custom-div-icon',
            html: `<div style="background-color: ${color}; color: white; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-weight: bold; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3); font-size: 11px;">${district.incidents}</div>`,
            iconSize: [30, 30],
            iconAnchor: [15, 15]
        });
        
        L.marker([district.lat, district.lng], {icon: icon})
            .addTo(dashboardMap)
            .bindPopup(`<b>Kecamatan ${district.title}</b><br>${district.incidents} kasus kriminalitas<br><small>Tingkat risiko: ${district.type}</small>`);
    });
    
    // Add map legend
    var legend = L.control({position: 'bottomright'});
    legend.onAdd = function (map) {
        var div = L.DomUtil.create('div', 'info legend');
        div.innerHTML = `
            <div style="background: white; padding: 10px; border-radius: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.3);">
                <h6 style="margin: 0 0 8px 0; font-weight: bold; font-size: 12px;">Tingkat Risiko Kecamatan</h6>
                <div style="font-size: 11px;"><span style="color: #dc3545; font-size: 14px;">●</span> Tinggi (>30 kasus)</div>
                <div style="font-size: 11px;"><span style="color: #ffc107; font-size: 14px;">●</span> Sedang (15-30 kasus)</div>
                <div style="font-size: 11px;"><span style="color: #28a745; font-size: 14px;">●</span> Rendah (<15 kasus)</div>
            </div>
        `;
        return div;
    };
    legend.addTo(dashboardMap);
});

<!-- Box 1 -->
</script>
<div class="modal fade" id="modalTopografi" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header justify-content-center">
        <h5 class="modal-title text-center w-100">P E T A T O P O G R A F I</h5>
        <button type="button" class="close position-absolute" 
                style="right: 15px;" data-dismiss="modal">&times;</button>
      </div>

      <a href="assets/img/PetaTopografi.jpg" data-lightbox="peta" data-title="Peta Topografi">
    <img src="assets/img/PetaTopografi.jpg" 
         class="img-fluid mb-2 rounded"
         style="cursor: zoom-in;">
</a>
        <p class="text-center mx-auto" style="max-width: 600px;">
        Gambar di atas menunjukan peta topografi dan tata letak di area pengukuran, 
        pada area tersebut rata-rata area memiliki kontur yang curam. 
        Dan batas terbawahnya adalah sungai.
        </p>
      </div>
    </div>
  </div>
</div>

<!-- Box 2 -->
<div class="modal fade" id="modalSebaranPohon" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <!-- HEADER -->
      <div class="modal-header justify-content-center">
        <h5 class="modal-title text-center w-100">P E T A S E B A R A N P O H O N</h5>
        <button type="button" class="close position-absolute" 
                style="right: 15px;" data-dismiss="modal">&times;</button>
      </div>

      <!-- BODY -->
      <div class="modal-body text-center px-4 px-md-5">

        <img src="assets/img/PetaSebaranPohon.jpg" 
             class="img-fluid mb-3 rounded">

        <p class="mx-auto" style="max-width: 600px;">
          Gambar diatas menunjukan peta sebaran pohon dimana pohon 
          dikategorikan menjadi 3 kategori yaitu A (merah), B (jingga), 
          C (magenta), D (hijau). Dalam peta tersebut terdapat data jumlah 
          pohon dari setiap kategori yang dapat di deskripsikan sebagai berikut:
        </p>

        <img src="assets/img/TabelJumlahPohon.png" 
             class="img-fluid mb-3 rounded">
      </div>
    </div>
  </div>
</div>

<!-- Box 3 -->
<div class="modal fade" id="modalOrthophoto" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <!-- HEADER -->
      <div class="modal-header justify-content-center">
        <h5 class="modal-title text-center w-100">P E T A O R T H O P H O T O </h5>
        <button type="button" class="close position-absolute" 
                style="right: 15px;" data-dismiss="modal">&times;</button>
      </div>

      <!-- BODY -->
      <div class="modal-body text-center px-4 px-md-5">

        <!-- Gambar -->
        <img src="assets/img/PetaOrtofoto.jpg" 
             class="img-fluid mb-3 rounded">

        <!-- Deskripsi -->
        <p class="mx-auto" style="max-width: 600px;">
        Gambar diatas menunjukan Peta Orthophoto area pekerjaan 
        Pengukuran Topografi dan Sebaran Pohon Bumi Ariloka Sentul.
        </p>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>