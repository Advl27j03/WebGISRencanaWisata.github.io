<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Chart Controls -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"> Jenis Grafik </h6>
            </div>
            <div class="card-body">
                <div class="btn-group" role="group" aria-label="Chart Types">
                    <button type="button" class="btn btn-primary" onclick="loadChart('line')">
                        <i class="fas fa-chart-line"></i> Line Chart
                    </button>
                    <button type="button" class="btn btn-success" onclick="loadChart('bar')">
                        <i class="fas fa-chart-bar"></i> Bar Chart
                    </button>
                    <button type="button" class="btn btn-info" onclick="loadChart('pie')">
                        <i class="fas fa-chart-pie"></i> Pie Chart
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row">
    <!-- Main Chart -->
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary" id="chartTitle">Trend Kriminalitas</h6>
                <div class="dropdown no-arrow">
                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink">
                        <div class="dropdown-header">Aksi:</div>
                        <a class="dropdown-item" href="#" onclick="refreshChart()">Refresh Data</a>
                        <a class="dropdown-item" href="#" onclick="exportChart()">Export Chart</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div id="loadingChart" class="text-center" style="display: none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2">Memuat data...</p>
                </div>
                <div class="chart-container" style="position: relative; height: 400px;">
                    <canvas id="mainChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Ringkasan Statistik</h6>
            </div>
            <div class="card-body">
                <div class="row no-gutters">
                    <div class="col-12 mb-3">
                        <div class="small text-gray-500">Total Kasus</div>
                        <div class="h4 font-weight-bold" id="totalCases">-</div>
                    </div>
                    <div class="col-12 mb-3">
                        <div class="small text-gray-500">Tertinggi</div>
                        <div class="h5 font-weight-bold text-success" id="highestCase">-</div>
                    </div>
                    <div class="col-12 mb-3">
                        <div class="small text-gray-500">Trend</div>
                        <div class="h5 font-weight-bold text-info" id="trendInfo">-</div>
                    </div>
                </div>
                
                <div class="progress mb-3">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: 0%" id="progressBar"></div>
                </div>
                
                <div class="small text-gray-500">
                    Update terakhir: <span id="lastUpdate">-</span>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <a href="<?= base_url('statistik') ?>" class="btn btn-primary btn-sm btn-block mb-2">
                    <i class="fas fa-table"></i> Lihat Tabel
                </a>
                <a href="<?= base_url('peta') ?>" class="btn btn-info btn-sm btn-block mb-2">
                    <i class="fas fa-map"></i> Peta Bandung
                </a>
                <button class="btn btn-success btn-sm btn-block" onclick="downloadData()">
                    <i class="fas fa-download"></i> Download Data
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let mainChart = null;

// Data detail untuk setiap wilayah
const wilayahDetailData = {
    'Polsek Baleendah': {
        'Aniaya': 4,
        'AniayaBerat': 5,
        'Curas': 5,
        'Curat': 11,
        'CunramorR4': 0,
        'CunramorR2': 14,
        'Perkosaan': 0,
        'Perjudian': 1,
        'Perusakan': 0,
        'Penipuan': 1,
        'Penggelapan': 5,
        'Pencurian': 0,
        'KDRT': 0,
        'Sajam': 6,
        'TidakSenang': 0,
        'Pengeroyokan': 17,
        'Pencabulan': 0,
        'LainLain': 5
    },
    'Polsek Banjaran': {
        'Aniaya': 16,
        'AniayaBerat': 0,
        'Curas': 1,
        'Curat': 6,
        'CunramorR4': 0,
        'CunramorR2': 4,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 0,
        'Penipuan': 6,
        'Penggelapan': 4,
        'Pencurian': 1,
        'KDRT': 0,
        'Sajam': 1,
        'TidakSenang': 0,
        'Pengeroyokan': 25,
        'Pencabulan': 0,
        'LainLain': 1
    },
    'Polsek Bojong Soang': {
        'Aniaya': 2,
        'AniayaBerat': 0,
        'Curas': 0,
        'Curat': 0,
        'CunramorR4': 0,
        'CunramorR2': 7,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 0,
        'Penipuan': 1,
        'Penggelapan': 2,
        'Pencurian': 9,
        'KDRT': 0,
        'Sajam': 0,
        'TidakSenang': 0,
        'Pengeroyokan': 1,
        'Pencabulan': 0,
        'LainLain': 1
    },
    'Polsek Cangkuang': {
        'Aniaya': 19,
        'AniayaBerat': 1,
        'Curas': 0,
        'Curat': 11,
        'CunramorR4': 0,
        'CunramorR2': 3,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 1,
        'Penipuan': 8,
        'Penggelapan': 0,
        'Pencurian': 1,
        'KDRT': 0,
        'Sajam': 3,
        'TidakSenang': 0,
        'Pengeroyokan': 10,
        'Pencabulan': 1,
        'LainLain': 11
    },
    'Polsek Cicalengka': {
        'Aniaya': 20,
        'AniayaBerat': 2,
        'Curas': 1,
        'Curat': 6,
        'CunramorR4': 2,
        'CunramorR2': 4,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 0,
        'Penipuan': 12,
        'Penggelapan': 2,
        'Pencurian': 6,
        'KDRT': 2,
        'Sajam': 4,
        'TidakSenang': 0,
        'Pengeroyokan': 9,
        'Pencabulan': 0,
        'LainLain': 6
    },
    'Polsek Cikancung': {
        'Aniaya': 3,
        'AniayaBerat': 1,
        'Curas': 0,
        'Curat': 4,
        'CunramorR4': 1,
        'CunramorR2': 5,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 0,
        'Penipuan': 1,
        'Penggelapan': 2,
        'Pencurian': 3,
        'KDRT': 0,
        'Sajam': 0,
        'TidakSenang': 0,
        'Pengeroyokan': 11,
        'Pencabulan': 0,
        'LainLain': 3
    },
    'Polsek Cileunyi': {
        'Aniaya': 15,
        'AniayaBerat': 0,
        'Curas': 1,
        'Curat': 7,
        'CunramorR4': 0,
        'CunramorR2': 9,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 1,
        'Penipuan': 10,
        'Penggelapan': 6,
        'Pencurian': 3,
        'KDRT': 1,
        'Sajam': 1,
        'TidakSenang': 1,
        'Pengeroyokan': 3,
        'Pencabulan': 0,
        'LainLain': 6
    },
    'Polsek Cimaung': {
        'Aniaya': 2,
        'AniayaBerat': 0,
        'Curas': 2,
        'Curat': 1,
        'CunramorR4': 0,
        'CunramorR2': 1,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 0,
        'Penipuan': 2,
        'Penggelapan': 0,
        'Pencurian': 5,
        'KDRT': 0,
        'Sajam': 0,
        'TidakSenang': 0,
        'Pengeroyokan': 4,
        'Pencabulan': 0,
        'LainLain': 0
    },
    'Polsek Cimenyan': {
        'Aniaya': 4,
        'AniayaBerat': 3,
        'Curas': 1,
        'Curat': 2,
        'CunramorR4': 1,
        'CunramorR2': 4,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 0,
        'Penipuan': 0,
        'Penggelapan': 0,
        'Pencurian': 4,
        'KDRT': 1,
        'Sajam': 0,
        'TidakSenang': 0,
        'Pengeroyokan': 3,
        'Pencabulan': 0,
        'LainLain': 3
    },
    'Polsek Ciparay': {
        'Aniaya': 2,
        'AniayaBerat': 11,
        'Curas': 4,
        'Curat': 3,
        'CunramorR4': 1,
        'CunramorR2': 1,
        'Perkosaan': 0,
        'Perjudian': 1,
        'Perusakan': 1,
        'Penipuan': 1,
        'Penggelapan': 2,
        'Pencurian': 5,
        'KDRT': 0,
        'Sajam': 4,
        'TidakSenang': 2,
        'Pengeroyokan': 20,
        'Pencabulan': 0,
        'LainLain': 5
    },
    'Polsek Ciwidey': {
        'Aniaya': 2,
        'AniayaBerat': 1,
        'Curas': 1,
        'Curat': 3,
        'CunramorR4': 0,
        'CunramorR2': 15,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 0,
        'Penipuan': 3,
        'Penggelapan': 2,
        'Pencurian': 2,
        'KDRT': 0,
        'Sajam': 0,
        'TidakSenang': 0,
        'Pengeroyokan': 2,
        'Pencabulan': 0,
        'LainLain': 0
    },
    'Polsek Dayeuh Kolot': {
        'Aniaya': 4, 
        'AniayaBerat': 1,
        'Curas': 2,
        'Curat': 7,
        'CunramorR4': 1,
        'CunramorR2': 16,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 0,
        'Penipuan': 1,
        'Penggelapan': 6,
        'Pencurian': 4,
        'KDRT': 0,
        'Sajam': 0,
        'TidakSenang': 0,
        'Pengeroyokan': 0,
        'Pencabulan': 0,
        'LainLain': 0
    },
    'Polsek Ibun': {
        'Aniaya': 6, 
        'AniayaBerat': 0,
        'Curas': 0,
        'Curat': 2,
        'CunramorR4': 0,
        'CunramorR2': 3,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 0,
        'Penipuan': 1,
        'Penggelapan': 0,
        'Pencurian': 1,
        'KDRT': 0,
        'Sajam': 0,
        'TidakSenang': 0,
        'Pengeroyokan': 3,
        'Pencabulan': 0,
        'LainLain': 1
    },
    'Polsek Katapang': {
        'Aniaya': 15, 
        'AniayaBerat': 1,
        'Curas': 2,
        'Curat': 8,
        'CunramorR4': 0,
        'CunramorR2': 3,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 2,
        'Penipuan': 4,
        'Penggelapan': 1,
        'Pencurian': 4,
        'KDRT': 0,
        'Sajam': 6,
        'TidakSenang': 1,
        'Pengeroyokan': 11,
        'Pencabulan': 0,
        'LainLain': 3
    },
    'Polsek Kertasari': {
        'Aniaya': 9, 
        'AniayaBerat': 1,
        'Curas': 2,
        'Curat': 2,
        'CunramorR4': 0,
        'CunramorR2': 1,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 1,
        'Penipuan': 0,
        'Penggelapan': 0,
        'Pencurian': 1,
        'KDRT': 0,
        'Sajam': 0,
        'TidakSenang': 0,
        'Pengeroyokan': 6,
        'Pencabulan': 0,
        'LainLain': 0
    },
    'Polsek Majalaya': {
        'Aniaya': 14, 
        'AniayaBerat': 1,
        'Curas': 0,
        'Curat': 8,
        'CunramorR4': 2,
        'CunramorR2': 5,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 0,
        'Penipuan': 4,
        'Penggelapan': 1,
        'Pencurian': 4,
        'KDRT': 0,
        'Sajam': 1,
        'TidakSenang': 0,
        'Pengeroyokan': 12,
        'Pencabulan': 0,
        'LainLain': 0
    },
    'Polsek Margaasih': {
        'Aniaya': 7, 
        'AniayaBerat': 0,
        'Curas': 4,
        'Curat': 4,
        'CunramorR4': 1,
        'CunramorR2': 13,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 0,
        'Penipuan': 15,
        'Penggelapan': 15,
        'Pencurian': 0,
        'KDRT': 3,
        'Sajam': 0,
        'TidakSenang': 0,
        'Pengeroyokan': 1,
        'Pencabulan': 0,
        'LainLain': 1
    },
    'Polsek Margahayu': {
        'Aniaya': 8, 
        'AniayaBerat': 1,
        'Curas': 0,
        'Curat': 5,
        'CunramorR4': 0,
        'CunramorR2': 1,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 0,
        'Penipuan': 0,
        'Penggelapan': 2,
        'Pencurian': 3,
        'KDRT': 0,
        'Sajam': 1,
        'TidakSenang': 0,
        'Pengeroyokan': 5,
        'Pencabulan': 0,
        'LainLain': 0
    },
    'Polsek Nagreg': {
        'Aniaya': 0, 
        'AniayaBerat': 0,
        'Curas': 0,
        'Curat': 0,
        'CunramorR4': 0,
        'CunramorR2': 2,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 0,
        'Penipuan': 0,
        'Penggelapan': 0,
        'Pencurian': 3,
        'KDRT': 0,
        'Sajam': 0,
        'TidakSenang': 0,
        'Pengeroyokan': 0,
        'Pencabulan': 0,
        'LainLain': 0
    },
    'Polsek Pacet': {
        'Aniaya': 15, 
        'AniayaBerat': 0,
        'Curas': 1,
        'Curat': 16,
        'CunramorR4': 0,
        'CunramorR2': 6,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 2,
        'Penipuan': 5,
        'Penggelapan': 2,
        'Pencurian': 3,
        'KDRT': 1,
        'Sajam': 0,
        'TidakSenang': 0,
        'Pengeroyokan': 14,
        'Pencabulan': 0,
        'LainLain': 1
    },
    'Polsek Pangalengan': {
        'Aniaya': 4, 
        'AniayaBerat': 0,
        'Curas': 0,
        'Curat': 1,
        'CunramorR4': 0,
        'CunramorR2': 10,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 0,
        'Penipuan': 0,
        'Penggelapan': 0,
        'Pencurian': 0,
        'KDRT': 0,
        'Sajam': 0,
        'TidakSenang': 0,
        'Pengeroyokan': 1,
        'Pencabulan': 0,
        'LainLain': 0
    },
    'Polsek Paseh': {
        'Aniaya': 1, 
        'AniayaBerat': 8,
        'Curas': 0,
        'Curat': 0,
        'CunramorR4': 3,
        'CunramorR2': 2,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 0,
        'Penipuan': 3,
        'Penggelapan': 0,
        'Pencurian': 2,
        'KDRT': 0,
        'Sajam': 0,
        'TidakSenang': 0,
        'Pengeroyokan': 1,
        'Pencabulan': 0,
        'LainLain': 0
    },
    'Polsek Pasir Jambu': {
        'Aniaya': 3, 
        'AniayaBerat': 0,
        'Curas': 0,
        'Curat': 1,
        'CunramorR4': 0,
        'CunramorR2': 0,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 1,
        'Penipuan': 0,
        'Penggelapan': 0,
        'Pencurian': 0,
        'KDRT': 0,
        'Sajam': 0,
        'TidakSenang': 0,
        'Pengeroyokan': 4,
        'Pencabulan': 0,
        'LainLain': 0
    },
    'Polsek Pameungpeuk': {
        'Aniaya': 7, 
        'AniayaBerat': 2,
        'Curas': 6,
        'Curat': 4,
        'CunramorR4': 0,
        'CunramorR2': 12,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 0,
        'Penipuan': 3,
        'Penggelapan': 0,
        'Pencurian': 3,
        'KDRT': 0,
        'Sajam': 0,
        'TidakSenang': 0,
        'Pengeroyokan': 10,
        'Pencabulan': 0,
        'LainLain': 1
    },
    'Polsek Rancaekek': {
        'Aniaya': 17, 
        'AniayaBerat': 0,
        'Curas': 2,
        'Curat': 10,
        'CunramorR4': 0,
        'CunramorR2': 5,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 1,
        'Penipuan': 4,
        'Penggelapan': 4,
        'Pencurian': 4,
        'KDRT': 0,
        'Sajam': 0,
        'TidakSenang': 0,
        'Pengeroyokan': 10,
        'Pencabulan': 0,
        'LainLain': 2
    },
    'Polsek Solokan Jeruk': {
        'Aniaya': 10, 
        'AniayaBerat': 0,
        'Curas': 0,
        'Curat': 9,
        'CunramorR4': 0,
        'CunramorR2': 4,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 0,
        'Penipuan': 2,
        'Penggelapan': 0,
        'Pencurian': 6,
        'KDRT': 0,
        'Sajam': 2,
        'TidakSenang': 0,
        'Pengeroyokan': 4,
        'Pencabulan': 0,
        'LainLain': 1
    },
    'Polsek Soreang': {
        'Aniaya': 26, 
        'AniayaBerat': 0,
        'Curas': 2,
        'Curat': 20,
        'CunramorR4': 0,
        'CunramorR2': 4,
        'Perkosaan': 0,
        'Perjudian': 0,
        'Perusakan': 0,
        'Penipuan': 4,
        'Penggelapan': 2,
        'Pencurian': 5,
        'KDRT': 0,
        'Sajam': 1,
        'TidakSenang': 0,
        'Pengeroyokan': 11,
        'Pencabulan': 0,
        'LainLain': 0
    }
};

document.addEventListener('DOMContentLoaded', function() {
    // Load default chart (line chart)
    loadChart('line');
});

function loadChart(type) {
    // Show loading indicator
    document.getElementById('loadingChart').style.display = 'block';
    
    // Update active button
    document.querySelectorAll('.btn-group .btn').forEach(btn => {
        btn.classList.remove('btn-primary', 'btn-success', 'btn-info');
        if (btn.onclick.toString().includes(type)) {
            switch(type) {
                case 'line': btn.classList.add('btn-primary'); break;
                case 'bar': btn.classList.add('btn-success'); break;
                case 'pie': btn.classList.add('btn-info'); break;
            }
        } else {
            btn.classList.add('btn-outline-secondary');
        }
    });
    
    // Fetch chart data
    fetch(`<?= base_url('statistik/getChartData') ?>?type=${type}`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                console.error('Error:', data.error);
                alert('Gagal memuat data grafik: ' + data.error);
                return;
            }
            
            // Hide loading indicator
            document.getElementById('loadingChart').style.display = 'none';
            
            // Destroy existing chart
            if (mainChart) {
                mainChart.destroy();
            }
            
            // Create new chart
            createChart(type, data);
            
            // Update summary statistics
            updateSummaryStats(data);
            
            // Update chart title
            updateChartTitle(type);
        })
        .catch(error => {
            console.error('Fetch error:', error);
            document.getElementById('loadingChart').style.display = 'none';
            alert('Gagal memuat data grafik. Periksa koneksi internet Anda.');
        });
}

function createChart(type, data) {
    const ctx = document.getElementById('mainChart').getContext('2d');
    
    let chartConfig = {
        type: type,
        data: data,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: false
                },
                tooltip: {
                    callbacks: {},
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: 'rgba(255, 255, 255, 0.2)',
                    borderWidth: 1,
                    padding: 12,
                    displayColors: false
                }
            }
        }
    };
    
    // Specific configurations for different chart types
    switch(type) {
        case 'line':
            chartConfig.options.scales = {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#e3e6f0',
                    },
                    title: {
                        display: true,
                        text: 'Jumlah Insiden'
                    }
                },
                x: {
                    grid: {
                        color: '#e3e6f0',
                    },
                    title: {
                        display: true,
                        text: 'Bulan'
                    }
                }
            };
            chartConfig.options.elements = {
                point: {
                    radius: 4,
                    hoverRadius: 6
                }
            };
            
            // Custom tooltip for line chart
            chartConfig.options.plugins.tooltip.callbacks = {
                title: function(context) {
                    return `Bulan: ${context[0].label}`;
                },
                label: function(context) {
                    return `Insiden: ${context.dataset.label}, Jumlah: ${context.parsed.y}`;
                }
            };
            break;
            
        case 'bar':
            chartConfig.options.scales = {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#e3e6f0',
                    },
                    title: {
                        display: true,
                        text: 'Jumlah Insiden'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Wilayah'
                    },
                    ticks: {
                        maxRotation: 45,
                        minRotation: 45
                    }
                }
            };

            // Custom tooltip for bar chart dengan detail lengkap
            chartConfig.options.plugins.tooltip.callbacks = {
                title: function(context) {
                    return `Wilayah: ${context[0].label}`;
                },
                label: function(context) {
                    return `Total Insiden: ${context.parsed.y}`;
                },
                afterBody: function(context) {
                    const wilayah = context[0].label;
                    const detail = wilayahDetailData[wilayah];
                    
                    if (detail) {
                        const lines = [
                            'Detail Jenis Kriminalitas:',
                            `• Aniaya: ${detail.Aniaya}`,
                            `• AniayaBerat: ${detail.AniayaBerat}`,
                            `• Curas: ${detail.Curas}`,
                            `• Curat: ${detail.Curat}`,
                            `• CunramorR4: ${detail.CunramorR4}`,
                            `• CunramorR2: ${detail.CunramorR2}`,
                            `• Perkosaan: ${detail.Perkosaan}`,
                            `• Perjudian: ${detail.Perjudian}`,
                            `• Penggelapan: ${detail.Penggelapan}`,
                            `• KDRT: ${detail.KDRT}`,
                            `• Sajam: ${detail.Sajam}`,
                            `• TidakSenang: ${detail.TidakSenang}`,
                            `• Pengeroyokan: ${detail.Pengeroyokan}`,
                            `• Pencabulan: ${detail.Pencabulan}`,
                            `• LainLain: ${detail.LainLain}`
                        ];
                        return lines;
                    }
                    return ['Data detail tidak tersedia'];
                },
                afterLabel: function(context) {
                    const value = context.parsed.y;
                    let kategori = '';
                    
                    if (value >= 70) kategori = 'Tinggi';
                    else if (value >= 40) kategori = 'Sedang';
                    else kategori = 'Rendah';
                    
                    return `Tingkat Kriminalitas: ${kategori}`;
                }
            };
            break;
            
        case 'pie':
            chartConfig.options.plugins.tooltip.callbacks = {
                title: function(context) {
                    return `Jenis: ${context[0].label}`;
                },
                label: function(context) {
                    let label = context.label || '';
                    let value = context.parsed;
                    let total = context.dataset.data.reduce((a, b) => a + b, 0);
                    let percentage = Math.round((value / total) * 100);
                    return `Jumlah Insiden: ${value} (${percentage}%)`;
                }
            };
            delete chartConfig.options.scales;
            break;
    }
    
    mainChart = new Chart(ctx, chartConfig);
}

function updateSummaryStats(data) {
    if (data.datasets && data.datasets.length > 0) {
        let total = 0;
        let highest = 0;
        let highestLabel = '';
        
        if (data.datasets[0].data) {
            data.datasets[0].data.forEach((value, index) => {
                total += value;
                if (value > highest) {
                    highest = value;
                    highestLabel = data.labels ? data.labels[index] : `Item ${index + 1}`;
                }
            });
        }
        
        document.getElementById('totalCases').textContent = total.toLocaleString();
        document.getElementById('highestCase').textContent = `${highestLabel} (${highest})`;
        document.getElementById('trendInfo').textContent = total > 160 ? 'Meningkat' : 'Stabil';
        
        // Update progress bar
        const maxExpected = 400;
        const percentage = Math.min((total / maxExpected) * 100, 100);
        document.getElementById('progressBar').style.width = `${percentage}%`;
        
        // Update last update time
        document.getElementById('lastUpdate').textContent = new Date().toLocaleString('id-ID');
    }
}

function updateChartTitle(type) {
    const titles = {
        'line': 'Trend Kriminalitas Bulanan',
        'bar': 'Distribusi Kriminalitas per Wilayah Bandung', 
        'pie': 'Persentase Jenis Kriminalitas Bandung'
    };
    
    document.getElementById('chartTitle').textContent = titles[type] || 'Grafik Kriminalitas Bandung';
}

function refreshChart() {
    const activeButton = document.querySelector('.btn-group .btn-primary, .btn-group .btn-success, .btn-group .btn-info');
    if (activeButton) {
        let type = 'line';
        if (activeButton.onclick.toString().includes('bar')) type = 'bar';
        else if (activeButton.onclick.toString().includes('pie')) type = 'pie';
        
        loadChart(type);
    }
}

function exportChart() {
    if (mainChart) {
        const url = mainChart.toBase64Image();
        const link = document.createElement('a');
        link.download = 'chart-kriminalitas-bandung.png';
        link.href = url;
        link.click();
    }
}

function downloadData() {
    // Create CSV data for Bandung
    const csvData = [
    ['No','Polsek','Aniaya','Aniaya Berat','Curas','Curat','Curanmor R4','Curanmor R2','Perkosaan','Judi','Rusak','Tipu','Gelap','Curi Biasa','KDRT','Sajam','Tdk Senang','Keroyok','Cabul','Lain2','Jumlah'],

    ['1','POLSEK BALE ENDAH','4','5','5','11','0','14','0','1','0','1','5','0','0','6','0','17','0','5','74'],
    ['2','POLSEK BANJARAN','16','0','1','6','0','4','0','0','0','6','4','1','0','1','0','25','0','1','65'],
    ['3','POLSEK BOJONG SOANG','2','0','0','0','0','7','0','0','0','1','2','9','0','0','0','1','0','1','23'],
    ['4','POLSEK CANGKUANG','19','1','0','11','0','3','0','0','1','8','0','1','0','3','0','10','1','11','69'],
    ['5','POLSEK CICALENGKA','20','2','1','6','2','4','0','0','0','12','2','6','2','4','0','9','0','6','76'],
    ['6','POLSEK CIKANCUNG','3','1','0','4','1','5','0','0','0','1','2','3','0','0','0','11','0','3','34'],
    ['7','POLSEK CILEUNYI','15','0','1','7','0','9','0','0','1','10','6','3','1','1','1','3','0','6','64'],
    ['8','POLSEK CIMAUNG','2','0','2','1','0','1','0','0','0','2','0','5','0','0','0','4','0','0','17'],
    ['9','POLSEK CIMENYAN','4','3','1','2','1','4','0','0','0','0','0','4','1','0','0','3','0','3','26'],
    ['10','POLSEK CIPARAY','2','11','4','3','1','1','0','1','1','1','2','5','0','4','2','20','0','5','63'],
    ['11','POLSEK CIWIDEY','2','1','1','3','0','15','0','0','0','3','2','2','0','0','0','2','0','0','31'],
    ['12','POLSEK DAYEUH KOLOT','4','1','2','7','1','16','0','0','0','1','6','4','0','0','0','0','0','0','42'],
    ['13','POLSEK IBUN','6','0','0','2','0','3','0','0','0','1','0','1','0','0','0','3','0','1','17'],
    ['14','POLSEK KATAPANG','15','1','2','8','0','3','0','0','2','4','1','4','0','6','1','11','0','3','61'],
    ['15','POLSEK KERTASARI','9','1','2','2','0','1','0','0','1','0','0','1','0','0','0','6','0','0','23'],
    ['16','POLSEK MAJALAYA','14','1','0','8','2','5','0','0','0','4','1','4','0','1','0','12','0','0','52'],
    ['17','POLSEK MARGAASIH','7','0','4','4','1','13','0','0','0','15','15','0','3','0','0','1','0','1','64'],
    ['18','POLSEK MARGAHAYU','8','1','0','5','0','1','0','0','0','0','2','3','0','1','0','5','0','0','26'],
    ['19','POLSEK NAGREG','0','0','0','0','0','2','0','0','0','0','0','3','0','0','0','0','0','0','5'],
    ['20','POLSEK PACET','15','0','1','16','0','6','0','0','2','5','2','3','1','0','0','14','0','1','66'],
    ['21','POLSEK PANGALENGAN','4','0','0','1','0','10','0','0','0','0','0','0','0','0','0','1','0','0','16'],
    ['22','POLSEK PASEH','1','8','0','0','3','2','0','0','0','3','0','2','0','0','0','1','0','0','20'],
    ['23','POLSEK PASIR JAMBU','3','0','0','1','0','0','0','0','1','0','0','0','0','0','0','4','0','0','9'],
    ['24','POLSEK PEMEUGPEUK','7','2','6','4','0','12','0','0','0','3','0','3','0','0','0','10','0','1','48'],
    ['25','POLSEK RANCAEKEK','17','0','2','10','0','5','0','0','1','4','4','4','0','0','0','10','0','2','59'],
    ['26','POLSEK SOLOKAN JERUK','10','0','0','9','0','4','0','0','0','2','0','6','0','2','0','4','0','1','38'],
    ['27','POLSEK SOREANG','26','0','2','20','0','4','0','0','0','4','2','5','0','1','0','11','0','0','75']
    ];
    
    let csvContent = csvData.map(row => row.join(',')).join('\n');
    
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = 'Rekap_Data_Kriminalitas_2024.csv';
    link.click();
    window.URL.revokeObjectURL(url);
}
</script>
<?= $this->endSection() ?>